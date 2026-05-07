# Laravel-MySQL - User Management System

A fully functioning user management system built with Laravel 11, Breeze, and Tailwind CSS. This project features a clean, modern UI for authentication and a detailed dashboard for managing user data.

## Features
- **Authentication**: Secure Login, Registration, and Password Reset.
- **Profile Management**: Users can update their name, email, and password.
- **Modern Dashboard**: Beautifully designed overview of system stats and recent users.
- **Responsive UI**: Fully mobile-friendly design using Tailwind CSS.
- **Developer Ready**: Built with Vite for ultra-fast asset compilation.

---

## 🚀 Getting Started for Beginners

If you are new to Laravel, follow these steps to get the project up and running on your local machine.

### 1. Prerequisites
Before you start, make sure you have the following installed:
- **PHP** (>= 8.2)
- **Composer** (PHP package manager)
- **Node.js & npm** (for frontend assets)
- **A Database Server** (like MySQL, MariaDB, or SQLite)

> **Tip:** For a smooth experience on Mac/Windows, you can use **MAMP**, **XAMPP**, or **Laravel Herd**.

### 2. Installation Steps

#### Step 1: Clone or Download the Project
Extract the project files into your desired directory (e.g., `Desktop/Laravel-MySQL`).

#### Step 2: Navigate to the Backend
Open your terminal and enter the project folder:
```bash
cd backend
```

#### Step 3: Install Dependencies
Install the PHP packages:
```bash
composer install
```
Install the Frontend packages:
```bash
npm install
```

#### Step 4: Environment Setup
Copy the example environment file to create your own:
```bash
cp .env.example .env
```
Open the `.env` file in your code editor and update the database settings:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=your_password
```

#### Step 5: Generate Application Key
```bash
php artisan key:generate
```

#### Step 6: Run Database Migrations
This will create the necessary tables (users, password resets, etc.) in your database:
```bash
php artisan migrate
```

#### Step 7: Build Frontend Assets
```bash
npm run build
```

### 3. Running the Project
To start the local development server, run:
```bash
php artisan serve
```
Now, open your browser and go to: `http://127.0.0.1:8000`

---

## 🛠 Tech Stack
- **Backend**: Laravel 11
- **Frontend**: Blade, Tailwind CSS 4
- **Auth**: Laravel Breeze
- **Build Tool**: Vite

## 📄 License
This project is open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT).


##- Start the server: php artisan serve
- Visit http://127.0.0.1:8000 in your browser