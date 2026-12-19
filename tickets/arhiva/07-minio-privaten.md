# MinIO: приватен bucket

## Опис / што треба да се направи

Bucket-от `docuqr` мора да е приватен. Прелистувачот не смее директно да чита фајл од MinIO.

Директен URL без потпис враќа 403. Фајлот се чита само преку Laravel.

## Зависности

- [06 MinIO bucket](06-minio-bucket.md)

## Acceptance Criteria

- Bucket-от нема јавен read пристап.
- Директен MinIO URL до објект без потпис враќа 403.
- Објектот не е `public-read`.
