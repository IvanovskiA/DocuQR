# MinIO сервис во Docker Compose

## Опис / што треба да се направи

MinIO мора да се крева заедно со Laravel, Nginx и PostgreSQL.

Сервисот `minio` слуша API на порта 9000 и конзола на порта 9001. Податоците се чуваат во volume `minio_data`, за да останат по рестарт.

Laravel контејнерот го гледа MinIO како `http://minio:9000` во мрежата `docuqr`. Од домаќинот API е `http://localhost:9000`.

## Зависности

- [01 Што е MinIO во DocuQR](01-sto-e-minio.md)

## Acceptance Criteria

- `docker compose up` го крева сервисот `minio`.
- Порта 9000 одговара на MinIO API.
- Порта 9001 ја отвора MinIO конзолата.
- По `docker compose restart` објектите остануваат во volume `minio_data`.
- Од `app` контејнерот MinIO е достапен на `http://minio:9000`.
