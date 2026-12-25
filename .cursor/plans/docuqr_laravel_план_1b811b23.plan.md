---
name: DocuQR Laravel план
overview: "Нов Laravel систем на Docker (Linux): прикачување документ, SHA-256, RFC 3161 временски печат од TSA и атестација на сертификатот. Фајлот, .tsr и сертификатскиот синџир се во приватен MinIO bucket. QR кон /verify/{token} се генерира по барање и ја покажува потврдата."
todos:
  - id: docker-stack
    content: "Docker Compose: Nginx, PHP 8.3 Laravel со openssl и CA bundle, PostgreSQL 16, MinIO + приватен bucket docuqr"
    status: pending
  - id: laravel-skeleton
    content: Laravel 12, S3 disk кон MinIO, миграции за users, documents, document_timestamps, document_attestations, verification_events
    status: pending
  - id: document-flow
    content: DocumentService, SHA-256, RFC 3161 .tsq/.tsr, IntegrityChecker, upload/verify/file рути, QR по барање
    status: pending
  - id: rfc3161-stamp
    content: "По upload: openssl ts query кон TSA_URL, зачувување на .tsr и cert chain во MinIO, метаподатоци во document_timestamps"
    status: pending
  - id: attestation
    content: "Атестација: валиден .tsr потпис, совпаѓање со SHA-256, доверлив CA, сертификатот не е истечен ни отповикан (CRL/OCSP)"
    status: pending
  - id: blade-ui
    content: "Blade: login, архива и прикачување, детал со Генерирај QR, CRUD корисници само за admin, јавна verify страница со статус на печат и атестација"
    status: pending
  - id: archive-dashboards
    content: "Dashboard и Charts страниците ги прикажуваат архивата, прикачувањата, QR, верификациите, интегритетот и атестацијата"
    status: completed
isProject: false
---

# План за DocuQR: складирање и QR верификација

## 1. Решение

Проектот се гради од нула и по имплементацијата `docker compose up` крева Laravel, PostgreSQL и MinIO на Ubuntu/Debian.

Стек: Laravel 12 (PHP 8.3), PostgreSQL 16, MinIO, Nginx, Docker Compose.
**Истиот `docker-compose.yml` работи на лаптоп со Ubuntu и на продукциски Debian сервер.**

Object storage: **MinIO**.
**Laravel дискот `s3` со `AWS_ENDPOINT=http://minio:9000` и `use_path_style_endpoint=true` зачувува `documents/2026/12/<uuid>.pdf` во приватен bucket `docuqr`.**
Зошто MinIO: зрела S3 компатибилност, официјална Docker слика, работи со `league/flysystem-aws-s3-v3` без посебен adapter, и има конзола за проверка на објекти.

Прикачувањето е само од платформата, преку `DocumentService`.
**Најавен корисник качува PDF преку форма на `/documents`. Нема надворешен API за прикачување.**

Токенот за QR не е `id` од базата и не се создава при прикачување. На документ има „Генерирај QR“ и „Сподели линк“. Првиот клик на едно од двете запишува еден token (32 случајни бајти, URL-safe Base64, 256 бита) и истиот останува за тој документ.
**Договор.pdf по прикачување нема линк. Ана кликнува „Сподели линк“ или „Генерирај QR“ и добива `https://localhost/verify/qR8k2mN0xY7...`. Повторно кликнување не прави нов token. `documents.id` не се печати во QR.**

Споделувањето е линкот и работи и без QR слика. „Сподели линк“ го копира `/verify/{token}` и го создава токенот ако уште не постои. До QR има поле со URL и копче „Копирај линк“, плус преземање на QR SVG како фајл за прилог.
**Ана го копира линкот и го праќа во порака. Примачот го отвора во прелистувач и го гледа документот. QR сликата е опционална.**

Фајлот се чита еднаш: се брои SHA-256, па истите бајти одат во MinIO. `created_at` е локалното време на редот во PostgreSQL. Криптографското време доаѓа од RFC 3161 печат, не од тој часовник.
**PDF од 120 KB добива `sha256_hash = a1b2...64 хекса` и `created_at = 2026-12-12 21:09:00+01`. `tsa_timestamp` е времето што го потпишал TSA, на пример `2026-12-12 20:09:03Z`.**

