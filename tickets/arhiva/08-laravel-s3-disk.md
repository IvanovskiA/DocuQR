# Laravel s3 диск кон MinIO

## Опис / што треба да се направи

Поврзи го Laravel дискот `s3` со MinIO.

- endpoint `http://minio:9000`
- path-style пристап
- bucket `docuqr`

Laravel мора да може да запише, прочита и избрише тест објект. Прелистувачот не зборува директно со MinIO.

## Зависности

- [06 MinIO bucket](06-minio-bucket.md)
- [07 Приватен MinIO bucket](07-minio-privaten.md)
- [04 Laravel .env кон MinIO](04-laravel-env-minio.md)

## Acceptance Criteria

- `Storage::disk('s3')` запишува објект во `docuqr`.
- Истиот објект може да се прочита преку Laravel.
- Истиот објект може да се избрише преку Laravel.
- Конфигурацијата користи path-style endpoint кон MinIO.
