# 🍳 Recipe Web App

A personal recipe management web application built with **Laravel 12**, **Laravel Passport**, and **Bootstrap**. Browse, create, and organize your recipes with detailed ingredients and step-by-step cooking instructions.

## Features

- **Authentication** — Secure login via Passport (single-user, no self-registration)
- **Recipe Listing** — Homepage with a card grid of all saved recipes
- **Recipe Creation** — Add recipes with title, description, ingredients (with quantities & units), and ordered cooking steps
- **Recipe Detail** — View full recipe info including an ingredients table and numbered steps
- **Ingredient Master Data** — Manage a master list of ingredients categorized as protein, vegetable, or seasoning
- **Unit Master Data** — Manage measurement units (grams, cups, tablespoons, etc.) with duplicate prevention

## Tech Stack

| Layer          | Technology                          |
|----------------|-------------------------------------|
| Backend        | Laravel 12 (PHP 8.2+)              |
| Authentication | Laravel Passport                    |
| Frontend       | Blade Templates + Bootstrap 5       |
| Database       | MySQL 8.0 (Dockerized)             |
| Testing        | PHPUnit                            |

## Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Node.js & npm
- Docker & Docker Compose

### Installation

```bash
# Clone the repository
git clone <repository-url>
cd recipe-web

# Install PHP dependencies
composer install

# Install frontend dependencies and build assets
npm install
npm run build

# Copy environment file and generate app key
cp .env.example .env
php artisan key:generate
```

### Database Setup

```bash
# Start the MySQL Docker container
docker compose up -d

# Update .env with these database credentials:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=recipe_db
# DB_USERNAME=recipe_user
# DB_PASSWORD=password

# Run migrations
php artisan migrate

# Install Passport encryption keys
php artisan passport:install

# Seed the default admin user
php artisan db:seed
```

### Running the App

```bash
# Start the development server
php artisan serve
```

Visit `http://127.0.0.1:8000` and log in with:
- **Email:** admin@email.com
- **Password:** password

### Running Tests

```bash
# Create the test database first (one-time setup)
docker exec recipe_mysql mysql -u root -ppassword \
  -e "CREATE DATABASE IF NOT EXISTS recipe_db_test; GRANT ALL PRIVILEGES ON recipe_db_test.* TO 'recipe_user'@'%'; FLUSH PRIVILEGES;"

# Run the test suite
./vendor/bin/phpunit
```

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── RecipeController.php
│   │   ├── IngredientMasterController.php
│   │   └── UnitMasterController.php
│   └── Requests/
│       ├── StoreRecipeRequest.php
│       ├── StoreIngredientMasterRequest.php
│       └── StoreUnitMasterRequest.php
├── Models/
│   ├── Recipe.php
│   ├── RecipeIngredient.php
│   ├── RecipeStep.php
│   ├── IngredientMaster.php
│   ├── UnitMaster.php
│   └── User.php
resources/views/
├── layouts/app.blade.php
├── recipes/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── show.blade.php
└── master/
    ├── ingredients/index.blade.php
    └── units/index.blade.php
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
