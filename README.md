# Wine Cornner

An e-commerce web application for purchasing wine, built with PHP and MySQL.

## Features

- **Product Catalog:** Browse a selection of wines with sorting and filtering.
- **Product Details:** View specific details, images, and ratings for each wine.
- **Shopping Cart:** Add items to your cart, adjust quantities, and manage your selections.
- **Checkout:** Complete orders seamlessly.
- **User Authentication:** Register, log in, and manage your profile.
- **Admin Dashboard:** Manage products, categories, orders, and users.

## Prerequisites

- PHP 7.4 or higher
- MySQL / MariaDB (e.g., via XAMPP, WAMP, or MAMP)

## Installation

1. **Clone or Download:**
   Place the project folder into your local development web server's document root (e.g., `C:\xampp\htdocs\Wine_Cornner` if using XAMPP).

2. **Database Setup:**
   - Start your MySQL server.
   - Create a new database named `Wine_Cornner`.
   - Import the provided SQL dump file `Wine_Cornner.sql` into the newly created database using phpMyAdmin or the command line.

3. **Configuration:**
   Update the database configuration in `config.php` if your local MySQL setup differs from the default:
   ```php
   const DB_HOST = '127.0.0.1:4306'; // Update port if necessary, default is usually 3306
   const DB_PORT = 3306;
   const DB_NAME = 'Wine_Cornner';
   const DB_USER = 'root';
   const DB_PASS = ''; // Add your MySQL password if you have one
   ```

4. **Access the Application:**
   Open your web browser and navigate to the project directory, for example: `http://localhost/Wine_Cornner`.

## Project Structure

- `admin/` - Admin panel views and logic.
- `assets/` - CSS, JavaScript, and other static assets.
- `auth/` - Authentication logic (login, register, logout).
- `images/` - Product and site images.
- `includes/` - Core PHP classes and helpers (Database, Auth, etc.).
- `partials/` - Reusable view components (header, footer, navbar).
- `views/` - Main page templates.

## Security Features

- Password hashing.
- Protection against SQL injection using PDO prepared statements.
- Cross-Site Request Forgery (CSRF) protection on forms.
