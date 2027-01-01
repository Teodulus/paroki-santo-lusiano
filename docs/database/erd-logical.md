# ERD Logis — Paroki Santo Lusiano

```mermaid
erDiagram
    location_types ||--o{ church_locations : classifies
    church_locations ||--o| location_coordinates : coordinates
    church_locations ||--o{ location_contacts : contacts
    church_locations ||--o{ location_documents : documents
    church_locations ||--o{ stasi : hosts
    church_locations ||--o{ wilayah : main_church_parent
    stasi ||--o{ wilayah : stasi_parent
    wilayah ||--o{ lingkungan : contains
    lingkungan ||--o{ families : domicile
    families ||--o{ family_members : members
    people ||--o{ family_members : belongs
    people ||--o{ person_contacts : contacts
    people ||--o{ person_addresses : addresses
    lingkungan ||--o{ person_addresses : historical_lingkungan
    organizational_units ||--o{ organizational_units : parent_child
    people ||--o{ appointments : officer
    positions ||--o{ appointments : role_position
    appointment_terms ||--o{ appointments : term_period
    wilayah ||--o{ appointments : wilayah_scope
    lingkungan ||--o{ appointments : lingkungan_scope
    organizational_units ||--o{ appointments : unit_scope
    users ||--o| profiles : profile
    people ||--o| profiles : identity_link
    users ||--o{ user_roles : assigned_roles
    user_roles ||--o{ role_scopes : multi_scopes
```
