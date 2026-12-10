# DSR Beach Resort — Cottage Booking System Plan

## 1. Overview & Scope

This document outlines the architecture, database schema, user flows, routes, and implementation plan for the **DSR Beach Resort Cottage Booking System** built on **Laravel 13**, **PHP 8.5**, and **Tailwind CSS v4**.

The system is intentionally scoped to **two roles only**:
- **User (Guest):** Browses cottages, checks date availability, creates cottage reservations, views booking status/receipts, and cancels eligible bookings.
- **Admin:** Manages resort cottages, pricing, blocked dates, booking approvals, payment verification, check-in/check-out status, and operational metrics.

---

## 2. User Roles & Permissions Matrix

| Capability | Public Visitor | User (Guest) | Admin |
| :--- | :---: | :---: | :---: |
| View landing page & resort overview | Yes | Yes | Yes |
| Browse cottages & view amenities/rates | Yes | Yes | Yes |
| Check real-time cottage availability | Yes | Yes | Yes |
| Register & log in | Yes | Yes | Yes |
| Submit a cottage booking | No (redirect to login) | Yes | Yes |
| View own booking history & status | No | Yes | Yes |
| Cancel own eligible booking | No | Yes | Yes |
| Create / edit / archive cottages | No | No | Yes |
| Block / unblock dates (maintenance/events) | No | No | Yes |
| Approve, mark paid, check-in, check-out, cancel any booking | No | No | Yes |
| View admin dashboard & revenue summary | No | No | Yes |

### Authorization Design
- Add a `role` column on `users` backed by a PHP `App\Enums\UserRole` enum (`Admin`, `User`), defaulting to `User`.
- Protect `/admin/*` routes with `auth` and a custom `EnsureUserIsAdmin` middleware (`admin` alias).
- Enforce resource-level rules with Laravel Policies (`CottagePolicy`, `BookingPolicy`) so users can only view or cancel their own bookings.

---

## 3. Database Schema & Models

### 3.1 `users` (extend default migration)
| Column | Type | Notes |
| :--- | :--- | :--- |
| `id` | `bigint` PK | Auto-increment |
| `name` | `string` | Full name |
| `email` | `string` unique | Login identifier |
| `phone` | `string` nullable | Contact number for resort coordination |
| `role` | `string` | `'user'` (default) or `'admin'` |
| `password` | `string` | Hashed |
| `timestamps` | `timestamp` | `created_at`, `updated_at` |

### 3.2 `cottages`
| Column | Type | Notes |
| :--- | :--- | :--- |
| `id` | `bigint` PK | Auto-increment |
| `name` | `string` | e.g., `"Coral Cove Cottage"` |
| `slug` | `string` unique | URL-friendly identifier |
| `category` | `string` | e.g., `beachfront`, `family`, `cabana`, `pavilion` |
| `description` | `text` | Detailed cottage overview |
| `capacity` | `unsignedInteger` | Max guests allowed |
| `day_rate` | `decimal(10,2)` | Day-use rate (e.g., 8:00 AM – 5:00 PM) |
| `overnight_rate` | `decimal(10,2)` | Per-night rate |
| `amenities` | `json` nullable | e.g., `["Ocean View", "Private Shower", "Grill Area", "Wi-Fi"]` |
| `image_path` | `string` nullable | Primary cover photo |
| `status` | `string` | `available`, `maintenance`, `inactive` |
| `timestamps` | `timestamp` | `created_at`, `updated_at` |

### 3.3 `cottage_images` (Optional Multi-Photo Gallery)
| Column | Type | Notes |
| :--- | :--- | :--- |
| `id` | `bigint` PK | Auto-increment |
| `cottage_id` | `foreignId` | Cascade on delete |
| `image_path` | `string` | Stored path on `public` disk |
| `sort_order` | `unsignedSmallInteger` | Display order |
| `timestamps` | `timestamp` | |

