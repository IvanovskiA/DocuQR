# Verify: проверка на интегритет

## Опис / што треба да се направи

При успешно verify повторно пресметај SHA-256 од фајлот во MinIO и спореди го со `documents.sha256_hash`.

Запиши `integrity_ok` и `integrity_checked_at`. Страницата го покажува резултатот.

Статусот на интегритет прикажи го со компоненти од `gentelella/`. Не менувај ништо во `gentelella/`.

## Зависности

- [06 Verify: пронајден документ](06-verify-pronajden.md)
- [08 Laravel s3 диск](../arhiva/08-laravel-s3-disk.md)

## Acceptance Criteria

- Непроменет фајл дава `integrity_ok = true`.
- Се запишува `integrity_checked_at`.
- Страницата покажува дали интегритетот е во ред.
- Проверката го чита фајлот од MinIO, не од јавен URL.
- Нема измени во `gentelella/`.
