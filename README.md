# DelphianLogic in Action — PHP/MySQL CRUD + Interactive Section

## Project Structure

```
project/
├── index.php               ← Public-facing page (the designed section)
├── php/
│   ├── config.php          ← DB credentials & helper functions
│   └── schema.sql          ← Database schema + seed data
├── api/
│   ├── categories.php      ← CRUD API for categories (tabs)
│   └── slides.php          ← CRUD API for slides
├── admin/
│   └── index.php           ← Full CRUD admin panel
└── assets/                 ← Images & SVG icons
    ├── DL-learning.svg
    ├── DL-technology.svg
    ├── DL-communication.svg
    ├── DL-Technology.jpg
    ├── ai.jpg
    ├── cloud.jpg
    ├── arrow-right.svg
    ├── plus-01.svg
    └── minus-01.svg
```

---

## Setup Instructions

### 1. Database
```sql
-- Run in MySQL:
source php/schema.sql;
```
Or import `php/schema.sql` via phpMyAdmin.

### 2. Configure DB credentials
Edit `php/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'delphianlogic');
```

### 3. Deploy
Place the `project/` folder inside your web server's document root (e.g. `/var/www/html/` or `htdocs/`).

### 4. Access
- **Public site:** `http://localhost/project/index.php`
- **Admin panel:** `http://localhost/project/admin/index.php`

---

## Features

### Public Frontend (`index.php`)
- **Desktop (≥768px):**
  - **Column 1** — Category tabs (Learning / Technology / Communication)
  - **Column 2** — Slide content panel (tag, title, Learn More link, dot navigation)
  - **Column 3** — Synchronized 1:1 image that changes with the slider
  - Auto-advances every 5 seconds
  - Tabs switch the entire slider and reset image

- **Mobile (<768px):**
  - Accordion replaces tabs (plus/minus icons)
  - Slider inside each accordion panel with background images from Column 3
  - Dot navigation per panel

### Admin Panel (`admin/index.php`)
- **Categories:** Create, Read, Update, Delete (soft delete)
- **Slides:** Create, Read, Update, Delete; filter by category
- Live toast notifications
- All changes reflect immediately on the public page

### REST API
| Endpoint | Method | Action |
|---|---|---|
| `api/categories.php` | GET | List all active categories |
| `api/categories.php?id=1` | GET | Get single category |
| `api/categories.php` | POST | Create category |
| `api/categories.php?id=1` | PUT | Update category |
| `api/categories.php?id=1` | DELETE | Soft-delete category |
| `api/slides.php` | GET | All categories with slides (nested) |
| `api/slides.php?category_id=1` | GET | Slides for a category |
| `api/slides.php?id=5` | GET | Single slide |
| `api/slides.php` | POST | Create slide |
| `api/slides.php?id=5` | PUT | Update slide |
| `api/slides.php?id=5` | DELETE | Soft-delete slide |

---

## Style Guide (from Moodboard)
| Token | Value |
|---|---|
| Brand Primary (red) | `#c4351e` |
| Brand Secondary (navy) | `#11324d` |
| Brand Fourth (teal) | `#64b4c8` |
| Font — Headings | Titillium Web |
| Font — Body | Open Sans |
