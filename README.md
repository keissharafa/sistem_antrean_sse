# AntrianQ: Real-Time Queue System with SSE

Queue management for service counters. Guests take a number, staff call them, and a display board updates live without refreshing the page.

## The Problem

Queue boards often need manual refresh or frequent polling to show the latest number. This project pushes each change from the server to the display over Server-Sent Events, so the board updates as soon as staff call a number.

## How It Works

1. **Guest** enters a name at `/guest` and receives a queue number.
2. **Staff** opens `/admin` and calls the next number. A guest who does not show up can be marked late and called again later.
3. **Display** at `/papan` updates instantly and can announce the number with browser text-to-speech.
4. **Admin** reviews ticket history and daily statistics at `/admin/riwayat` and `/admin/statistik`.

## Features

- Guest ticket registration
- Call next queue number, mark late, and call late numbers later
- Real-time display board with no page refresh (SSE)
- Optional voice announcements (Web Speech API)
- Ticket history with cancel action
- Daily statistics: total, served, late, and tickets per hour

## Tech Stack

- **Backend:** Laravel, PHP
- **Database:** SQLite (local), MySQL-compatible
- **Real-time:** Server-Sent Events
- **Frontend:** Blade, JavaScript, CSS

## Running Locally

```bash
git clone <repo-url>
cd sistem_antrean_sse
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Then open:
- Guest: http://127.0.0.1:8000/guest
- Admin: http://127.0.0.1:8000/admin
- Display: http://127.0.0.1:8000/papan

> **Note:** Admin pages are not password-protected yet. Run locally only.

## Roadmap

- Admin login
- Settings page (counter name, late threshold, sound toggle)
- Deployment with production SSE configuration
