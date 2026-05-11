# Library Book Borrowing System

## Group Members
- [Placeholder Name 1]
- [Placeholder Name 2]
- [Placeholder Name 3]

## Project Description
A completely functional Library Book Borrowing System built with Laravel 11. This project is built according to academic requirements to handle book tracking, borrower tracking, and automated overdue computing utilizing Carbon. 

## Features Included
- Session-based Authentication (Login/Logout using Auth facade)
- Full CRUD operations for Books and Borrowers
- Transaction handling for Borrowing and Returning books
- Real-time overdue detection via `Carbon::today()`
- Interactive Dashboard with statistics
- Complete Eloquent relationships and mapped foreign keys
- Validation rules and Bootstrap 5 styled feedback messages

## Installation Guide (Local Development)

Follow these steps to configure and run the project locally.

### 1. Database Setup
Make sure you have a local MySQL server running (e.g., using XAMPP or Laragon).
Create the required database in your MySQL server:
```sql
CREATE DATABASE library_system;
```

### 2. Environment Configuration
Copy the environment example file to create your own configuration:
```bash
cp .env.example .env
```
Open your `.env` file and ensure the database credentials are correct:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_system
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Install Dependencies
Run the Composer install command to pull down Laravel components:
```bash
composer install
```

### 4. Application Key
Generate your application key:
```bash
php artisan key:generate
```

### 5. Run Migrations
Run the migrations to create the database schema along with foreign keys. 
*Note: All migrations use proper nullable return dates, enum transaction statuses, and strictly constrained restricted deletes.*
```bash
php artisan migrate
```

### 6. Run Seeders
Run the database seeder to generate the default system administrator account.
```bash
php artisan db:seed
```

### 7. Run the Local Server
Launch the PHP development server:
```bash
php artisan serve
```
You can now access the application at `http://localhost:8000`.

## Default Admin Credentials
- **Username / Email**: admin or admin@library.com
- **Password**: password
