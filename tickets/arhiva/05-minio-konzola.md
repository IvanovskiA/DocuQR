# MinIO конзола

## Опис / што треба да се направи

Конзолата служи за проверка: дали MinIO работи, дали постои bucket `docuqr`, дали објектот е запишан.

Локално се отвора на `http://localhost:9001`. Најавата е со MinIO root credentials.

Конзолата е алатка за развој. Корисниците на DocuQR не преземаат фајлови од неа.

## Зависности

- [02 MinIO сервис во Docker Compose](02-minio-docker-compose.md)
- [03 MinIO credentials](03-minio-credentials.md)

## Acceptance Criteria

- `http://localhost:9001` ја отвора конзолата.
- Со точни credentials се гледа листата на bucket-и.
- По креирање, bucket `docuqr` се гледа во конзолата.
- По upload, објектот се гледа на `storage_key`.
- Погрешна лозинка не пушта во конзолата.