### 3.4 `bookings`
| Column | Type | Notes |
| :--- | :--- | :--- |
| `id` | `bigint` PK | Auto-increment |
| `booking_code` | `string` unique | Human-readable code (e.g., `DSR-2026-0001`) |
| `user_id` | `foreignId` | Guest user |
| `cottage_id` | `foreignId` | Reserved cottage |
| `booking_type` | `string` | `day_use` or `overnight` |
| `check_in_date` | `date` | Arrival / day-use date |
| `check_out_date` | `date` | Departure date (equals `check_in_date` for day-use, or `+1`+ days for overnight) |
| `guests_count` | `unsignedInteger` | Must be `<= cottage.capacity` |
| `total_amount` | `decimal(10,2)` | Server-calculated total |
| `payment_status` | `string` | `unpaid`, `partial`, `paid`, `refunded` |
| `payment_reference` | `string` nullable | Receipt / GCash / bank reference |
| `status` | `string` | `pending`, `confirmed`, `checked_in`, `completed`, `cancelled` |
| `special_requests` | `text` nullable | Guest notes |
| `cancelled_at` | `timestamp` nullable | Set when cancelled |
| `cancellation_reason` | `string` nullable | Optional note from user or admin |
| `timestamps` | `timestamp` | |

### 3.5 `blocked_dates`
| Column | Type | Notes |
| :--- | :--- | :--- |
| `id` | `bigint` PK | Auto-increment |
| `cottage_id` | `foreignId` nullable | `null` applies resort-wide; otherwise specific cottage |
| `blocked_date` | `date` | Unavailable date |
| `reason` | `string` nullable | Maintenance, private event, weather closure |
| `timestamps` | `timestamp` | |

### Model Relationships
- `User` `hasMany` `Booking`
- `Cottage` `hasMany` `Booking`, `hasMany` `CottageImage`, `hasMany` `BlockedDate`
- `Booking` `belongsTo` `User`, `belongsTo` `Cottage`

---

## 4. Core Booking & Availability Rules

1. **No Double Bookings (Concurrency Safe)**
   - Wrap booking creation in `DB::transaction()` and lock the target `Cottage` row (`Cottage::whereKey($id)->lockForUpdate()->firstOrFail()`).
   - Reject if any non-cancelled booking (`status != 'cancelled'`) overlaps the requested range:
     - **Overnight:** `existing.check_in_date < requested.check_out_date AND existing.check_out_date > requested.check_in_date`
     - **Day-Use:** Same-day conflict with any `day_use` booking on `check_in_date` or any `overnight` booking covering `check_in_date`.
   - Reject if any `blocked_dates` record exists for that cottage (or resort-wide `cottage_id IS NULL`) within the requested dates.
2. **Server-Side Pricing**
   - Compute `total_amount` strictly on the server inside a dedicated `BookingPricingService`:
     - `day_use`: `cottage->day_rate`
     - `overnight`: `nights * cottage->overnight_rate`
3. **Capacity & Status Checks**
   - Cottage `status` must be `available`.
   - `guests_count` must be between `1` and `cottage->capacity`.
   - `check_in_date` must be today or a future date.
4. **Status Lifecycle**
   - `pending` → `confirmed` → `checked_in` → `completed`
   - `pending` or `confirmed` → `cancelled` (Users can cancel before check-in date; Admins can cancel or update any status).

---

## 5. Application Routes & Pages

### 5.1 Public Routes
- `GET /` — Resort landing page (hero, quick availability search bar, featured cottages, amenities, booking steps, testimonials, CTA).
- `GET /cottages` — Browse all active cottages with filters (date range, guest count, category, booking type).
- `GET /cottages/{cottage:slug}` — Cottage detail page with gallery, amenities, rates, and live availability check.

### 5.2 Authentication Routes
- `GET /login`, `POST /login`
- `GET /register`, `POST /register`
- `POST /logout`
- Post-login redirect: `admin` → `/admin/dashboard`, `user` → `/dashboard` (or intended booking URL).

