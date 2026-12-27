# Week 1 — Database Schema Design

Project: **Job & Application Tracker Portal** (Laravel + Vue 3 + Inertia + Tailwind, MySQL).

Design goals: track companies, job postings, a user's applications, interviews, notes, and saved searches, with integrity rules that prevent duplicate applications and orphaned records. Only fake/synthetic seed data is used.

## Tables

### 1. users

| Column | Type | Nullable | Default | Purpose |
|---|---|---|---|---|
| id | bigint unsigned (PK) | No | auto-increment | Primary key |
| name | varchar(255) | No | — | Display name |
| email | varchar(255), unique | No | — | Login email |
| email_verified_at | timestamp | Yes | null | Email verification time |
| password | varchar(255) | No | — | Hashed password (never plain text) |
| remember_token | varchar(100) | Yes | null | "Remember me" token |
| created_at / updated_at | timestamp | Yes | null | Laravel timestamps |

### 2. companies

| Column | Type | Nullable | Default | Purpose |
|---|---|---|---|---|
| id | bigint unsigned (PK) | No | auto-increment | Primary key |
| name | varchar(255) | No | — | Company name |
| website | varchar(255) | Yes | null | Company website URL |
| location | varchar(255) | Yes | null | City / country or "Remote" |
| industry | varchar(255) | Yes | null | Industry label |
| created_at / updated_at | timestamp | Yes | null | Laravel timestamps |
| deleted_at | timestamp | Yes | null | Soft delete |

### 3. job_postings

| Column | Type | Nullable | Default | Purpose |
|---|---|---|---|---|
| id | bigint unsigned (PK) | No | auto-increment | Primary key |
| company_id | bigint unsigned (FK → companies.id) | No | — | Owning company |
| title | varchar(255) | No | — | Job title |
| description | text | Yes | null | Job description |
| location | varchar(255) | Yes | null | Job location |
| work_mode | enum('remote','hybrid','onsite') | No | 'remote' | Workplace type |
| employment_type | enum('internship','full_time','part_time','contract') | No | 'internship' | Employment type |
| apply_url | varchar(255) | Yes | null | External application link |
| posted_date | date | Yes | null | Date posting was published |
| deadline | date | Yes | null | Application deadline |
| created_at / updated_at | timestamp | Yes | null | Laravel timestamps |
| deleted_at | timestamp | Yes | null | Soft delete |

Indexes: `company_id`, `posted_date`, `deadline`.

### 4. applications

| Column | Type | Nullable | Default | Purpose |
|---|---|---|---|---|
| id | bigint unsigned (PK) | No | auto-increment | Primary key |
| user_id | bigint unsigned (FK → users.id) | No | — | Applicant |
| job_posting_id | bigint unsigned (FK → job_postings.id) | No | — | Posting applied to |
| status | enum('saved','applied','interviewing','offer','rejected','withdrawn') | No | 'applied' | Pipeline status |
| applied_date | date | Yes | null | Date the user applied |
| cover_letter | text | Yes | null | Optional cover letter text |
| resume_path | varchar(255) | Yes | null | Stored resume file path |
| created_at / updated_at | timestamp | Yes | null | Laravel timestamps |
| deleted_at | timestamp | Yes | null | Soft delete |

Constraints and indexes:

- **Composite unique key `unique(user_id, job_posting_id)`** — one application per user per posting, preventing duplicate applications at the database level.
- Index on `status` and on `applied_date` — speeds filtering by pipeline status and sorting/range queries by application date.
- Index on `user_id` and `job_posting_id` (foreign keys).

### 5. interviews

| Column | Type | Nullable | Default | Purpose |
|---|---|---|---|---|
| id | bigint unsigned (PK) | No | auto-increment | Primary key |
| application_id | bigint unsigned (FK → applications.id) | No | — | Application this interview belongs to |
| scheduled_at | datetime | No | — | Interview date and time |
| type | enum('phone','video','onsite','technical','hr') | No | 'video' | Interview type |
| interviewer_name | varchar(255) | Yes | null | Interviewer name |
| location_or_link | varchar(255) | Yes | null | Meeting link or address |
| outcome | enum('pending','passed','failed','cancelled') | No | 'pending' | Interview outcome |
| created_at / updated_at | timestamp | Yes | null | Laravel timestamps |

Indexes: `application_id`, `scheduled_at`.

### 6. notes (optional table 1)

| Column | Type | Nullable | Default | Purpose |
|---|---|---|---|---|
| id | bigint unsigned (PK) | No | auto-increment | Primary key |
| user_id | bigint unsigned (FK → users.id) | No | — | Note owner |
| application_id | bigint unsigned (FK → applications.id) | Yes | null | Related application, if any |
| body | text | No | — | Note content |
| created_at / updated_at | timestamp | Yes | null | Laravel timestamps |

