# Laundry POS — Point of Sales for Laundry Stores

A Laravel web app for running a laundry store: cashier checkout, order tracking, customers, services, payments and printable receipts.

![Laravel](https://img.shields.io/badge/Laravel-12-red) ![PHP](https://img.shields.io/badge/PHP-8.3-blue) ![SQLite](https://img.shields.io/badge/DB-SQLite-lightgrey)

## Preview

![Dashboard](preview/dashboard.png)

![Cashier / POS](preview/pos.png)

More screenshots in the `preview/` folder: orders list, order detail, services and printable receipt.

## Features

- **Dashboard** — today's orders & revenue, orders by status, recent orders
- **POS / Cashier** — pick an existing customer or add a new one on the spot, add multiple service lines (per kg / per piece), discount, payment method (cash / transfer / e-wallet), amount paid & automatic change, order code `LND-YYYYMMDD-####`
- **Orders** — list with search & status filter, detail view, status flow `Received → Washing → Drying → Ready → Completed` (plus Cancelled), add follow-up payments for partially paid orders
- **Receipt** — printable receipt page for each order
- **Customers** — customer list & quick add
- **Services** — service catalogue (price per kg / pcs), add & activate/deactivate services

## Demo data (seeded)

Services: Cuci Kering Rp 7.000/kg, Cuci Setrika Rp 10.000/kg, Setrika Saja Rp 5.000/kg, Cuci Bed Cover Rp 25.000/pcs, Cuci Selimut Rp 20.000/pcs, Cuci Sepatu Rp 30.000/pcs, Express 1 Hari Rp 15.000/kg.
Customers: Budi Santoso, Siti Aminah, Andi Wijaya.

## Run locally

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # SQLite is the default in .env.example
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000

## Stack

Laravel 12, PHP 8.3, Blade, SQLite (works with MySQL too — just change `.env`).
