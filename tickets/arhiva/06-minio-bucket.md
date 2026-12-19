# MinIO: креирање bucket docuqr

## Опис / што треба да се направи

MinIO работи, но bucket `docuqr` не постои.

Креирај го bucket-от `docuqr`. Мора да постои по `docker compose up`, без рачна постапка во конзолата.

## Зависности

- [02 MinIO сервис во Docker Compose](02-minio-docker-compose.md)
- [05 MinIO конзола](05-minio-konzola.md)

## Acceptance Criteria

- По старт на Compose постои bucket `docuqr`.
- Laravel може да го најде bucket-от преку s3 дискот.
- Повторно стартување не паѓа ако bucket-от веќе постои.
