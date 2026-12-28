# Kariakoo Shoe Shop Portal

A self-hosted portal that replaces Google Sheets as the data store for the Kariakoo Shoe Shop
Telegram agent. **Laravel 12 (API)** + **React (read-only dashboard)** + **PostgreSQL**.

It implements `PORTAL-API-SPEC.md` exactly, so the n8n workflow
`Kariakoo Shoe Shop Agent - Portal Edition.json` plugs straight in.

```
portal/
├── backend/    Laravel 12 API  (PHP 8.2 + Composer)
└── frontend/   React + Vite dashboard  (Node 22 + npm)
```

---

## 1. Backend setup

### Prerequisites
- PHP 8.2+ with `pdo_pgsql` (verify: `php -m | grep pdo_pgsql`)
- Composer
- PostgreSQL running on localhost:5432

### Database
Create the database (once):
```bash
psql -U postgres -c "CREATE DATABASE kariakoo_portal;"
```

### Configure + install
```bash
cd backend
# .env is already set to pgsql — just fill the password:
#   DB_PASSWORD=YOUR_POSTGRES_PASSWORD_HERE
composer install        # if vendor/ is missing
php artisan migrate --seed
```

The seeder creates a demo shop with **API token `kariakoo-demo-token-0001`** and loads
`database/seed_data.json` (the real, consistent demo ledgers extracted from your Excel).

### Run
```bash
php artisan serve --host=127.0.0.1 --port=8000
```

### Smoke-test the API
```bash
TOKEN="kariakoo-demo-token-0001"
curl http://127.0.0.1:8000/api/state -H "Authorization: Bearer $TOKEN"
curl http://127.0.0.1:8000/api/report -H "Authorization: Bearer $TOKEN"
```

---

## 2. Frontend setup

```bash
cd frontend
npm install          # already done if you used this scaffold
npm run dev          # http://localhost:5173  (proxies /api -> :8000)
```

Open http://localhost:5173, paste the API token, and the dashboard loads. Four read-only views:
Dashboard, Inventory, Shipment Performance, Profit & Loss — the same figures the Excel formula
tabs computed, but in code (nothing to overwrite).

Production build: `npm run build` → serve `frontend/dist/` from any static host (or Laravel's
`public/`), pointing `/api` at the backend origin.

---

## 3. Wire the n8n agent to this portal

In the **Portal Edition** workflow, set the two `Portal Config` nodes:
- `PORTAL_BASE_URL` → your backend URL (e.g. `https://your-portal.example.com`)
- `PORTAL_API_TOKEN` → the shop's `api_token` (e.g. `kariakoo-demo-token-0001`)

That's it — the bot now reads/writes the portal instead of Google Sheets.

---

## 4. Multi-tenancy (one portal, many clients)

Each client is a row in `shops` with its own `api_token`. Every ledger row carries a `shop_id`.

**Owner admin screen** (the easy way): open the portal, click **Owner**, log in with `OWNER_TOKEN`
(from `.env`, demo: `owner-kariakoo-0001`). From there you can create clients, view/copy their
tokens, see per-client revenue/sales/shipments, reset a token, or delete a client (with all data).

**Client view**: the client opens the portal, clicks **Client**, enters *their* token, and sees only
their own dashboard.

Creating a client is equivalent to (admin screen does this for you):
```php
App\Models\Shop::create(['name' => 'Client Name', 'api_token' => \Illuminate\Support\Str::uuid()]);
```
Give that token to the client (for the dashboard) and paste it into their n8n `Portal Config` —
each token only ever sees its own `shop_id` data.

---

## 5. Notes for production

- **Atomic commits** — `POST /api/commit` writes all rows + closes the pending in one DB
  transaction (the fix over Sheets' partial-write risk).
- **Read-only owner UI** — the dashboard has no editable cells, so calculations can't be broken.
- **Remove the demo hint** — delete the `Demo token: …` line in `src/App.jsx` before shipping.
- **Per-client auth for owners** (login/password) is not built yet — the dashboard currently uses
  the API token. Add Laravel auth (or a per-shop owner password) before exposing to end clients.
- **CORS** — Laravel 11+ allows cross-origin API requests by default; in dev the Vite proxy avoids
  CORS entirely.