RFC 3161 (Time-Stamp Protocol): по SHA-256, Laravel прави Time-Stamp Query (`.tsq`) со `openssl ts` и го праќа до TSA (Time Stamping Authority). TSA враќа дигитално потпишан токен (`.tsr`). Токенот и сертификатскиот синџир се чуваат во MinIO. Во база одат `tsa_url`, `tsa_timestamp`, `tsr_storage_key` и `cert_chain_storage_key`.
**Ана качува `договор.pdf`. Backend праќа `.tsq` со хешот `a1b2...` на `TSA_URL`. Одговорот `.tsr` се запишува како `timestamps/2026/12/<uuid>.tsr`. Без успешен `.tsr` нема ред во `documents`.**

TSA адресата е конфигурабилна преку `.env`, за развојот да користи FreeTSA или DigiCert, а продукцијата друга доверлива TSA, без промена на код.
**`TSA_URL=https://freetsa.org/tsr` локално. На сервер се менува само `.env`, на пример кон DigiCert TSA.**

Атестација (Attestation) е потврда на тој печат. Се прави по добивање на `.tsr` и повторно при секое отворање на `/verify/{token}`. Потврдата е валидна само ако потписот на `.tsr` е точен, внатрешниот отпечаток е истиот SHA-256 на документот, а сертификатот на TSA е издаден од доверлив CA и во моментот на потпишувањето не е истечен ни отповикан (CRL или OCSP).
**Ако `.tsr` одговара на `договор.pdf` и сертификатот е доверлив, `attestation_status=valid`. Ако некој го замени PDF-от, истата проверка дава `invalid`.**

Bucket-от е приватен. Преземањето оди само низ Laravel.
**Директен MinIO URL без потпис враќа 403. Најавен корисник го презема преку `GET /documents/{id}/file`. Откако постои token, `GET /files/{token}` го стримува истиот PDF за секој што го има линкот.**

QR: пакет `simplesoftwareio/simple-qrcode`, SVG, само ако `token` не е null.
**`GET /documents/{id}` без token покажува копче „Генерирај QR“. Со token ја прикажува сликата, URL и „Копирај линк“.**

Ограничувања на v1: PDF, WORD, PNG, JPEG, JPG; `throttle` на verify; без јавен listing на документи.
**`.exe` добива 422; 40 барања/мин на `/verify/*` добиваат 429.**

Пристап до платформата: Laravel сесија (login). Прикачувањето бара најавен корисник.
**Ана се најавува и формата на `/documents` го праќа фајлот со колачето од сесијата. Гостин добива пренасочување кон `/login`.**

Улоги: `admin` и `user`, колона `users.role`. Нема јавна регистрација. Нов корисник го креира само `admin`.
**Првиот `admin` доаѓа од seeder, за да може да се влезе во платформата. Пример: `ana@example.com` со `role=admin`.**

`admin` и `user` ја гледаат истата архива: листа, прикачување, детал, генерирање QR и преземање. Разликата е само кај корисниците.
**Бојан со `role=user` качува PDF и споделува линк исто како Ана. Нема копче „Корисници“ и `GET /users` за него враќа 403.**

Само `admin` ја има страницата `/users`: табела со CRUD врз корисниците (креирање, преглед, измена, бришење).
**Ана отвора `/users`, додава `bojan@example.com` со улога `user`, подоцна му ја менува улогата во `admin` или го брише редот. Бојан ја нема таа страница.**

## 2. Складирање во база

База: **PostgreSQL 16**, database `docuqr`, корисник од `.env` (`DB_CONNECTION=pgsql`).
**`DB_HOST=postgres`, `DB_PORT=5432`, `DB_DATABASE=docuqr`.**

Бинарниот фајл не е во база. Во база е само клучот.
**Kолоната `storage_key` = `documents/2026/12/3f1c2a44-9b0e-4d7a-8c11-0a9e6b2d4f10.pdf`, а бајтите се во MinIO.**

