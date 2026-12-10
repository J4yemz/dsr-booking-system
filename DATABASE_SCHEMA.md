# DSR Beach Resort — Database Schema & CRUD Specification

## 1. Overview

This database schema supports the **DSR Beach Resort Cottage Booking System** with **two roles only** (`admin` and `user`) and **username-based authentication**. Guests must register and sign in before submitting a cottage reservation, while admins manage cottage inventory, blocked dates, and booking approvals.

---

## 2. Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : creates
    COTTAGES ||--o{ BOOKINGS : receives
    COTTAGES ||--o{ BLOCKED_DATES : restricts

    USERS {
        bigint id PK
        string name
        string username UK
        string email UK "nullable"
        string phone "nullable"
        string role "admin | user"
        string password
        string remember_token "nullable"
        timestamp created_at
        timestamp updated_at
    }

    COTTAGES {
        bigint id PK
        string name
        string slug UK
        string category "beachfront | family | cabana | pavilion"
        text description
        int capacity
        decimal day_rate
        decimal overnight_rate
        json amenities "nullable"
        string status "available | maintenance | inactive"
        timestamp created_at
        timestamp updated_at
    }

    BOOKINGS {
        bigint id PK
        string booking_code UK
        bigint user_id FK
        bigint cottage_id FK
        string booking_type "day_use | overnight"
        date check_in_date
        date check_out_date
        int guests_count
        decimal total_amount
        string payment_status "unpaid | partial | paid | refunded"
        string payment_reference "nullable"
        string status "pending | confirmed | checked_in | completed | cancelled"
        text special_requests "nullable"
        timestamp cancelled_at "nullable"
        string cancellation_reason "nullable"
        timestamp created_at
        timestamp updated_at
    }

    BLOCKED_DATES {
        bigint id PK
        bigint cottage_id FK "nullable (null = whole resort)"
        date blocked_date
        string reason "nullable"
        timestamp created_at
        timestamp updated_at
    }
```

---

## 3. Table Definitions

### 3.1 `users`
Stores both **User (Guest)** and **Admin** accounts. Login uses `username` + `password`; registration collects `name`, `username`, `password`, and `password_confirmation`.

| Column | Type | Nullable | Default / Constraint | Purpose |
| :--- | :--- | :---: | :--- | :--- |
| `id` | `bigint unsigned` | No | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique user ID |
| `name` | `varchar(191)` | No | — | Display / full name |
| `username` | `varchar(191)` | No | `UNIQUE` | Login identifier |
| `email` | `varchar(191)` | Yes | `UNIQUE` | Optional contact email |
| `phone` | `varchar(30)` | Yes | — | Optional mobile number |
| `role` | `varchar(20)` | No | `'user'`, `INDEX` | `'user'` or `'admin'` |
| `email_verified_at` | `timestamp` | Yes | `NULL` | Optional verification timestamp |
| `password` | `varchar(191)` | No | — | Bcrypt/Argon2 hashed password |
| `remember_token` | `varchar(100)` | Yes | `NULL` | "Remember me" session token |
| `created_at` | `timestamp` | Yes | `NULL` | Record creation time |
| `updated_at` | `timestamp` | Yes | `NULL` | Last update time |

### 3.2 `cottages`
Stores bookable resort cottages, rates, capacity, and availability status.

| Column | Type | Nullable | Default / Constraint | Purpose |
| :--- | :--- | :---: | :--- | :--- |
| `id` | `bigint unsigned` | No | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique cottage ID |
| `name` | `varchar(191)` | No | — | Cottage name (e.g., `Coral Cove Cottage`) |
| `slug` | `varchar(191)` | No | `UNIQUE` | URL slug |
| `category` | `varchar(50)` | No | `INDEX` | `beachfront`, `family`, `cabana`, `pavilion` |
| `description` | `text` | No | — | Cottage description |
| `capacity` | `int unsigned` | No | — | Maximum allowed guests |
| `day_rate` | `decimal(10,2)` | No | — | Rate for Day Use (8:00 AM – 5:00 PM) |
| `overnight_rate` | `decimal(10,2)` | No | — | Per-night overnight rate |
| `amenities` | `json` | Yes | `NULL` | Array of amenity tags |
| `status` | `varchar(30)` | No | `'available'`, `INDEX` | `available`, `maintenance`, `inactive` |
| `created_at` | `timestamp` | Yes | `NULL` | Record creation time |
| `updated_at` | `timestamp` | Yes | `NULL` | Last update time |

### 3.3 `bookings`
Stores cottage reservations created by authenticated Users (`role = 'user'` or `'admin'`).

| Column | Type | Nullable | Default / Constraint | Purpose |
| :--- | :--- | :---: | :--- | :--- |
| `id` | `bigint unsigned` | No | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique booking ID |
| `booking_code` | `varchar(40)` | No | `UNIQUE` | Human-readable reference (e.g., `DSR-2026-0001`) |
| `user_id` | `bigint unsigned` | No | `FK -> users.id` (`CASCADE`) | Booking owner |
| `cottage_id` | `bigint unsigned` | No | `FK -> cottages.id` (`CASCADE`) | Reserved cottage |
| `booking_type` | `varchar(20)` | No | — | `day_use` or `overnight` |
| `check_in_date` | `date` | No | `INDEX` | Arrival / day-use date |
| `check_out_date` | `date` | No | `INDEX` | Departure date (`= check_in_date` for `day_use`) |
| `guests_count` | `int unsigned` | No | — | Guest headcount (`<= cottage.capacity`) |
| `total_amount` | `decimal(10,2)` | No | — | Server-calculated total amount |
| `payment_status` | `varchar(20)` | No | `'unpaid'` | `unpaid`, `partial`, `paid`, `refunded` |
| `payment_reference` | `varchar(191)` | Yes | `NULL` | Payment receipt / reference number |
| `status` | `varchar(20)` | No | `'pending'`, `INDEX` | `pending`, `confirmed`, `checked_in`, `completed`, `cancelled` |
| `special_requests` | `text` | Yes | `NULL` | Optional guest notes |
| `cancelled_at` | `timestamp` | Yes | `NULL` | Cancellation timestamp |
| `cancellation_reason` | `varchar(191)` | Yes | `NULL` | Cancellation note |
| `created_at` | `timestamp` | Yes | `NULL` | Record creation time |
| `updated_at` | `timestamp` | Yes | `NULL` | Last update time |

**Composite Index:** `(cottage_id, check_in_date, check_out_date, status)` for fast overlap checks.

### 3.4 `blocked_dates`
Allows Admins to close specific cottages (or the entire resort) for maintenance or private events.

| Column | Type | Nullable | Default / Constraint | Purpose |
| :--- | :--- | :---: | :--- | :--- |
| `id` | `bigint unsigned` | No | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique block ID |
| `cottage_id` | `bigint unsigned` | Yes | `FK -> cottages.id` (`CASCADE`) | `NULL` blocks all cottages; otherwise specific cottage |
| `blocked_date` | `date` | No | `INDEX` | Date unavailable for booking |
| `reason` | `varchar(191)` | Yes | `NULL` | Maintenance / holiday / event note |
| `created_at` | `timestamp` | Yes | `NULL` | Record creation time |
| `updated_at` | `timestamp` | Yes | `NULL` | Last update time |

---

## 4. Authentication & Authorization Rules

1. **Account Required Before Booking:**
   - Guests can browse the landing page (`/`) and view cottages.
   - Booking routes (`/bookings/create`, `POST /bookings`, `/dashboard`) require `auth` middleware. Unauthenticated visitors are redirected to `/login` (with a direct link to `/register`).
2. **Username-Only Login & Registration Confirmation:**
   - **Login (`POST /login`):** Validates `username` (required string) and `password` (required string). Uses `Auth::attempt(['username' => ..., 'password' => ...])`.
   - **Register (`POST /register`):** Validates `name`, `username` (unique, `alpha_dash`), `password` (`min:8`, `confirmed`), and `password_confirmation`. Assigns `role = UserRole::User`.
3. **Role-Based Access Control (`admin` vs `user`):**
   - `admin` middleware (`EnsureUserIsAdmin`) blocks non-admin users from `/admin/*` with HTTP `403`.
   - `BookingPolicy` ensures a `User` can only `view` or `cancel` their own bookings (`$booking->user_id === $user->id`), while `Admin` can view and manage all bookings.

---

## 5. CRUD Matrix & Operations

### 5.1 Users (Accounts & Auth)
| Operation | Route | Role | Validation / Behavior |
| :--- | :--- | :--- | :--- |
| **Create (Register)** | `GET /register`, `POST /register` | Guest | Validates `name`, unique `username`, `password` + `password_confirmation`; hashes password; creates `role = 'user'`; logs user in. |
| **Read (Session Login)** | `GET /login`, `POST /login` | Guest | Authenticates via `username` & `password` only; redirects `admin` to `/admin/dashboard` and `user` to `/dashboard`. |
| **Read (Admin List)** | `GET /admin/users` | Admin | Lists registered users and admins with booking counts (planned/optional admin view). |
| **Update (Profile/Password)** | `PATCH /profile` | User / Admin | Updates own `name`, `phone`, or password (requires current password + confirmation). |
| **Delete (Logout)** | `POST /logout` | User / Admin | Invalidates session and regenerates CSRF token. |

### 5.2 Cottages CRUD (Admin Managed, Public/User Readable)
| Operation | Route | Role | Validation / Behavior |
| :--- | :--- | :--- | :--- |
| **Create** | `GET /admin/cottages/create`, `POST /admin/cottages` | Admin | Validates `name`, `category`, `description`, `capacity` (`>= 1`), `day_rate`, `overnight_rate`, `amenities`, `status`; auto-generates unique `slug`. |
| **Read (List/Detail)** | `GET /` / `GET /admin/cottages` | Public / Admin | Public sees `status = 'available'` cottages; Admin sees all cottages including `maintenance` and `inactive`. |
| **Update** | `GET /admin/cottages/{cottage}/edit`, `PUT /admin/cottages/{cottage}` | Admin | Updates cottage rates, capacity, amenities, description, and operational `status`. |
| **Delete** | `DELETE /admin/cottages/{cottage}` | Admin | Deletes cottage if no active bookings exist; otherwise blocks deletion and recommends marking `inactive`. |

### 5.3 Bookings CRUD (User Creates/Reads/Cancels, Admin Manages All)
| Operation | Route | Role | Validation / Behavior |
| :--- | :--- | :--- | :--- |
| **Create** | `GET /bookings/create`, `POST /bookings` | Authenticated User / Admin | Requires login. Validates `cottage_id`, `booking_type`, `check_in_date`, `check_out_date`, `guests_count <= capacity`. Runs `DB::transaction` with `lockForUpdate()`, checks overlap & `blocked_dates`, computes `total_amount` server-side, saves `status = 'pending'`. |
| **Read (Own)** | `GET /dashboard`, `GET /bookings/{booking}` | User | User views only bookings where `user_id = auth()->id()`. |
| **Read (All)** | `GET /admin/dashboard`, `GET /admin/bookings` | Admin | Admin views all bookings, filterable by status/date/code. |
| **Update (Status/Payment)** | `PATCH /admin/bookings/{booking}/status` | Admin | Transitions `pending -> confirmed -> checked_in -> completed` or `cancelled`, and updates `payment_status` (`unpaid`, `partial`, `paid`, `refunded`). |
| **Delete / Cancel** | `PATCH /bookings/{booking}/cancel` | User (own) / Admin | Sets `status = 'cancelled'`, records `cancelled_at` & optional `cancellation_reason`. Preserves audit history rather than hard-deleting. |

### 5.4 Blocked Dates CRUD (Admin Only)
| Operation | Route | Role | Validation / Behavior |
| :--- | :--- | :--- | :--- |
| **Create** | `POST /admin/blocked-dates` | Admin | Blocks a date for a specific `cottage_id` or resort-wide (`cottage_id = null`) with an optional `reason`. |
| **Read** | `GET /admin/blocked-dates` | Admin | Lists upcoming blocked dates ordered chronologically. |
| **Update** | `PATCH /admin/blocked-dates/{blockedDate}` | Admin | Updates `blocked_date` or `reason`. |
| **Delete** | `DELETE /admin/blocked-dates/{blockedDate}` | Admin | Removes the date block so the cottage becomes bookable again. |
