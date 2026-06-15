# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

TechShop - E-commerce MVC Application for COS340 course (HUTECH). A PHP 8.2 application implementing product management, shopping cart, orders, and RESTful API with JWT authentication.

## Development Environment

### Docker Setup (Primary)

Start the application:
```bash
docker-compose up -d
```

Access points:
- Web: http://localhost:8080
- phpMyAdmin: http://localhost:8081
- MySQL: localhost:3306

Stop and cleanup:
```bash
docker-compose down
docker-compose down -v  # Remove volumes
```

View logs:
```bash
docker-compose logs -f web
docker-compose logs -f db
```

Rebuild after Dockerfile changes:
```bash
docker-compose up -d --build
```

### Database

Initialize or reset database:
```bash
docker-compose exec db mysql -uroot -proot123 techshop < database/init.sql
```

Connect to MySQL directly:
```bash
docker-compose exec db mysql -uroot -proot123 techshop
```

Database credentials (from docker-compose.yml):
- Host: db (inside container) or localhost (from host)
- Database: techshop
- User: root
- Password: root123

### Composer Dependencies

Install dependencies inside container:
```bash
docker-compose exec web composer install
```

Update dependencies:
```bash
docker-compose exec web composer update
```

## Architecture

### MVC Pattern

- **Entry Point**: `src/index.php` - Front controller with routing logic
- **Controllers**: `src/app/controllers/` - Handle web requests and API endpoints
- **Models**: `src/app/models/` - Database interaction via PDO
- **Views**: `src/app/views/` - PHP templates organized by resource
- **Config**: `src/app/config/database.php` - Database connection with environment variable support

### Routing

**Web Routes** (MVC pattern):
- Pattern: `/{controller}/{action}/{params}`
- Default: `DefaultController::index()`
- Example: `/product/show/5` → `ProductController::show(5)`

**API Routes** (RESTful):
- Pattern: `/api/{resource}/{id}`
- Maps HTTP methods to actions:
  - GET /api/product → index()
  - GET /api/product/5 → show(5)
  - POST /api/product → store()
  - PUT /api/product/5 → update(5)
  - DELETE /api/product/5 → destroy(5)
- Authentication endpoint: POST /api/auth/login
- Protected endpoints require JWT Bearer token

URL rewriting via `.htaccess` routes all non-file requests through `index.php?url=...`

### Database Schema

**Tables**:
- `category` - Product categories (id, name, description)
- `product` - Products with category FK (id, name, description, price, image, category_id)
- `account` - Users with role-based access (id, username, fullname, password, role: 'admin'|'user')
- `orders` - Orders linked to users (id, user_id, name, phone, address, total_amount, status)
- `order_details` - Order line items (id, order_id, product_id, quantity, price)

### Authentication

**Web (Session-based)**:
- Login via `AccountController::checkLogin()`
- Session helpers in `app/helpers/SessionHelper.php`

**API (JWT)**:
- JWT handling via `app/utils/JWTHandler.php` using firebase/php-jwt
- Secret key from JWT_SECRET env var or fallback
- Token expires after 24 hours
- Protected API endpoints call `authenticate()` method to verify Bearer token
- Admin-only endpoints check `role === 'admin'`

### File Upload

Product images uploaded to `src/uploads/` directory with write permissions set in Dockerfile.

## Working with Code

### Adding New Controllers

1. Create controller in `src/app/controllers/` (e.g., `NewController.php`)
2. Follow naming: class must end with `Controller`
3. Access via URL: `/new/action`
4. For API: create `NewApiController.php` with RESTful methods

### Adding New Models

1. Create model in `src/app/models/`
2. Accept PDO connection in constructor
3. Set `$table_name` property
4. Use prepared statements for all queries

### Database Migrations

Update `database/init.sql` with schema changes, then reinitialize:
```bash
docker-compose exec db mysql -uroot -proot123 techshop < database/init.sql
```

### Environment Variables

Set in `docker-compose.yml` under `services.web.environment`:
- DB_HOST, DB_NAME, DB_USER, DB_PASS - Database connection
- JWT_SECRET - JWT signing key (change for production)

Database class (`app/config/database.php`) reads these via `getenv()` with fallback to Laragon defaults.
