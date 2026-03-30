# NexusCRM — Learning Project

A fully designed CRM (Customer Relationship Management) system UI built in pure **HTML + CSS**, ready to be connected to a **Laravel + MySQL** backend.

---

## 🎯 Purpose

This project is built for **learning**. The goal is to understand:
- How to structure a real-world multi-page web application
- How to build a professional CSS design system from scratch
- How Laravel MVC works (routes, controllers, Blade views)
- How to model a database for a CRM (MySQL + Eloquent)
- How to convert an HTML UI into a working Laravel application

---

## 📁 File Structure

```
learning-project/
├── login.html              ← Authentication page
├── dashboard.html          ← Main overview + stats
├── contacts.html           ← Contacts list with search
├── contact-detail.html     ← Single contact profile
├── deals.html              ← Kanban pipeline (5 stages)
├── tasks.html              ← Task list with priority & filters
│
├── css/
│   ├── variables.css       ← Design tokens (colors, spacing, fonts)
│   ├── components.css      ← Buttons, cards, badges, table, kanban
│   ├── sidebar.css         ← Sidebar navigation component
│   └── app.css             ← Page layouts & responsiveness
│
├── docs/
│   └── index.html          ← Full developer documentation
│
└── README.md               ← This file
```

---

## 📄 Pages

| Page | File | Description |
|------|------|-------------|
| Login | `login.html` | Auth form → Laravel `POST /login` |
| Dashboard | `dashboard.html` | Stats, activity, pipeline summary |
| Contacts | `contacts.html` | Searchable contacts table |
| Contact Detail | `contact-detail.html` | Profile, deals, tasks, notes |
| Deals Pipeline | `deals.html` | Kanban board — 5 pipeline stages |
| Tasks | `tasks.html` | Task list with filters & priorities |
| Documentation | `docs/index.html` | Laravel integration guide |

---

## 🚀 How to View the UI

Simply open any `.html` file in your web browser — no server needed:

```bash
# Open in your default browser
open login.html
```

Or use VS Code **Live Server** extension for auto-reload.

---

## 🔧 How to Connect to Laravel

See the full developer guide in **`docs/index.html`** or follow these steps:

### 1. Create a Laravel project

```bash
composer create-project laravel/laravel crm-backend
cd crm-backend
```

### 2. Configure your database (`.env`)

```
DB_CONNECTION=mysql
DB_DATABASE=nexus_crm
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Create the database

```sql
CREATE DATABASE nexus_crm;
```

### 4. Copy CSS to public

```bash
cp -r ../css public/css
```

### 5. Run migrations and start server

```bash
php artisan migrate
php artisan serve
```

### 6. Convert HTML → Blade

- Rename each `.html` file to `.blade.php`
- Move to `resources/views/`
- Add `@csrf` to all forms
- Replace static data with `{{ $variable }}`
- Add `@foreach` loops for lists

---

## 🎨 Design System

All styles use **CSS custom properties** (variables) defined in `css/variables.css`:

```css
:root {
  --primary: #6366f1;     /* Indigo — brand color */
  --success: #22c55e;     /* Green — active, won */
  --warning: #f59e0b;     /* Orange — lead, medium */
  --danger:  #ef4444;     /* Red — lost, high priority */
  --bg-root: #090c18;     /* Dark background */
}
```

To **change the color theme**, only edit `variables.css` — the rest updates automatically.

---

## 🗄️ Database Tables

| Table | Key Columns |
|-------|-------------|
| `contacts` | id, first_name, last_name, email, company, status |
| `deals` | id, contact_id, title, value, stage, close_date |
| `tasks` | id, contact_id, title, priority, status, due_date |
| `notes` | id, contact_id, user_id, body |

---

## 📚 Learning Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [Blade Templates](https://laravel.com/docs/blade)
- [Laravel Breeze (Auth)](https://laravel.com/docs/starter-kits)
- [MySQL Tutorial](https://www.mysqltutorial.org/)
- [CSS Custom Properties (MDN)](https://developer.mozilla.org/en-US/docs/Web/CSS/Using_CSS_custom_properties)

---

## 📖 License

This project is for **educational purposes**. Free to use and modify.
