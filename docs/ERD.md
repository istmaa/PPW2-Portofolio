# Entity-Relationship Diagram (ERD) - HQ Portfolio

ERD ini disusun langsung dari 16 file migration aktual pada `database/migrations/` dan relasi Eloquent di `app/Models/`.

## Diagram Relasi Utama

```mermaid
erDiagram
    CATEGORIES ||--o{ PROJECTS : "has many (category_id, nullOnDelete)"
    PROJECTS ||--o{ PROJECT_IMAGES : "has many (project_id, cascadeOnDelete)"

    CATEGORIES {
        bigint id PK
        varchar_100 name
        varchar_120 slug UK
        timestamp created_at
        timestamp updated_at
    }

    PROJECTS {
        bigint id PK
        varchar_200 title
        varchar_160 slug UK "nullable"
        bigint category_id FK "nullable -> categories.id"
        mediumtext description
        enum status "draft | published"
        varchar_30 project_type "actual | planned | sample"
        boolean is_featured "default false"
        varchar_255 thumbnail "nullable"
        varchar_255 repository_url "nullable"
        varchar_255 live_url "nullable"
        varchar_255 technology "nullable"
        date project_date "nullable"
        timestamp deleted_at "nullable (SoftDeletes)"
        timestamp created_at
        timestamp updated_at
    }

    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK "-> projects.id"
        varchar_255 image
        varchar_255 caption "nullable"
        int sort_order "default 0"
        timestamp created_at
        timestamp updated_at
    }

    USERS {
        bigint id PK
        varchar_255 name
        varchar_255 email UK
        timestamp email_verified_at "nullable"
        varchar_255 password
        varchar_255 role "default user (user | admin)"
        varchar_100 remember_token "nullable"
        timestamp created_at
        timestamp updated_at
    }

    CONTACTS {
        bigint id PK
        varchar_100 name
        varchar_100 email
        varchar_200 subject "nullable"
        text message
        boolean is_read "default false"
        timestamp created_at
        timestamp updated_at
    }

    EXPERIENCES {
        bigint id PK
        varchar_120 role
        varchar_150 organization
        varchar_60 period
        text description
        int sort_order "default 0"
        timestamp created_at
        timestamp updated_at
    }

    EDUCATIONS {
        bigint id PK
        varchar_150 institution
        varchar_150 program
        varchar_60 period
        text description
        int sort_order "default 0"
        timestamp created_at
        timestamp updated_at
    }
```

## Ringkasan Relasi & Tabel Sistem Laravel

1. **`categories` -> `projects` (One-to-Many)**:
   - Model `Category::projects()` (`hasMany`) dan `Project::category()` (`belongsTo`).
   - Foreign key `projects.category_id` mengacu ke `categories.id` dengan aturan `ON DELETE SET NULL`.
2. **`projects` -> `project_images` (One-to-Many)**:
   - Model `Project::images()` (`hasMany`, urut `sort_order`) dan `ProjectImage::project()` (`belongsTo`).
   - Foreign key `project_images.project_id` mengacu ke `projects.id` dengan aturan `ON DELETE CASCADE`.
3. **Tabel Mandiri Domain Portofolio**:
   - `users`: autentikasi dan otorisasi berbasis kolom `role` (`admin` / `user`) melalui middleware `EnsureAdmin`.
   - `contacts`: pesan masuk dari formulir `/contact`, ditandai dibaca lewat `is_read`.
   - `experiences` & `educations`: data riwayat organisasi dan pendidikan dengan caching database (`portfolio.experiences` dan `portfolio.educations`).
4. **Tabel Infrastruktur Bawaan Laravel** (`0001_01_01_000000` sampai `0001_01_01_000002`):
   - `sessions`, `password_reset_tokens` (autentikasi & sesi).
   - `cache`, `cache_locks` (`CACHE_STORE=database`).
   - `jobs`, `job_batches`, `failed_jobs` (`QUEUE_CONNECTION=database`).
