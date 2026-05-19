# CMS REST API Backend

REST API backend built using Laravel for CMS dashboard applications.
This project demonstrates authentication, RESTful API architecture, CRUD operations, relational database handling, validation, pagination, and API integration.

---

# Tech Stack

## Backend

* PHP
* Laravel 13
* Laravel Sanctum
* MySQL

## Testing & Tools

* Postman
* PHPUnit
* Git
* VS Code

---

# Features

## Authentication

* Register
* Login
* Logout
* Get authenticated user
* Sanctum token authentication

## Category Management

* Create category
* Update category
* Delete category
* Search category
* Pagination

## Post Management

* Create post
* Update post
* Delete post
* Search post
* Pagination
* Relational data

## Additional Features

* RESTful API architecture
* API validation
* Protected routes
* Error handling
* Relational database structure
* JSON API response
* API testing with Postman

---

# Database Relationships

* User has many Posts
* Category has many Posts
* Post belongs to User
* Post belongs to Category

---

## Database Diagram

![alt text](<postman/Screenshot 2026-05-19 125912.png>)

---

# API Endpoints

## Authentication

| Method | Endpoint      |
| ------ | ------------- |
| POST   | /api/register |
| POST   | /api/login    |
| POST   | /api/logout   |
| GET    | /api/me       |

---

## Categories

| Method | Endpoint             |
| ------ | -------------------- |
| GET    | /api/categories      |
| POST   | /api/categories      |
| GET    | /api/categories/{id} |
| PUT    | /api/categories/{id} |
| DELETE | /api/categories/{id} |

---

## Posts

| Method | Endpoint        |
| ------ | --------------- |
| GET    | /api/posts      |
| POST   | /api/posts      |
| GET    | /api/posts/{id} |
| PUT    | /api/posts/{id} |
| DELETE | /api/posts/{id} |

---

# Installation

## Clone Repository

```bash
git clone https://github.com/hadisubhana/cms-api-backend.git
```

---

## Go To Project Folder

```bash
cd cms-api-backend
```

---

## Install Dependencies

```bash
composer install
```

---

## Copy Environment File

```bash
cp .env.example .env
```

---

## Generate Application Key

```bash
php artisan key:generate
```

---

## Configure Database

Update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cms_api
DB_USERNAME=root
DB_PASSWORD=
```

---

## Run Migration

```bash
php artisan migrate
```

---

## Run Seeder

```bash
php artisan db:seed --class=UserSeeder
```

---

## Run Development Server

```bash
php artisan serve
```

---

# Default Login

```txt
Email: admin@gmail.com
Password: password
```

---

# API Testing

All API endpoints were tested using Postman.

Tested features:

* Authentication
* CRUD Categories
* CRUD Posts
* Protected routes
* Validation errors
* Unauthorized access

---

# Sample API Response

## Login Response

```json
{
  "message": "Login success",
  "token": "1|xxxxxxxxxxxx",
  "user": {
    "id": 1,
    "name": "Admin",
    "email": "admin@gmail.com"
  }
}
```

---

# Project Structure

```txt
app/
 ├── Http/
 │    ├── Controllers/
 │    └── Requests/
 │
database/
 ├── migrations/
 ├── seeders/
 │
routes/
 └── api.php
```

---

# Postman Collection

Postman collection and environment files are available inside:

```txt
postman/
 │    ├── Simple CMS.postman_collection.json
 │    └── Simple CMS.postman_environment.json
```

---

# Error Handling

Handled cases:

* Unauthorized access
* Validation errors
* API authentication errors
* Internal server errors

---

# Project Goals

This project was created to improve and demonstrate:

* Laravel REST API development
* Authentication using Sanctum
* CRUD application development
* Relational database handling
* API testing
* Backend architecture implementation

---

# Author

Hadi Subhana Malik

GitHub:
https://github.com/hadisubhana