Indexes: `user_id`, `application_id`.

### 7. saved_searches (optional table 2)

| Column | Type | Nullable | Default | Purpose |
|---|---|---|---|---|
| id | bigint unsigned (PK) | No | auto-increment | Primary key |
| user_id | bigint unsigned (FK → users.id) | No | — | Search owner |
| keyword | varchar(255) | Yes | null | Search keyword |
| location | varchar(255) | Yes | null | Location filter |
| work_mode | enum('remote','hybrid','onsite') | Yes | null | Workplace filter |
| created_at / updated_at | timestamp | Yes | null | Laravel timestamps |

Index: `user_id`.

## Relationships and cardinality

- One **company** → many **job_postings** (1:N). A posting belongs to exactly one company.
- One **user** → many **applications** (1:N). An application belongs to exactly one user.
- One **job_posting** → many **applications** (1:N, from different users). An application is for exactly one posting.
- One **application** → many **interviews** (1:N). An interview belongs to exactly one application.
- One **user** → many **notes** (1:N); one **application** → many **notes** (1:N, optional link).
- One **user** → many **saved_searches** (1:N).

## Foreign key ON DELETE behaviour

| Foreign key | ON DELETE | Reason |
|---|---|---|
| job_postings.company_id → companies.id | CASCADE | Postings have no meaning without their company. |
| applications.user_id → users.id | CASCADE | A deleted user's applications are removed with the account. |
| applications.job_posting_id → job_postings.id | **RESTRICT** | Protects application history: a posting cannot be deleted while applications reference it, so history is never silently lost. |
| interviews.application_id → applications.id | CASCADE | Interviews belong to an application; deleting the application removes its interviews, so no orphaned interview records remain. |
| notes.user_id → users.id | CASCADE | Notes are removed with their owner. |
| notes.application_id → applications.id | SET NULL | The note can survive as a general note if the application is deleted. |
| saved_searches.user_id → users.id | CASCADE | Saved searches are removed with their owner. |

Key design decisions:

- **RESTRICT vs CASCADE:** CASCADE is used where the child row is meaningless without the parent (interviews without an application). RESTRICT is used for `applications.job_posting_id` because application history must be protected — deleting a posting must not erase the record that a user applied.
- **Composite unique key** on `(user_id, job_posting_id)` enforces "one application per user per posting" in the database itself, not just in application code.
- **Indexes** on every foreign key, plus `applications(status)`, `applications(applied_date)`, `interviews(scheduled_at)`, and posting dates, because the portal constantly filters by status and sorts by date.
- **Soft deletes** on companies, job_postings, and applications so records can be recovered and history preserved.

## ERD (Mermaid)

```mermaid
erDiagram
    users ||--o{ applications : "applies"
    users ||--o{ notes : "writes"
    users ||--o{ saved_searches : "saves"
    companies ||--o{ job_postings : "publishes"
    job_postings ||--o{ applications : "receives"
    applications ||--o{ interviews : "has"
    applications ||--o{ notes : "has"

    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
    }
    companies {
        bigint id PK
        varchar name
        varchar website
        varchar location
    }
    job_postings {
        bigint id PK
        bigint company_id FK
        varchar title
        varchar work_mode
        date posted_date
        date deadline
    }
    applications {
        bigint id PK
        bigint user_id FK
        bigint job_posting_id FK
        varchar status
        date applied_date
    }
    interviews {
        bigint id PK
        bigint application_id FK
        datetime scheduled_at
        varchar type
        varchar outcome
    }
    notes {
        bigint id PK
        bigint user_id FK
        bigint application_id FK
        text body
    }
    saved_searches {
        bigint id PK
        bigint user_id FK
        varchar keyword
        varchar location
        varchar work_mode
    }
```

## Migration order

Migrations run in dependency order so referenced tables exist first:

1. `create_users_table`
2. `create_companies_table`
3. `create_job_postings_table` (FK → companies)
4. `create_applications_table` (FK → users, job_postings)
5. `create_interviews_table` (FK → applications)
6. `create_notes_table` (FK → users, applications)
7. `create_saved_searches_table` (FK → users)

## Seed-data rules (fake data only)

- 2 demo users with `@example.com` emails and a known local-only demo password hash.
- 3 fake companies.
- 5 fake job postings across those companies.
- 4 applications in varied statuses: Applied, Interviewing, Offer, Rejected.
- 2 interviews attached to the Interviewing/Offer applications.
- Never seed real names, real emails, real passwords, or private data.
