# ERD Konseptual — Paroki Santo Lusiano

```mermaid
erDiagram
    CHURCH_LOCATION ||--o{ STASI : "menaungi"
    CHURCH_LOCATION ||--o{ WILAYAH : "memiliki_langsung"
    STASI ||--o{ WILAYAH : "memiliki"
    WILAYAH ||--o{ LINGKUNGAN : "terdiri_dari"

    FAMILY ||--o{ FAMILY_MEMBER : "beranggotakan"
    PERSON ||--o{ FAMILY_MEMBER : "tergabung_dalam"

    PERSON ||--o{ APPOINTMENT : "menjabat"
    POSITION ||--o{ APPOINTMENT : "mendefinisikan"
    APPOINTMENT_TERM ||--o{ APPOINTMENT : "periode"
    WILAYAH ||--o{ APPOINTMENT : "pengurus_wilayah"
    LINGKUNGAN ||--o{ APPOINTMENT : "pengurus_lingkungan"

    USER ||--o| PROFILE : "memiliki"
    PERSON ||--o| PROFILE : "tertaut_ke"
    USER ||--o{ USER_ROLE : "memiliki"
    ROLE ||--o{ USER_ROLE : "ditetapkan"
    ROLE ||--o{ ROLE_PERMISSION : "memiliki"
    PERMISSION ||--o{ ROLE_PERMISSION : "diberikan"
```

## Cardinality Ringkas
- 1 `CHURCH_LOCATION` (Gereja Utama) → 10 `WILAYAH` langsung.
- 1 `CHURCH_LOCATION` (Stasi) → 1 `STASI` → 2 `WILAYAH`.
- 1 `WILAYAH` → 5 `LINGKUNGAN` (GU) atau 3 `LINGKUNGAN` (Stasi).
- 1 `LINGKUNGAN` → banyak `FAMILY`.
- 1 `PERSON` → banyak `APPOINTMENT` (riwayat masa bakti).
- 1 `USER` → 1 `PROFILE` → 0..1 `PERSON`.
