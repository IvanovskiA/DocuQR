# Laravel .env кон MinIO

## Опис / што треба да се направи

Laravel го користи дискот `s3` кон MinIO. Конфигурацијата доаѓа од `.env`.

Потребни вредности:

- `FILESYSTEM_DISK=s3`
- `AWS_ACCESS_KEY_ID`
- `AWS_SECRET_ACCESS_KEY`
- `AWS_DEFAULT_REGION=us-east-1`
- `AWS_BUCKET=docuqr`
- `AWS_ENDPOINT=http://minio:9000`
- `AWS_USE_PATH_STYLE_ENDPOINT=true`

Path-style е задолжителен за MinIO. Endpoint од `app` контејнерот е `http://minio:9000`, не `localhost`.

Пакетот `league/flysystem-aws-s3-v3` мора да е инсталиран.

## Зависности

- [03 MinIO credentials](03-minio-credentials.md)

## Acceptance Criteria

- `.env.example` ги содржи сите MinIO вредности.
- `config/filesystems.php` го чита endpoint и path-style од `.env`.
- Од Laravel контејнерот дискот `s3` стигнува до MinIO.
- `AWS_USE_PATH_STYLE_ENDPOINT` е `true`.
