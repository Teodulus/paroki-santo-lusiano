# ERD Fisik — Paroki Santo Lusiano (PostgreSQL)

```mermaid
erDiagram
    location_types {
        uuid id PK
        varchar code UK
        varchar name
        boolean is_active
    }
    church_locations {
        uuid id PK
        uuid location_type_id FK
        varchar code UK
        varchar name
        text address
        varchar verification_status
        bigint verified_by FK
        boolean is_active
    }
    stasi {
        uuid id PK
        uuid church_location_id FK
        varchar code UK
        varchar name UK
        smallint sort_order
        varchar verification_status
    }
    wilayah {
        uuid id PK
        uuid church_location_id FK
        uuid stasi_id FK
        varchar code UK
        varchar name UK
        varchar wilayah_type
        smallint sort_order
    }
    lingkungan {
        uuid id PK
        uuid wilayah_id FK
        smallint number UK
        varchar code UK
        varchar name
    }
    people {
        uuid id PK
        varchar code UK
        varchar full_name
        varchar normalized_name
        boolean possible_duplicate
        varchar duplicate_group_key
    }
    positions {
        uuid id PK
        varchar code UK
        varchar name
        varchar unit_level
    }
    appointment_terms {
        uuid id PK
        varchar code UK
        date start_date
        date end_date
        boolean is_current
    }
    appointments {
        uuid id PK
        uuid person_id FK
        uuid position_id FK
        uuid term_id FK
        uuid wilayah_id FK
        uuid lingkungan_id FK
        date term_start
        date term_end
        varchar status
    }
    profiles {
        uuid id PK
        bigint user_id FK
        uuid person_id FK
        varchar display_name
        varchar preferred_locale
    }
    role_scopes {
        uuid id PK
        bigint user_role_id FK
        varchar scope_type
        varchar scope_id
    }

    location_types ||--o{ church_locations : fk_type
    church_locations ||--o{ stasi : fk_loc
    church_locations ||--o{ wilayah : fk_gu
    stasi ||--o{ wilayah : fk_stasi
    wilayah ||--o{ lingkungan : fk_wil
    people ||--o{ appointments : fk_person
    positions ||--o{ appointments : fk_pos
    appointment_terms ||--o{ appointments : fk_term
    wilayah ||--o{ appointments : fk_app_wil
    lingkungan ||--o{ appointments : fk_app_ling
    people ||--o| profiles : fk_prof_person
```