```mermaid
erDiagram
  users ||--o{ documents : uploaded
  documents ||--|| document_timestamps : stamped
  documents ||--o{ document_attestations : attested
  documents ||--o{ verification_events : logs
  verification_events ||--o| document_attestations : checks

  users {
    bigint id PK
    string name
    string email UK
    string password
    string role
    timestamptz created_at
    timestamptz updated_at
  }

  documents {
    uuid id PK
    bigint user_id FK
    string token UK
    string original_name
    string mime_type
    bigint size_bytes
    string storage_disk
    string storage_key
    char sha256_hash
    boolean integrity_ok
    timestamptz integrity_checked_at
    timestamptz created_at
    timestamptz updated_at
  }

  document_timestamps {
    uuid id PK
    uuid document_id FK
    char sha256_hash
    string tsr_storage_key
    string cert_chain_storage_key
    string tsa_url
    timestamptz tsa_timestamp
    string status
    timestamptz created_at
  }

  document_attestations {
    bigint id PK
    uuid document_id FK
    bigint verification_event_id FK
    string attestation_status
    timestamptz attestation_checked_at
    jsonb result
    timestamptz created_at
  }

  verification_events {
    bigint id PK
    uuid document_id FK
    string outcome
    boolean integrity_match
    inet ip_address
    string user_agent
    timestamptz created_at
  }
```

Табела `users` — кој го прикачил документот и која улога ја има.
**Ред `id=1, email=ana@example.com, role=admin`.**

- `id` bigint PK. Пример: `1`.
- `name` varchar. Пример: `Ана`.
- `email` varchar unique. Пример: `ana@example.com`.
- `password` varchar (bcrypt). Пример: хеш, никогаш чиста лозинка.
- `role` varchar(16) not null, check (`admin`, `user`). Пример: `admin`. Индекс по `role`.
- `created_at`, `updated_at` timestamptz. Пример: `2026-12-12 21:09:00+01`.

Табела `documents` — метаподатоци за секој прикачен фајл.
**Еден PDF = еден ред + еден објект во MinIO.**

- `id` uuid PK (`gen_random_uuid()`). Пример: `3f1c2a44-9b0e-4d7a-8c11-0a9e6b2d4f10`. Не оди во QR.
- `user_id` bigint FK → `users.id`, nullOnDelete забранет, cascade restrict. Пример: `1` (Ана).
- `token` varchar(64) unique null. Пример: NULL додека никој не кликнал „Генерирај QR“ или „Сподели линк“; потоа `qR8k2mN0xY7pL3...` (43 знаци). PostgreSQL unique дозволува повеќе NULL. Индекс за verify.
- `original_name` varchar(255). Пример: `договор.pdf`.
- `mime_type` varchar(127). Пример: `application/pdf`.
- `size_bytes` bigint. Пример: `122880`.
- `storage_disk` varchar(32) default `s3`. Пример: `s3`.
- `storage_key` varchar(512). Пример: `documents/2026/12/3f1c2a44-9b0e-4d7a-8c11-0a9e6b2d4f10.pdf`.
- `sha256_hash` char(64) not null. Пример: 64 хекса знаци. Овој отпечаток влегува во RFC 3161 `.tsq`.
- `integrity_ok` boolean null. Пример: `true` по успешна повторна проверка.
- `integrity_checked_at` timestamptz null. Пример: време на последен стрим-хеш.
- `created_at` timestamptz — локално време на редот, не криптографски печат. Пример: моментот на успешна трансакција.
- `updated_at` timestamptz. Пример: се менува при `integrity_ok` и при прво создавање на `token`.

Индекси: unique `token`; index (`user_id`, `created_at` desc);
**Verify барањето е point lookup по `token`, не sequential scan.**

Табела `verification_events` — аудит на скенирање, без чување на погрешни токени во чист текст.
**Успешно скенирање пишува `outcome=found`, `integrity_match=true`, `ip=10.0.0.8`. За бројот „Скенирани со QR код“ се бројат различни `document_id` со `outcome=found`, не сите редови.**

- `id` bigint PK. Пример: `15`.
- `document_id` uuid FK nullable, cascade delete. Пример: UUID на документот; NULL ако токенот не постои (се логира само outcome, не токенот).
- `outcome` varchar(32). Пример: `found`, `not_found`.
- `integrity_match` boolean null. Пример: `true`.
- `ip_address` inet. Пример: `192.168.1.20`.
- `user_agent` text. Пример: `Mozilla/5.0 ...`.
- `created_at` timestamptz. Пример: време на скенирање.

Табела `document_timestamps` — еден RFC 3161 печат по документ. Бинарниот `.tsr` не е во база.
**Еден PDF има еден ред: `tsa_timestamp=2026-12-12 20:09:03Z`, `tsr_storage_key=timestamps/2026/12/<uuid>.tsr`.**

