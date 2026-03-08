# Project Initialization Steps

This document outlines the steps to initialize the Laravel 12 project using the existing root directory and setting up the Dockerized database, adhering to the requirements and design specifications.

## 1. Project Initialization in Existing Root
Since the root folder `/home/jhonsalya/Documents/Projects/recipe-web` already exists, we will create the Laravel project structure directly within it without nesting it inside a new folder.

```bash
# Navigate to project root
cd /home/jhonsalya/Documents/Projects/recipe-web

# Install Laravel 12 directly into a temporary folder, then move it to the current root directory
composer create-project laravel/laravel tmp-laravel "12.*" --prefer-dist
mv tmp-laravel/* .
mv tmp-laravel/.* . 2>/dev/null || true
rm -rf tmp-laravel

# Install Bootstrapping / Frontend assets
composer require laravel/ui
php artisan ui bootstrap
npm install
npm run build
```

## 2. Docker Services Setup
To host the database locally without local system installations, we will use Docker. Create a `docker-compose.yml` file in the root directory.

**`docker-compose.yml`**:
```yaml
services:
  mysql:
    image: mysql:8.0
    container_name: recipe_mysql
    restart: unless-stopped
    ports:
      - "3306:3306"
    environment:
      MYSQL_DATABASE: recipe_db
      MYSQL_ROOT_PASSWORD: password
      MYSQL_USER: recipe_user
      MYSQL_PASSWORD: password
    volumes:
      - mysql_data:/var/lib/mysql

volumes:
  mysql_data:
```

Launch the services:
```bash
docker compose up -d
```

## 3. Environment Configuration
Update the `.env` file to match the Docker database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=recipe_db
DB_USERNAME=recipe_user
DB_PASSWORD=password
```

## 4. Install & Configure Passport
To meet the requirement for Passport authentication:
```bash
# Install Laravel Passport package
composer require laravel/passport

# Run migrations (ensure Docker DB is running first)
php artisan migrate

# Install Passport encryption keys and clients
php artisan passport:install
```

After installation, update the `User` model to use the `HasApiTokens` trait from Passport, and adjust the `auth.php` configuration to utilize Passport for specific guards if required for the architecture.

## 5. First User Creation
Since self-registration is disabled, you will need to create the single personal user via Tinker or a Database Seeder:
```bash
php artisan tinker

# Inside tinker:
User::create(['name' => 'Reviewer', 'email' => 'admin@email.com', 'password' => bcrypt('password')]);
```
