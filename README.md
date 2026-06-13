# WPoets Full Stack Developer Assignment: Content Slider CRUD Application

A production-quality CRUD content slider application built using PHP (OOP, MVC architecture), MySQL (PDO), jQuery, and Bootstrap 5. It presents a highly aesthetic, responsive user interface featuring category-tabbed content sliders on desktop and accordion-based sliders on mobile.

---

## Features

### Public Frontend
- **Desktop 3-Column Layout**:
  - **Left Column**: Vertical category tabs with visual SVGs/Icons and an active selection indicator.
  - **Middle Column**: A custom-styled Slick Slider displaying active slide details (Badge, Title, Description, and CTA Button).
  - **Right Column**: A 1:1 aspect-ratio image container synchronized with the active slide in Column 2. Transitions occur via a smooth cross-fade animation.
- **Mobile Accordion Layout**:
  - Automatically collapses the 3-column layout on screens < 768px.
  - Category tabs are replaced by a Bootstrap Accordion.
  - Inside each accordion body, slide items display with their image as the background cover, overlaid with high-contrast text.

### Admin Dashboard (CRUD Panel)
- **Interactive Single-Page Feel**: Full CRUD operations executed over AJAX to prevent screen flashing.
- **Categories CRUD**: Add, edit, delete, toggle status, and change sort order. Supports uploading vector icons (SVG) or images.
- **Slides CRUD**: Add, edit, delete, toggle status, and change sort order. Includes filtering slides by category.
- **Dynamic Sort Ordering**: Sort order can be modified directly in tables using up/down arrows or inline numerical inputs.

---

## Folder Structure

```
full-stack-test/
├── config/
│   └── database.php       # Database PDO connection wrapper
├── controllers/
│   ├── Helper.php         # Security helpers (CSRF, XSS, upload validation)
│   ├── CategoryController.php
│   └── SlideController.php
├── models/
│   ├── Category.php
│   └── Slide.php
├── views/
│   ├── admin/
│   │   ├── index.php       # Dashboard overview
│   │   ├── categories.php  # Categories management CRUD template
│   │   └── slides.php      # Slides management CRUD template
│   └── public/
│       └── slider.php      # Public content slider template
├── assets/
│   ├── css/
│   │   └── style.css       # Custom styling, design tokens, animations
│   └── js/
│       ├── app.js          # Public page interactions and slide sync logic
│       └── admin.js        # Admin AJAX CRUD actions & confirmation modals
├── uploads/                # User uploaded media directory
├── ajax/
│   ├── categories.php      # AJAX endpoint router for categories
│   └── slides.php          # AJAX endpoint router for slides
├── database/
│   ├── schema.sql          # DB schema structure
│   └── seed.php            # Migration and database seeding script
├── files/                  # Given design and seed image assets
├── index.php               # Front controller / router
├── Answers to technical questions.md # Written interview answers
└── README.md               # Documentation
```

---

## Installation & Setup

### Prerequisites
- PHP 8.x
- MySQL 8.x
- Web browser

### 1. Database Creation & Seeding
The application provides an automated script to create the database, generate tables, copy default media files to the uploads folder, and seed demo content.

Open your terminal in the root project directory (`full-stack-test`) and run:
```bash
php database/seed.php
```
*Note: The script connects to MySQL using host `127.0.0.1`, user `root`, and password `password`. Make sure these credentials are correct or modify them in `database/seed.php` and `config/database.php` if necessary.*

### 2. Start Built-in Server
Run PHP's built-in web server inside the root folder:
```bash
php -S localhost:8000
```

### 3. Open in Browser
Visit the application in your browser:
[http://localhost:8000](http://localhost:8000)

Navigate to the Admin Panel by clicking the **Admin Panel** button in the top navigation bar to test the CRUD, sorting, and status toggles.

---

## Security Implementations

- **SQL Injection Prevention**: All database queries utilize **PDO prepared statements** with bound parameters. Database emulation is disabled to enforce native binds.
- **CSRF Protection**: Form actions and AJAX requests are validated using cryptographic session-based anti-CSRF tokens.
- **XSS Protection**: Dynamic frontend data is escaped before output rendering using an escaping wrapper.
- **File Upload Security**:
  - Verifies file MIME types against an allowlist using `finfo` (supports `image/png`, `image/jpeg`, `image/svg+xml`, etc.).
  - File size validation capped at 2MB.
  - Uploaded filenames are sanitized and given a unique prepended timestamp to prevent overlaps and directory traversal.
- **Database Cascades**: Category deletion cascades to delete corresponding slides cleanly.