- `id` uuid PK. Пример: нов UUID, различен од `documents.id`.
- `document_id` uuid FK → `documents.id`, unique, cascade delete. Пример: еден печат по документ.
- `sha256_hash` char(64) not null. Пример: истиот хеш што е испратен во `.tsq` и што стои во `documents.sha256_hash`.
- `tsr_storage_key` varchar(512) not null. Пример: `timestamps/2026/12/3f1c2a44-9b0e-4d7a-8c11-0a9e6b2d4f10.tsr`.
- `cert_chain_storage_key` varchar(512) not null. Пример: `timestamps/2026/12/3f1c2a44-9b0e-4d7a-8c11-0a9e6b2d4f10-chain.pem`.
- `tsa_url` varchar(512) not null. Пример: вредноста на `TSA_URL` во моментот на печатот.
- `tsa_timestamp` timestamptz not null. Пример: времето од потпишаниот `.tsr`, не `documents.created_at`.
- `status` varchar(32) not null. Пример: `stamped`.
- `created_at` timestamptz. Пример: кога Laravel го зачувал токенот.

Табела `document_attestations` — секоја потврда на печатот и на сертификатот. Првата е веднаш по upload. Секој `/verify/{token}` додава нов ред.
**Првата потврда е `attestation_status=valid`. Подоцнежно скенирање со изменет фајл додава нов ред `invalid`, стариот ред останува.**

- `id` bigint PK. Пример: `15`.
- `document_id` uuid FK → `documents.id`, cascade delete. Пример: UUID на `договор.pdf`.
- `verification_event_id` bigint FK nullable → `verification_events.id`. Пример: NULL при првата потврда на upload; пополнето кога потврдата доаѓа од скенирање.
- `attestation_status` varchar(16) not null. Пример: `valid` или `invalid`.
- `attestation_checked_at` timestamptz not null. Пример: `2026-12-12 21:09:05+01`.
- `result` jsonb not null. Пример: `{ "signature_valid": true, "hash_match": true, "cert_trusted": true, "cert_not_expired_at_signing": true, "cert_not_revoked": true, "revocation_method": "ocsp", "tsa_subject": "CN=FreeTSA" }`.
- `created_at` timestamptz. Пример: истото време како проверката.

Индекс: (`document_id`, `attestation_checked_at` desc), за verify страницата да го земе последниот резултат.
**Последното скенирање е првиот ред од тој индекс.**

MinIO (не е SQL): bucket `docuqr`, приватен. Еден документ има три приватни објекти.
**PDF: `documents/2026/12/<uuid>.pdf`, content-type `application/pdf`. Печат: `timestamps/2026/12/<uuid>.tsr`, content-type `application/timestamp-reply`. Синџир: `timestamps/2026/12/<uuid>-chain.pem`, content-type `application/x-pem-file`.**

- Оригиналот останува на `documents.storage_key`. Пример: `documents/2026/12/<uuid>.pdf`.
- `.tsr` е на `document_timestamps.tsr_storage_key`. Пример: истиот UUID, друга патека и наставка.
- CA/TSA синџирот е на `document_timestamps.cert_chain_storage_key`. Пример: PEM со сертификатот на TSA и издавачот, зачуван во моментот на печатот за подоцнежна проверка.

Трансакција при прикачување: SHA-256, `.tsq` кон TSA, па `put` на PDF, `.tsr` и синџирот, па ред во `documents` и `document_timestamps`, па прва атестација. Ако базата падне, се бришат трите објекти. Ако TSA или MinIO падне, нема ред.
**Неуспешен `INSERT` повикува `Storage::disk('s3')->delete()` за PDF, `.tsr` и `-chain.pem`.**

Docker: PHP сликата има `openssl` и CA bundle (`ca-certificates`). Laravel ги вика `openssl ts -query` и `openssl ts -verify` во контејнерот. TSA не е сервис во Compose.
**`openssl version` во `app` контејнерот печати верзија. `TSA_URL` и `TSA_TIMEOUT` доаѓаат од `.env`. Пример за развој: `TSA_URL=https://freetsa.org/tsr`.**

## 3. Дијаграми на тек

Сервиси во Compose:

