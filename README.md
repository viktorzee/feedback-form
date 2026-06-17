# Customer Feedback Tracker

## Requirements

- PHP 8.2+
- Composer
- MySQL 5.7+ (or MariaDB 10.3+)

## Installation

**1. Clone the repository**

```bash
git clone <repo-url>
cd customer-feedback
```

**2. Install PHP dependencies**

```bash
composer install
```


**5. Create and configure the database**

Open `.env` and set your MySQL credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=customer_feedback
DB_USERNAME=root
DB_PASSWORD=
```

Create the database if it does not exist:

```sql
CREATE DATABASE customer_feedback;
```

**6. Run migrations**

```bash
php artisan migrate
```

## Running the App

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`.

## Routes

| Method | URL | Description |
|--------|-----|-------------|
| GET | `/feedback` | Feedback submission form |
| POST | `/feedback` | Submit feedback (JSON) |
| GET | `/dashboard` | View all submissions |
| PATCH | `/feedback/{id}/reviewed` | Mark a submission as Reviewed (JSON) |
