# DocuQR

Локално стартување на Laravel 12, PostgreSQL 16, MinIO и Nginx преку Docker Compose.

**Docker Desktop мора да е стартуван** пред која било `docker` или `docker compose` команда. Без него контејнерите не се креваат.

## Предуслови

- Docker Desktop е инсталиран и стартуван.
- Терминалот е во root на проектот `DocuQR`.

Проверка дека Docker работи:

```bash
docker info
```

Ако командата падне, отвори Docker Desktop, почекај да биде ready, па повтори.

## Прво стартување

1. Копирај ја околината, ако `.env` уште не постои:

```bash
cp .env.example .env
```

2. Дозволи запис во Laravel директориумите:

```bash
sudo chown -R "$USER:$USER" storage bootstrap/cache
chmod -R a+rwX storage bootstrap/cache
```

3. Изгради ги и крени ги сервисите:

```bash
docker compose up -d --build
```

4. Инсталирај ги PHP зависностите:

```bash
docker compose exec app composer install
```

5. Генерирај `APP_KEY`, само ако во `.env` е празен:

```bash
docker compose exec app php artisan key:generate
```

6. Креирај ги табелите:

```bash
docker compose exec app php artisan migrate
```

7. Внеси го првиот admin корисник:

```bash
docker compose exec app php artisan db:seed
```

8. Провери дека сите сервиси работат:

```bash
docker compose ps
```

Сите контејнери треба да се `Up`. `postgres` треба да е `healthy`.

## Отворање

- Апликација: [http://localhost:8080](http://localhost:8080)
- MinIO API: [http://localhost:9000](http://localhost:9000)
- MinIO конзола: [http://localhost:9001](http://localhost:9001)
- PostgreSQL: `localhost:5432`

Најава:

- е-пошта: `ana@example.com`
- лозинка: `password`

## Следно стартување

Docker Desktop мора да е стартуван. Потоа:

```bash
docker compose up -d
```

По потреба повторно пушти миграции и seed:

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
```

## Стопирање

```bash
docker compose down
```

Податоците во PostgreSQL и MinIO остануваат во Docker volumes.
