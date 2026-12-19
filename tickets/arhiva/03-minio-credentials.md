# MinIO credentials

## Опис / што треба да се направи

MinIO се најавува со root корисник и лозинка од Compose: `MINIO_ROOT_USER` и `MINIO_ROOT_PASSWORD`.

Laravel ги користи истите вредности како `AWS_ACCESS_KEY_ID` и `AWS_SECRET_ACCESS_KEY`. Ако не се совпаѓаат, записот и читањето од bucket паѓаат.

Локалните вредности се во `docker-compose.yml` и `.env.example`. Не се пишуваат во код.

## Зависности

- [02 MinIO сервис во Docker Compose](02-minio-docker-compose.md)

## Acceptance Criteria

- MinIO стартува со root корисник и лозинка од Compose.
- Laravel credentials се исти како MinIO root credentials.
- Погрешна лозинка не дозволува запис во bucket.
- Credentials не се hardcode-ирани во PHP фајлови.
