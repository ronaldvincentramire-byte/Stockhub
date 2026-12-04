# 📦 StockHub - Inventory Management System

**CC106 Project** | Laravel 11 | By Ronald Vincent Ramirez - BSIS 3rd Year

## Features
- Dashboard with Total Products, Categories, Students, Low Stock, Total Inventory Value, Recent Movements
- Products CRUD with SKU, Price, Quantity, Low Stock badge, Search
- Categories CRUD with Owner name, Product count, Safe Delete (cannot delete if has products)
- Stock Movements IN/OUT with auto-update of Product quantity, validation for insufficient stock, Notes
- Students CRUD with Course, Year, Search
- Auth with Login/Register, protected routes, CSRF protection

## Demo Account
- Email: admin@stockhub.com
- Password: password

## How to Run
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve --port=8001