# Запис на документ во база

## Опис / што треба да се направи

По успешен запис во MinIO креирај ред во `documents`.

Се запишуваат: `id`, `user_id`, `original_name`, `mime_type`, `size_bytes`, `storage_disk`, `storage_key`, `sha256_hash`, `created_at`. `token` останува NULL.

Ако insert падне, објектот се брише од MinIO.

## Зависности

- [15 Запис на фајл во MinIO](15-upload-minio.md)
- [11 Работа со MinIO: бришење на објект](11-minio-brisenje-objekt.md)

## Acceptance Criteria

- Успешен upload создава еден ред во `documents`.
- `user_id` е најавениот корисник.
- `token` е NULL.
- `created_at` е времето на прикачување.
- Одговорот не го враќа `storage_key` ни `token`.
- Ако insert падне, објектот го нема во MinIO.
