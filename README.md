# 🖥️ TechShop

Full-stack e-commerce platform built with Laravel, MySQL, and Bootstrap. Features a complete shopping cart system with database persistence.

## ✨ Features

- 🛒 **Shopping Cart** with database persistence (MySQL)
- 🔐 **User Authentication** (Login, Register, Logout)
- 📦 **Product Management** (Categories, Images, Prices)
- 🛍️ **Order System** (Checkout, Order history)
- 🔍 **Product Search & Filter**
- 👤 **User Dashboard** (Profile, Orders)
- 🛡️ **Admin Panel** (Product CRUD, Order management)

## 🛠 Tech Stack

- **Laravel** (PHP Framework)
- **MySQL** (Database)
- **Blade** (Templating Engine)
- **Bootstrap** (CSS Framework)
- **JavaScript** (AJAX, jQuery)

## 🗄️ Database Schema

- `users` — User accounts & authentication
- `products` — Product details, images, prices
- `categories` — Product categories
- `carts` — Shopping cart items (user-specific)
- `orders` — Order records
- `order_items` — Order line items

## 🚀 What I Learned

- Laravel MVC architecture
- Database relationships (One-to-Many, Many-to-Many)
- Eloquent ORM queries
- Session & database-based cart management
- Authentication & authorization
- CRUD operations with file uploads

## 📦 Installation

```bash
git clone https://github.com/Narmin-Mahmudova/techshop.git
cd techshop

# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
# Create MySQL database and update .env file
php artisan migrate
php artisan db:seed

# Run server
php artisan serve
