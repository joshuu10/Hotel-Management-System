# Hotel Management System (HMS)

Enterprise-grade Hotel Management System with Laravel backend and React (MUI) frontend. Multi-property ready with RBAC, reservations, housekeeping, maintenance, POS, folios, and reports.

## Prerequisites

- **Backend:** PHP 8.2+, Composer, MySQL 8+, Node.js (for asset build if needed)
- **Frontend:** Node.js 18+, npm or yarn
- **Database:** Create a MySQL database (e.g. `hotel_management`)

## Quick Start

### 1. Backend (Laravel)

```bash
cd backend
cp .env.example .env
# Edit .env: set DB_DATABASE, DB_USERNAME, DB_PASSWORD
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Backend runs at **http://localhost:8000**

### 2. Frontend (React + Vite)

```bash
cd frontend
cp .env.example .env
# Optional: set VITE_API_BASE_URL=http://localhost:8000/api/v1 if backend is on different host
npm install
npm run dev
```

Frontend runs at **http://localhost:5173**

### 3. Login

Open http://localhost:5173 and sign in with one of the demo accounts below.

---

## Demo Credentials

| Role | Email | Password |
|------|--------|----------|
| Super Admin | superadmin@hotel.com | password |
| Hotel Admin | admin@hotel.com | password |
| Front Desk | frontdesk@hotel.com | password |
| Reservations Agent | reservations@hotel.com | password |
| Housekeeping Supervisor | hk.supervisor@hotel.com | password |
| Housekeeping Staff | hk.staff@hotel.com | password |
| Maintenance Manager | maintenance.manager@hotel.com | password |
| Maintenance Staff | maintenance.staff@hotel.com | password |
| Accountant | accountant@hotel.com | password |
| Manager | manager@hotel.com | password |

---

## Project Structure

```
/backend          Laravel 10+ API
  /app
    /Http/Controllers/Api
    /Models
    /Services
    /Policies
  /database/migrations
  /database/seeders
  /routes/api.php

/frontend         React 18 + Vite + MUI
  /src
    /api
    /context
    /layouts
    /pages
    /theme
```

---

## API Overview

Base URL: `http://localhost:8000/api/v1`

### Authentication
- `POST /auth/login` — Login (email, password)
- `GET /auth/me` — Current user (Bearer token)
- `POST /auth/logout` — Logout

### Reservations
- `GET /reservations` — List (filters: status, check_in_date, check_out_date)
- `POST /reservations` — Create
- `GET /reservations/{id}` — Show
- `PUT /reservations/{id}` — Update
- `POST /reservations/{id}/check-in` — Check in
- `POST /reservations/{id}/check-out` — Check out
- `POST /reservations/{id}/cancel` — Cancel

### Rooms & Availability
- `GET /rooms` — List rooms (filters: status, housekeeping_status)
- `GET /rooms/availability?check_in_date=&check_out_date=&room_type_id=` — Check availability
- `GET /room-types` — List room types
- `GET /rate-plans` — List rate plans
- `GET /tax-fees` — List taxes/fees

### Guests
- `GET /guests` — List (query: search)
- `POST /guests` — Create
- `GET /guests/{id}` — Show
- `PUT /guests/{id}` — Update
- `GET /guests/search/{query}` — Search

### Housekeeping
- `GET /housekeeping/board` — Room board
- `GET /housekeeping/tasks` — Tasks list
- `POST /housekeeping/tasks` — Create task
- `PUT /housekeeping/tasks/{id}` — Update task

### Maintenance
- `GET /maintenance-tickets` — List
- `POST /maintenance-tickets` — Create
- `GET /maintenance-tickets/{id}` — Show
- `PUT /maintenance-tickets/{id}` — Update
- `POST /maintenance-tickets/{id}/assign` — Assign
- `POST /maintenance-tickets/{id}/complete` — Complete

### Folio & Payments
- `GET /folios/{reservation_id}` — Get folio
- `POST /folios/{reservation_id}/items` — Add folio item
- `DELETE /folios/items/{item_id}` — Remove item
- `POST /payments` — Record payment (folio_id, type, method, amount)
- `POST /refunds` — Request refund (payment_id, reservation_id, amount, reason)

### Reports
- `GET /dashboard` — Dashboard metrics
- `GET /reports/occupancy?from=&to=` — Occupancy report
- `GET /reports/revenue?from=&to=` — Revenue report
- `GET /reports/payments?from=&to=` — Payment method summary
- `GET /reports/no-shows?from=&to=` — No-shows
- `GET /reports/guest-ledger?guest_id=` — Guest ledger
- `GET /reports/export/{type}?from=&to=` — Export (type: occupancy, revenue)

### Admin
- `GET|POST|PUT|DELETE /properties` — Properties (Super Admin)
- `GET|POST|PUT|DELETE /users` — Users
- `POST /users/{id}/roles` — Assign roles
- `POST /branding/logo` — Upload logo (multipart)
- `GET /branding/logo` — Get logo URL

---

## Permissions (RBAC)

- **reservation.** create, view, update, cancel, override_rate  
- **checkin.perform**, **checkout.perform**  
- **folio.** view, adjust  
- **payment.record**, **refund.process**, **refund.approve**  
- **housekeeping.** view, assign, update  
- **maintenance.** create, view, assign, update  
- **reports.view**, **exports.download**  
- **users.manage**, **roles.manage**, **property.manage**, **settings.manage**

---

## One-Command Setup (optional)

### Backend
```bash
cd backend
composer install && cp .env.example .env && php artisan key:generate
# Set DB_* in .env then:
php artisan migrate --seed && php artisan storage:link && php artisan serve
```

### Frontend
```bash
cd frontend
npm install && cp .env.example .env && npm run dev
```

---

## Tests

### Backend (PHPUnit)
```bash
cd backend
php artisan test
```

### Frontend (Vitest)
```bash
cd frontend
npm run test
```

---

## Environment Variables

### Backend (.env)
- `APP_NAME`, `APP_URL`, `APP_DEBUG`
- `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `SANCTUM_STATEFUL_DOMAINS` — Include frontend origin (e.g. localhost:5173)

### Frontend (.env)
- `VITE_API_BASE_URL` — Backend API base (default: http://localhost:8000/api/v1)

---

## Features

- **Multi-property:** property_id on users, rooms, reservations, etc.
- **Reservations:** create, check-in, check-out, cancel; availability and pricing engine
- **Folios:** room charges, POS, extras; payments and refunds (with approval threshold)
- **Housekeeping:** room status, task assignment, inspected
- **Maintenance:** tickets, assign, complete; room out-of-order
- **Reports:** occupancy, revenue, payments; export Excel
- **RBAC:** roles and permissions; dynamic sidebar by permission
- **Theme:** light/dark, presets (Ocean, Emerald, Sunset, Midnight), custom primary color
- **Branding:** logo upload (admin); used in app and invoices

---

## License

MIT
