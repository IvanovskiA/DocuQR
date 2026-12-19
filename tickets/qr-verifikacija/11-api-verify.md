# API verify

## Опис / што треба да се направи

Додај јавен JSON endpoint `GET /api/verify/{token}` со throttle.

Успешен одговор: `sha256_hash`, `integrity_ok`, `created_at`. Без најава. Непознат token враќа 404.

Во проектот сега нема `routes/api.php`.

## Зависности

- [07 Verify: проверка на интегритет](07-verify-integritet.md)
- [10 Throttle на verify](10-verify-throttle.md)

## Acceptance Criteria

- Валиден token враќа JSON со `sha256_hash`, `integrity_ok` и `created_at`.
- Непознат token враќа 404.
- Endpoint-от работи без најава.
- Над throttle лимитот враќа 429.
- Одговорот не го враќа `storage_key`.