### 5.3 User (Guest) Routes (`auth`)
- `GET /dashboard` — Upcoming & past bookings overview, quick link to book a cottage.
- `GET /bookings/create` — Booking summary & confirmation form (supports prefilled cottage + dates from catalog).
- `POST /bookings` — Validate, lock cottage, compute price, create `pending` booking.
- `GET /bookings/{booking}` — Booking receipt, payment instructions/reference upload, status tracker.
- `PATCH /bookings/{booking}/cancel` — Cancel own eligible booking.

### 5.4 Admin Routes (`auth`, `admin`)
- `GET /admin/dashboard` — Today's check-ins/check-outs, pending bookings queue, cottage occupancy rate, monthly revenue.
- `GET /admin/cottages` — List cottages with status toggles.
- `GET /admin/cottages/create`, `POST /admin/cottages` — Add new cottage.
- `GET /admin/cottages/{cottage}/edit`, `PUT /admin/cottages/{cottage}`, `DELETE /admin/cottages/{cottage}` — Update or archive cottage.
- `GET /admin/bookings` — Filterable booking management table (by status, date, cottage, search code).
- `PATCH /admin/bookings/{booking}/status` — Confirm, check-in, check-out, or cancel booking.
- `PATCH /admin/bookings/{booking}/payment` — Update payment status (`unpaid`, `partial`, `paid`, `refunded`) and reference.
- `GET /admin/blocked-dates`, `POST /admin/blocked-dates`, `DELETE /admin/blocked-dates/{blockedDate}` — Manage maintenance/closure dates.

---

## 6. UI & Tailwind CSS Design System

- **Theme Palette:**
  - Ocean Primary: `sky-600` / `teal-600`
  - Deep Coastal Text & Dark Surfaces: `slate-900` / `slate-950`
  - Warm Sand Accents: `amber-100` / `amber-500`
  - Neutral Backgrounds: `slate-50` / `white`
- **Shared Blade Components (`resources/views/components/`):**
  - `layouts/app.blade.php` (Public & User shell)
  - `layouts/admin.blade.php` (Admin sidebar + topbar shell)
  - `cottage-card.blade.php` (Image, category badge, capacity, day/overnight rates, CTA)
  - `status-badge.blade.php` (Color-coded pill for booking & payment statuses)
  - `alert-banner.blade.php` (Session flash notifications)

---

## 7. Phased Implementation Roadmap

### Phase 1: Authentication & Role Foundation
- Add `role` and `phone` columns to `users` migration + `App\Enums\UserRole`.
- Implement login/register/logout controllers & Tailwind Blade views.
- Create `EnsureUserIsAdmin` middleware and seed an initial Admin account (`AdminSeeder`).

### Phase 2: Cottages Inventory & Public Catalog
- Create `cottages`, `cottage_images`, and `blocked_dates` migrations, models, and factories.
- Seed sample cottages (Beachfront Nipa, Family Villa, Sunset Cabana, Bamboo Pavilion).
- Build Admin Cottage CRUD (with image upload to `storage/app/public/cottages`).
- Build `/cottages` filterable catalog and `/cottages/{slug}` detail view.

### Phase 3: Availability Engine & User Booking Flow
- Create `bookings` migration, `BookingStatus` & `PaymentStatus` enums, and `Booking` model.
- Implement `AvailabilityService` and `BookingService` (with `lockForUpdate()` transaction protection).
- Build User booking creation flow, `/dashboard`, booking receipt page, and cancellation action.

### Phase 4: Admin Operations Dashboard
- Build `/admin/dashboard` with KPI cards and today's arrival/departure list.
- Build `/admin/bookings` management console (status transitions + payment updates).
- Build `/admin/blocked-dates` manager.

### Phase 5: Automated Testing & Final Polish
- Feature tests:
  - Guest registration/login & role redirect (`user` vs `admin`).
  - Non-admin users blocked (`403`) from `/admin/*` routes.
  - User cannot view or cancel another user's booking (`403`).
  - Double-booking and blocked-date rejection tests.
  - Server-side price calculation and status workflow tests.
- Run `php artisan test` and `npm run build` before deployment.
