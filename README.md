# WanderIndia — Full-Stack Tourism Web Application

A dynamic, responsive tourism portal built with **HTML5, CSS3, Bootstrap 5, JavaScript, PHP 8, and MySQL**. Users can discover curated destinations across India, filter and sort itineraries, save favorites, submit reviews, request bookings, and manage their profile—while administrators can manage the destination catalog and booking statuses from a dedicated console.

> **Author:** Yugmani Sahu · [LinkedIn](https://www.linkedin.com/in/yugmani-sahu/)

---

## Features

### Traveler Experience
- **Dynamic Homepage (`index.php`):** Hero search bar, live portal stats, and featured destinations grid.
- **Interactive Discovery (`destinations.php`):** Search by keyword, filter by category (`Nature`, `Heritage`, `Beach`, `Adventure`, `Spiritual`, `Hill Station`), set max budget, and sort by featured/price/duration.
- **Destination Detail & Booking (`destination.php`):** Full description, trip highlights, live JavaScript trip-cost estimator, authenticated booking submission, wishlist toggle, and 1–5 star traveler reviews.
- **Account Management (`register.php`, `login.php`, `logout.php`, `dashboard.php`):** Secure registration/login, profile updates, booking history with cancellation, and saved favorites.

### Admin & API
- **Admin Console (`admin/index.php`):** KPI summary cards (users, destinations, bookings, confirmed revenue), booking status updates (`pending` / `confirmed` / `cancelled`), and destination CRUD (add & delete listings).
- **JSON API (`api/destinations.php`):** Filterable endpoint returning destination JSON for headless or JS integrations:
  ```
  GET /api/destinations.php?q=goa&category=Beach
  ```

---

## Security Practices

- **SQL Injection Prevention:** 100% PDO prepared statements (`ATTR_EMULATE_PREPARES => false`).
- **Password Storage:** PHP `password_hash(..., PASSWORD_BCRYPT)` and `password_verify()`.
- **CSRF Protection:** Per-session `random_bytes(32)` tokens verified via `hash_equals()` on every `POST` form.
- **XSS Prevention:** All dynamic template output escaped with `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`.
- **Session Hardening:** `httponly`, `samesite=Lax`, conditional `secure` cookie flags, and `session_regenerate_id(true)` on login/registration.
- **Role-Based Access Control:** Admin actions protected by `require_admin()`.

---

## Database Schema

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : places
    USERS ||--o{ REVIEWS : writes
    USERS ||--o{ FAVORITES : saves
    DESTINATIONS ||--o{ BOOKINGS : receives
    DESTINATIONS ||--o{ REVIEWS : gets
    DESTINATIONS ||--o{ FAVORITES : bookmarked_in

    USERS {
        int id PK
        string full_name
        string email UK
        string password_hash
        enum role
        string phone
    }
    DESTINATIONS {
        int id PK
        string title
        string slug UK
        string location
        string state
        enum category
        decimal price_per_person
        tinyint duration_days
        boolean is_featured
    }
    BOOKINGS {
        int id PK
        int user_id FK
        int destination_id FK
        date travel_date
        tinyint travelers
        decimal total_price
        enum status
    }
    REVIEWS {
        int id PK
        int user_id FK
        int destination_id FK
        tinyint rating
        text comment
    }
    FAVORITES {
        int user_id PK,FK
        int destination_id PK,FK
    }
```

---

## Project Structure

```text
tourism-web-application/
├── admin/
│   └── index.php                 # Admin CRUD & booking management panel
├── api/
│   └── destinations.php          # JSON REST endpoint for destinations
├── assets/
│   ├── css/style.css             # Custom responsive theme styles
│   └── js/main.js                # Cost estimator, validation & UX helpers
├── database/
│   ├── schema.sql                # Normalized MySQL schema + indexes + FKs
│   ├── seed.sql                  # 8 curated Indian destination itineraries
│   └── setup_demo_users.php      # CLI script to seed demo bcrypt accounts
├── includes/
│   ├── auth.php                  # Session bootstrap & auth guards
│   ├── config.example.php        # Template configuration (copy to config.php)
│   ├── csrf.php                  # CSRF token helpers
│   ├── db.php                    # Shared PDO connection factory
│   ├── footer.php                # Shared Bootstrap footer layout
│   ├── header.php                # Shared responsive navbar & flash alerts
│   └── helpers.php               # Escaping, formatting, URL & flash helpers
├── index.php                     # Homepage
├── destinations.php              # Search, filter & sort catalog
├── destination.php               # Detail view, booking, reviews & wishlist
├── login.php                     # User login
├── register.php                  # User registration
├── logout.php                    # Session teardown
└── dashboard.php                 # User trips, favorites & profile management
```

---

## Quickstart (Local Setup)

### Option A: PHP Built-in Server + MySQL
1. **Create database & seed destinations:**
   ```bash
   mysql -u root -p < database/schema.sql
   mysql -u root -p < database/seed.sql
   ```
2. **Configure DB credentials:**
   ```bash
   cp includes/config.example.php includes/config.php
   # Edit db_user / db_pass in includes/config.php
   ```
3. **Seed demo accounts (real bcrypt hashes):**
   ```bash
   php database/setup_demo_users.php
   ```
   - Admin: `admin@wanderindia.local` / `Admin@123`
   - User: `demo@wanderindia.local` / `Demo@123`
4. **Start the server:**
   ```bash
   php -S 127.0.0.1:8000
   ```
   Open `http://127.0.0.1:8000` in your browser.

### Option B: XAMPP / WAMP / Laragon
1. Place the project folder inside `htdocs/` (or `www/`).
2. Start **Apache** and **MySQL** in the control panel.
3. Import `database/schema.sql` and `database/seed.sql` via **phpMyAdmin**.
4. Copy `includes/config.example.php` to `includes/config.php` and set `'base_url' => '/tourism-web-application'`.
5. Run `php database/setup_demo_users.php` from terminal.
6. Visit `http://localhost/tourism-web-application/`.

---

## License

MIT License — see [LICENSE](LICENSE).
