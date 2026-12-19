# Verify: запис во verification_events

## Опис / што треба да се направи

Секое отворање на verify пишува ред во `verification_events`.

- Успех: `outcome=found`, `document_id` пополнет, `integrity_match` според проверката.
- Неуспех: `outcome=not_found`, `document_id` NULL.
- Се чуваат IP и user agent.

Документот не се дуплира. Картичката „Скенирани со QR код“ брои уникатни документи со барем едно `found`.

## Зависности

- [05 Verify: непостоечки token](05-verify-nepostoi.md)
- [07 Verify: проверка на интегритет](07-verify-integritet.md)

## Acceptance Criteria

- Успешно verify создава event `found`.
- Неуспешно verify создава event `not_found` без `document_id`.
- Две скенирања на ист документ прават два event реда.
- Бројот на уникатни скенирани документи останува 1 по две скенирања на ист документ.
