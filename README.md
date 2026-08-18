# FastPOS — Simple Point of Sale System

A lightweight Point of Sale (POS) web application built with **Laravel** and **Bootstrap**. Each registered account manages its own isolated set of products and sales — no shared data between users.

## Features

- **User Authentication** — Register, login, logout (Laravel's built-in `Auth` facade, no extra packages)
- **Item Management** — Add, edit, delete products (name, price, stock)
- **Take Order (POS)** — Fast-food style kiosk screen: tap items to add to cart, adjust quantity, checkout
- **Sales History** — View past orders and printable-style receipts
- **Per-account data isolation** — Every product and sale is scoped to the logged-in user; accessing another user's record returns a 403

## Tech Stack

- **Backend:** Laravel (PHP)
- **Frontend:** Blade templates + Bootstrap 5 (via CDN, no build step required)
- **Database:** MySQL

## Requirements

- PHP >= 8.1
- Composer
- MySQL
- (Optional) Node.js/npm — only needed if you plan to customize the Vite/frontend build; not required to run the app as-is

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/YOUR_USERNAME/pos-system.git
   cd pos-system
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Set up your environment file**
   ```bash
   copy .env.example .env
   ```
   Then open `.env` and set your database credentials:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate the application key**
   ```bash
   php artisan key:generate
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Serve the application**
   ```bash
   php artisan serve
   ```
   Visit `http://localhost:8000` (or your configured local domain, e.g. `http://my-app.test` if using Laragon).

## Usage

1. **Register** a new account, or **log in** if you already have one.
2. Go to **Manage Items** to add products (name, price, stock quantity).
3. Go to **Take Order** to start selling — tap an item to add it to the cart, adjust quantity with +/-, then **Complete Order**.
4. Go to **Sales** to view order history and receipts.

## Project Structure

```
app/Http/Controllers/
  AuthController.php      → login, register, logout, dashboard
  ProductController.php   → CRUD for products (menu items)
  POSController.php       → order-taking screen + checkout logic
  SaleController.php      → sales history + receipt view

app/Models/
  User.php
  Product.php
  Sale.php
  SaleItem.php

database/migrations/
  create_products_table.php
  create_sales_table.php
  create_sale_items_table.php

resources/views/
  auth/            → login, register
  products/        → manage items (index, create, edit)
  pos/             → take order (kiosk-style)
  sales/           → sales history + receipt
  layouts/app.blade.php → shared navbar/layout
  dashboard.blade.php
```

## Data Ownership / Security Notes

- All product and sale queries are filtered by `user_id` — one account can never see another account's inventory or sales.
- Every edit/delete/view action verifies `record->user_id === auth()->id()` before proceeding; unauthorized access returns a `403`.
- Checkout runs inside a database transaction with row locking (`lockForUpdate`) to prevent overselling stock under concurrent requests.

## License

This project is for educational/demonstration purposes.
