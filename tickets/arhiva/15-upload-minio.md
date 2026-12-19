# Запис на фајл во MinIO

## Опис / што треба да се направи

По валиден upload запиши го фајлот во bucket `docuqr`.

Клуч: `documents/YYYY/MM/<uuid>.<ext>`. Пример: `documents/2026/12/3f1c2a44-9b0e-4d7a-8c11-0a9e6b2d4f10.pdf`.

Објектот е приватен и го има точниот content-type.

## Зависности

- [08 Laravel s3 диск](08-laravel-s3-disk.md)
- [13 Валидација при прикачување](13-upload-validacija.md)
- [14 SHA-256 при прикачување](14-upload-sha256.md)
- [09 Работа со MinIO: запис на објект](09-minio-zapis-objekt.md)

## Acceptance Criteria

- По успешен upload објектот постои во MinIO на `storage_key`.
- Клучот го следи форматот `documents/година/месец/uuid.ext`.
- Content-type одговара на фајлот.
- Ако MinIO падне, нема запис во база.
