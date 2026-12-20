# HQ. - Personal Developer Portfolio (Laravel PPW2)

Personal developer portfolio and admin workspace for **Haydar Istma Ulhaq (`HQ.`)**, Applied Bachelor's Degree student in Software Engineering Technology (D4 TRPL) at Universitas Gadjah Mada, Yogyakarta.

Built with **Laravel 13**, **Blade**, **MySQL**, **Tailwind CSS v4**, and lightweight vanilla JavaScript (no frontend SPA framework), preserving all Praktikum Pemrograman Web 2 (PPW2) UAS requirements.

## Key Features

### Public Portfolio
- **Home (`/`)**: Full-bleed dark studio hero (`HQ.`), selected real coursework and team projects (`SteamRent`, `TP Laboratory Research Group Website`, `Personal Portfolio Website`, `Fakultas Sihir UGM`, and planned `TP Laboratory Research Group Android App`), technical skills, and direct contact links.
- **About (`/about`) & Education (`/education`)**: Personal introduction, technical stack, downloadable CV (`public/files/Haydar-Istma-Ulhaq-CV.pdf`), organizational experience, and education timeline powered by database caching (`Cache::remember()`).
- **Projects (`/projects`)**: Prioritizes real projects (`Selected Work` / `In Planning`) ahead of the 25 unique `Practice / Demo` sample records, with tabs by project type, search, category filter, technology filter, date sorting, pagination (`withQueryString()`), and project detail pages with galleries.
- **Contact (`/contact`)**: Validated contact form with rate limiting (`3 requests/min` per IP) and asynchronous `SendContactNotification` queue dispatch.

### Admin Workspace (`/post/*`)
Protected by `auth` and role-based `admin` middleware (`EnsureAdmin`):
- **Dashboard (`/post/dashboard`)**: 6 live metric cards, **Monitoring Cache** widget (`Cache::has()` + clear controls), **Monitoring Queue** widget (`jobs` and `failed_jobs` counts), and recent inbox messages.
- **Projects CRUD (`/post/projects`, `/projects/create`, `/projects/{id}/edit`, `/projects/trash`)**: Create/edit projects with `category_id`, `project_type`, `is_featured`, `repository_url`, `live_url`, thumbnail replacement/cleanup, multi-image gallery uploads, soft delete, restore, and permanent delete.
- **Messages (`/post/contacts`)**: Paginated contact inbox that automatically marks messages as read (`is_read = true`) when opened.
- **Experience & Education (`/post/experiences`, `/post/educations`)**: Create, inline edit (`PUT`), and delete records with automatic cache invalidation (`Cache::forget()`).

### REST API & Rate Limiting
- `GET /api/projects`: Paginated published projects (`ProjectResource`) supporting `?search=` and `?category=<slug>`.
- `GET /api/projects/{project:slug}`: Single published project JSON response (404 JSON for drafts or unknown slugs).
- `GET /api/categories`: Categories with `projects_count` via `withCount('projects')` (`CategoryResource`).
- Named limiter `portfolio-api`: 60 requests/min per IP (HTTP `429 Too Many Requests` when exceeded).

## Architecture & Motion

- **Backend & Views**: Pure Laravel MVC + Blade templates.
- **Styling**: Custom CSS design system tokens in `resources/css/app.css` compiled with Vite + Tailwind CSS v4.
- **Client Interactivity**: Lightweight vanilla JavaScript (~80 lines in `resources/js/app.js`) handling the mobile menu drawer (`Escape` support), `IntersectionObserver` scroll-reveal (honoring `prefers-reduced-motion`), form submit loading states, and inline edit toggles.

## Local Setup & Testing

```bash
composer install
npm install
php artisan migrate
php artisan db:seed
php artisan storage:link
npm run build
php artisan serve
```

Run queue worker for asynchronous contact notifications:

```bash
php artisan queue:work
```

Run the full automated PHPUnit suite:

```bash
php artisan test
```