```mermaid
flowchart LR
  browser[Прелистувач]
  nginx[Nginx]
  app[Laravel_PHP_FPM_openssl]
  db[(PostgreSQL)]
  minio[MinIO_bucket_docuqr]
  tsa[TSA_RFC3161]
  browser --> nginx --> app
  app --> db
  app --> minio
  app --> tsa
```

**Прелистувачот никогаш не зборува директно со PostgreSQL, MinIO или TSA.**

Прикачување:

```mermaid
sequenceDiagram
  participant Client
  participant Laravel
  participant TSA
  participant MinIO
  participant Postgres
  Client->>Laravel: POST file
  Laravel->>Laravel: MIME size и SHA256
  Laravel->>Laravel: openssl ts query .tsq
  Laravel->>TSA: Time-Stamp Query
  TSA->>Laravel: .tsr
  Laravel->>MinIO: put PDF tsr и cert chain
  Laravel->>Postgres: documents и document_timestamps
  Laravel->>Laravel: openssl ts verify и CRL/OCSP
  Laravel->>Postgres: document_attestations
  Laravel->>Client: id sha256 tsa_timestamp attestation_status
```

**Одговорот 201 носи `id`, `sha256_hash`, `created_at`, `tsa_timestamp` и `attestation_status`. Не носи `token`, `storage_key` ни `tsr_storage_key`.**

Генерирање и споделување на QR:

```mermaid
sequenceDiagram
  participant User
  participant Laravel
  participant Postgres
  User->>Laravel: POST /documents/id/qr
  Laravel->>Postgres: set token once
  Laravel->>User: verify_url и QR
  User->>User: copy link
```

**Ана го копира `verify_url` и го праќа во порака. Примачот го отвора линкот. Истиот URL е впишан во QR сликата, која може да се преземе како SVG.**

Верификација:

```mermaid
sequenceDiagram
  participant Scanner
  participant Laravel
  participant Postgres
  participant MinIO
  Scanner->>Laravel: GET /verify/token
  Laravel->>Postgres: find by token
  alt token missing
    Laravel->>Postgres: verification_events
    Laravel->>Scanner: 404
  else token found
    Laravel->>MinIO: PDF .tsr и cert chain
    Laravel->>Laravel: SHA256 openssl ts verify CRL/OCSP
    Laravel->>Postgres: integrity_ok event и attestation
    Laravel->>Scanner: документ печат и потврда
  end
```

Рути (датотеки [routes/web.php](routes/web.php) и [routes/api.php](routes/api.php)):

- `GET /login`, `POST /login` — гости. Пример: Ана се најавува и влегува на `/documents`. Нема `POST /register`.
- `GET /documents`, `POST /documents` — auth, и `admin` и `user`. Пример: форма со фајл.
- `GET /users` — само `admin`. Пример: табела со име, email, улога.
- `POST /users` — само `admin`, креирање. Пример: Бојан со `role=user`.
- `GET /users/{user}`, `PUT /users/{user}`, `DELETE /users/{user}` — само `admin`. Пример: измена на улога или бришење. `user` добива 403. Последниот `admin` не се брише.
- `GET /documents/{document}` — auth. Пример: хеш, `created_at`, `tsa_timestamp` и последен `attestation_status`. Без `token` има копчиња „Генерирај QR“ и „Сподели линк“. Со `token` има QR, URL и „Копирај линк“.
- `POST /documents/{document}/qr` — auth. Го создава `token` еднаш. Истото важи и за „Сподели линк“. Пример: втор повик го враќа истиот URL.
- `GET /documents/{document}/qr` — auth, SVG, само ако `token` постои. Пример: преземен фајл за прилог, не слика од екран.
- `GET /documents/{document}/file` — auth. Пример: преземање од архивата без QR.
- `GET /verify/{token}` — јавно, throttle. Пример: страница по отворен линк или по скенирање. Покажува документ, SHA-256, `tsa_timestamp`, статус на RFC 3161 печатот и резултат од атестацијата на сертификатот.
- `GET /files/{token}` — throttle, само ако `token` постои. Пример: стрим на PDF. `.tsr` и сертификатскиот синџир не се јавни URL-и.
- `GET /api/verify/{token}` — јавен JSON, throttle. Пример: `{ "sha256_hash": "...", "integrity_ok": true, "created_at": "...", "tsa_timestamp": "...", "attestation_status": "valid" }`.

## 4. Објаснување по линија на клучниот тек

