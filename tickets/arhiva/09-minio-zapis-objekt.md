# Работа со MinIO: запис на објект

## Опис / што треба да се направи

Laravel запишува фајл во MinIO преку `Storage::disk('s3')->put(...)`.

Клучот е `storage_key`, на пример `documents/2026/12/<uuid>.pdf`. Објектот е приватен и има точен content-type.

По запис објектот мора да постои во bucket `docuqr`.

## Зависности

- [08 Laravel s3 диск](08-laravel-s3-disk.md)
- [04 Laravel .env кон MinIO](04-laravel-env-minio.md)

## Acceptance Criteria

- `put` создава објект во `docuqr`.
- Објектот се наоѓа на дадениот `storage_key`.
- Content-type е зачуван.
- Објектот не е јавно читлив.
