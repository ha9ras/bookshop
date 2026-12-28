# BookResell — Second-Hand Book Marketplace

A full-stack second-hand book marketplace built with **PHP 8+**, **MySQL / MariaDB (PDO)**, and **Bootstrap 5.3**, following a custom **MVC Front-Controller** architecture with role-based portals (**Customer**, **Seller**, and **Admin**), shopping cart & transactional checkout, printable invoices, and sales analytics.

![PHP](https://img.shields.io/badge/Backend-PHP%208%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL%20%2F%20PDO-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/UI-Bootstrap%205.3-7952B3?logo=bootstrap&logoColor=white)
![Architecture](https://img.shields.io/badge/Pattern-MVC%20%2B%20Singleton%20%2B%20Factory-0F766E)
![License](https://img.shields.io/badge/License-MIT-blue)

---

## Screenshots

| Storefront Home | Book Catalog & Filters |
| :---: | :---: |
| ![BookResell Home](docs-assets/screenshot-home.png) | ![BookResell Catalog](docs-assets/screenshot-catalog.png) |

| Seller Portal (My Books) | Admin Dashboard & Sales Report |
| :---: | :---: |
| ![Seller My Books](docs-assets/screenshot-seller-books.png) | ![Admin Dashboard](docs-assets/screenshot-admin-dashboard.png) |

---

## Key Features

- **Accounts & Role-Based Access (`AuthController`, `Controller::need()`):** Register, login, logout, profile updates, password changes, and role-gated access for **Customer**, **Seller**, and **Admin**.
- **Catalog & Advanced Search (`BookController`, `BookModel`):** Browse listings, inspect detailed book views, search by title/author, and filter by category and price range.
- **Seller Book Management:** Add, edit, and delete listings with validated cover image uploads.
- **Shopping Cart & Transactional Checkout (`CartController`, `OrderController`, `PaymentModel`):** Update quantities, place atomic stock-decrementing orders inside MySQL transactions, choose payment method via `PaymentFactory` (Card, Cash, Wallet), view order history, and print invoices.
- **Admin Dashboard (`AdminController`):** KPI overview (users, books, orders, revenue), 14-day sales report, user list, book moderation, and order status lifecycle management.

---

## Architecture & Diagrams

### Request Lifecycle (MVC Front Controller)

```mermaid
flowchart LR
    B["Browser"] --> F["index.php (Front Controller + Auth Middleware)"]
    F --> C["Controllers"]
    C --> M["Models"]
    M --> D[("MySQL via Database Singleton")]
    C --> V["Views (Bootstrap 5)"]
```

### Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ books : sells
    categories ||--o{ books : has
    books ||--o{ book_images : has
    users ||--|| cart : owns
    cart ||--o{ cart_items : contains
    users ||--o{ orders : places
    orders ||--o{ order_items : contains
    orders ||--o{ payments : paid_by
    books ||--o{ reviews : receives
    users ||--o{ notifications : gets
```

### Checkout Sequence

```mermaid
sequenceDiagram
    Customer->>OrderController: POST checkout(address, method)
    OrderController->>CartModel: items(uid)
    OrderController->>OrderModel: checkout()
    OrderModel->>PaymentFactory: create(method)
    PaymentFactory-->>OrderModel: PaymentMethod
    OrderModel->>MySQL: stock, order, items, payment (transaction)
    OrderController-->>Customer: confirmation
```

### Design Patterns

| Pattern | Location | Purpose |
| :--- | :--- | :--- |
| **Singleton** | `config/Database.php` | Shares one PDO database connection per request to avoid redundant connections. |
| **Factory** | `PaymentFactory` in `models/PaymentModel.php` | Instantiates `CardPayment`, `CashPayment`, or `WalletPayment` without coupling checkout to concrete classes. |

---

## Security Highlights

- **SQL Injection Prevention:** PDO prepared statements (`ATTR_EMULATE_PREPARES => false`) across all models.
- **XSS Prevention:** Output escaping via `e()` (`htmlspecialchars`).
- **CSRF Protection:** Per-session CSRF token validated on every `POST` request in `index.php`.
- **Password & Session Hardening:** `password_hash()` / `password_verify()` (bcrypt) and centralized role middleware.
- **Upload Safety:** Image upload directory hardened with `assets/images/uploads/.htaccess`.

---

## Demo Walkthrough & Local Setup (XAMPP)

1. Copy this folder into `C:\xampp\htdocs\bookshop` and start **Apache** and **MySQL** in XAMPP.
2. Open **phpMyAdmin**, create/import `database/schema.sql`.
3. Visit `http://localhost/bookshop/install.php` once to seed demo accounts and sample listings *(delete `install.php` afterward in production)*.
4. Open `http://localhost/bookshop/`.

### Suggested Demo Flow
1. **Guest / Customer:** Browse the homepage, filter books by category/price, add a book to cart, check out, and inspect the printable invoice.
2. **Seller:** Sign in to **My Books** to create, edit, or delete book listings with cover images.
3. **Admin:** Open **Admin → Dashboard** to inspect revenue KPIs, the 14-day sales table, users, book moderation, and order status updates.

### Local Seed Accounts (created by `install.php`)

| Role | Email | Password |
| :--- | :--- | :--- |
| Admin | `admin@books.test` | `Admin@123` |
| Seller | `seller@books.test` | `Seller@123` |
| Customer | `customer@books.test` | `Customer@123` |

---

## Project Structure

```text
bookshop/
├── index.php                # Front Controller & route dispatcher
├── install.php              # One-time demo data seeder
├── config/                  # Database Singleton & app config
├── controllers/             # Auth, Book, Cart, Order, Admin controllers
├── models/                  # PDO models & PaymentFactory
├── helpers/                 # Validation, escaping & CSRF helpers
├── database/schema.sql      # Normalized MySQL schema
├── views/                   # Bootstrap 5 views (auth, books, cart, orders, admin)
├── assets/                  # CSS, JS, placeholder SVG & upload hardening
└── docs-assets/             # Application screenshots
```

---

## License

This project is licensed under the [MIT License](LICENSE).