Ова е истиот тек, линија по линија, со пример на секоја.

1. Клиентот праќа multipart поле `file`. Пример: `договор.pdf`, 120 KB.
2. Се проверува најава преку сесија. Пример: без колаче од `/login` барањето завршува со 401 или пренасочување кон `/login`. Улогата не го ограничува прикачувањето: `admin` и `user` поминуваат.
3. Валидација: `file` required, mimes `pdf,png,jpg,jpeg`, max 20480 KB; Пример: PDF поминува; ZIP добива 422.
4. Се генерира UUID за `id` и за името во bucket. `token` останува NULL. Пример: истиот UUID во PK и во `storage_key`. Документот сè уште нема јавен линк.
5. `hash_file('sha256', $tmp)` пред upload. Пример: хешот е од локалниот temp фајл што PHP го примил.
6. `openssl ts -query -data <фајл> -sha256 -cert` прави `.tsq`. Пример: барањето го носи хешот `a1b2...`, не целиот PDF.
7. Laravel го праќа `.tsq` со `Content-Type: application/timestamp-query` на `TSA_URL`. Пример: FreeTSA локално, DigiCert кога `.env` се смени. TSA враќа `.tsr`.
8. Од `.tsr` се читаат `tsa_timestamp` и сертификатскиот синџир. Пример: PEM синџирот се чува за подоцнежна атестација, не се презема одново од TSA при секое скенирање.
9. `Storage::disk('s3')->put` за PDF, `.tsr` и `-chain.pem`, сите private. Пример: ниту еден од трите објекти не е `public-read`.
10. `Document::create([...])` и ред во `document_timestamps` по успешните put. Пример: `created_at=now()`, `token=null`, `tsa_timestamp` е времето од TSA.
11. `openssl ts -verify` го проверува потписот и дека отпечатокот во `.tsr` е SHA-256 на фајлот. Потоа се проверува дали сертификатот е од доверлив CA, не е истечен во моментот на потпишување и не е отповикан преку CRL или OCSP. Пример: успех пишува `document_attestations.attestation_status=valid` и JSON со `signature_valid`, `hash_match`, `cert_trusted`, `cert_not_revoked`.
12. Ако TSA, MinIO, insert или атестацијата на upload фрлат исклучок, се бришат веќе запишаните објекти и нема ред. Пример: неуспешен `INSERT` го чисти PDF, `.tsr` и синџирот.
13. Одговорот носи `id`, `sha256_hash`, `created_at`, `tsa_timestamp`, `attestation_status`. Не носи `token` ни клучеви од MinIO. Пример: новоприкачен документ нема `verify_url`.
14. Отворен документ без `token` покажува „Генерирај QR“ и „Сподели линк“, плус хеш, TSA време и последна потврда. Пример: Ана гледа `valid`, без QR слика.
15. `POST /documents/{id}/qr` или „Сподели линк“ запишува token еднаш и ја проверува уникатноста (до 3 обиди). Пример: втор клик го враќа истиот `qR8k2mN0xY7...`. Споделувањето на линкот работи и без QR слика.
16. Страницата покажува QR SVG, URL и „Копирај линк“. SVG може да се преземе како фајл. Сликата не се чува во база. Пример: Ана го копира линкот во порака.
17. Verify го бара редот `where token = ?`. Пример: погрешен токен → 404 страница „Документот не е пронајден“ и event `not_found` без `document_id`.
18. При пронајден token Laravel повторно го чита PDF-от, `.tsr` и синџирот од MinIO, го бројува SHA-256 и ја повторува атестацијата. Пример: непроменет `договор.pdf` дава `integrity_ok=true` и нов ред `attestation_status=valid`.
19. Се пишува `verification_events`, а атестацијата се врзува преку `verification_event_id`. Пример: секое отворање на линкот е нов ред за аудит, документот не се дуплира. Картичката „Скенирани со QR код“ брои уникатни документи со барем едно успешно скенирање (`outcome=found`). Ако `договор.pdf` е скениран двапати, картичката покажува `1`, не `2`.
20. Страницата `/verify/{token}` го покажува документот, хешот, `tsa_timestamp`, дали RFC 3161 потписот е валиден и дали сертификатот поминал атестација. Пример: посетителот гледа „Потврдата е валидна“ или „Потврдата не е валидна“, со времето на проверката.
21. Преземањето праќа `Content-Disposition: attachment` и не го кешира како јавен CDN. Пример: име на фајл `договор.pdf`. Најавен корисник го зема преку `/documents/{id}/file` и кога QR не постои. `.tsr` не се отвора како јавен линк.

