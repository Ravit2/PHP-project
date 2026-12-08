# ShopEase – Online Store E-Commerce System

**PHP Final Exam Capstone Project — Topic A: Online Store (E-Commerce)**  
Built with Laravel 12, PHP 8.2+, MySQL, Bootstrap 5, and JavaScript Fetch API (AJAX).

## Included in This Version (Phase 1 + Storefront Design & Images)

- Complete Laravel 12 project structure configured for MySQL & Bootstrap 5
- Modern white + indigo/purple storefront design (`public/css/shopease.css`, `resources/views/layouts/app.blade.php`, `resources/views/welcome.blade.php`)
- 19 custom high-resolution studio PNG images (`public/images/banners/`, `public/images/categories/`, `public/images/products/`)
- Responsive navbar, hero banner, trust highlights, popular categories, featured products, promo banner, new arrivals, and footer

## Setup Instructions

1. Extract `shopease-phase1-v2.zip` and open the `shopease` folder in VS Code.
2. Install Composer dependencies:
   ```bash
   composer install
   ```
3. Configure `.env` and generate the app key:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
4. Create the MySQL database:
   ```sql
   CREATE DATABASE shopease CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
5. Link storage, run migrations, initialize Git, and start the server:
   ```bash
   php artisan storage:link
   php artisan migrate
   git init
   git branch -M main
   git add .
   git commit -m "chore: initial Laravel 12 setup with ShopEase storefront design and images"
   php artisan test
   php artisan serve
   ```
