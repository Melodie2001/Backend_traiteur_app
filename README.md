# Traiteur App Backend (Symfony)

A Symfony backend for a catering service platform, built without API Platform.

## Requirements
- PHP 8.2+
- Composer
- MySQL 8+

## Setup Instructions

1. **Database Configuration**
   Update your `.env` or `.env.local` to point to your database:
   ```env
   DATABASE_URL="mysql://root:@127.0.0.1:3306/traiteur_app?serverVersion=8.0.32&charset=utf8mb4"
   ```

2. **Generate JWT Keys**
   To handle authentication, generate the LexikJWT keys:
   ```bash
   php bin/console lexik:jwt:generate-keypair
   ```

3. **Database Migration**
   Ensure your local MySQL server is running, then create the database and run migrations:
   ```bash
   php bin/console doctrine:database:create
   php bin/console make:migration
   php bin/console doctrine:migrations:migrate
   ```

4. **Run the server**
   ```bash
   symfony server:start -d
   ```

## Roles
- `ROLE_ADMIN`: Manages users and moderates reviews.
- `ROLE_TRAITEUR`: Manages menus and responds to quote requests.
- `ROLE_CLIENT`: Leaves reviews and sends quote requests.
- `ROLE_USER`: Base role for all authenticated users.

## API Structure
- `/api/login_check` : JWT Login endpoint (POST)
- `/api/auth` : Registration and profile endpoints
- `/api/public` : Public traiteur and menu endpoints
- `/api/admin` : Admin management
- `/api/client` : Client specific endpoints
- `/api/traiteur` : Traiteur specific management