## 5. Dashboard и Charts за архивата на документи

Постојните Gentelella страници остануваат во менито, но содржината е за DocuQR: документи, SHA-256, QR token, верификации и MinIO. Броевите доаѓаат од `documents`, `verification_events` и `users`. Празна архива покажува 0 и празна листа.
**Ана се најавува и на `/dashboard` гледа колку PDF има во архивата, не Orders и Revenue.**

`/dashboard` — преглед на архивата.
**Картички: вкупно документи, со QR, без QR, скенирани со QR код. „Скенирани со QR код“ е број на уникатни документи што барем еднаш се отворени преку QR, не вкупен број скенирања. Табела со последните прикачувања: `договор.pdf`, Ана, `created_at`, дали има token.**

`/index2` — прикачувања.
**Колку фајлови се качени денес, оваа недела и овој месец. Поделба по тип: PDF, Word, PNG/JPEG. Кој корисник качил најмногу.**

`/index3` — QR и верификации.
**Колку документи имаат token. Колку уникатни документи се скенирани со QR код. Исходи `found` и `not_found`. Последните скенирања без да се печати самиот token. Повторно скенирање на истиот документ не го зголемува бројот на уникатни скенирани документи.**

`/index4` — интегритет и сервиси.
**Колку документи имаат `integrity_ok=true`, `false` или уште непроверени. Колку последни атестации се `valid` и `invalid`. Статус на Laravel, PostgreSQL и MinIO. Последни проверки на SHA-256 и на RFC 3161 печатот.**

`/chartjs` — картички со графици на архивата.
**Столбови за прикачувања по ден, удел на типови фајлови, покриеност со QR и исходи од верификација.**

`/echarts` — детални графици.
**Истите архивски серии, со повеќе пресеци: по корисник, по ден, по интегритет.**

`/other_charts` — едноставни прикази.
**Зафатено место по тип, процент документи со QR, процент успешен интегритет и heatmap на активност по ден.**

Сите седум страници бараат најава. `admin` и `user` ги гледаат истите бројки, бидејќи архивата е заедничка.
**Бојан со `role=user` го отвора `/index3` и ги гледа верификациите. Нема посебна sales статистика.**

## 6. Тикети за RFC 3161 и атестација

Еден тикет е една работа. UI, каде што има, се зема од `gentelella/` без измени во тој директориум.

1. OpenSSL и CA bundle во PHP контејнерот. `openssl ts` работи во `app`.
2. `.env`: `TSA_URL` и `TSA_TIMEOUT`, со пример за FreeTSA и можност за замена со DigiCert.
3. Миграција `document_timestamps`.
4. Миграција `document_attestations` со `result` jsonb.
5. Генерирање `.tsq` од SHA-256 на прикачениот фајл.
6. Праќање на `.tsq` до TSA и прием на `.tsr`.
7. Запис на `.tsr` и сертификатскиот синџир во приватниот bucket.
8. Запис на метаподатоците во `document_timestamps`.
9. Компензација: неуспех брише PDF, `.tsr` и синџир и не остава ред.
10. Атестација по upload: потпис, совпаѓање на хеш, доверлив CA, рок и CRL/OCSP.
11. Запис на првата потврда во `document_attestations`.
12. Повторена атестација при `GET /verify/{token}`.
13. Verify страницата го прикажува статусот на печатот и потврдата.
14. `GET /api/verify/{token}` ги враќа `tsa_timestamp` и `attestation_status`.

## Променети секции

- Вовед и todos: RFC 3161, TSA и атестација.
- 1. Решение: печат, `.env` TSA и потврда на сертификатот.
- 2. Складирање во база: `document_timestamps`, `document_attestations`, MinIO патеки и OpenSSL во Docker.
- 3. Дијаграми на тек и рути: TSA во upload и verify, нови полиња во одговорот.
- 4. Објаснување по линија: `.tsq`, `.tsr`, атестација и приказ на `/verify/{token}`.
- 5. Dashboard: броеви за валидна и невалидна атестација.
- 6. Тикети за RFC 3161 и атестација.