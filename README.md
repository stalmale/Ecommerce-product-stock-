# E-commerce API

This is a Laravel-based e-commerce API with admin panel for product management and customer APIs for authentication and cart functionality.

## Features

### Admin Panel (Web)
- Admin authentication
- Product CRUD with validation
- Product list with search (AJAX ready)
- Toggle product active/inactive

### Customer APIs (Sanctum)
- Register/Login/Logout
- Cart management (add, update, remove items)
- Checkout with stock validation

## Setup Instructions

1. Clone the repository
2. Copy `.env.example` to `.env` and configure your database
3. Run `composer install`
4. Run `php artisan key:generate`
5. Run `php artisan migrate`
6. Run `php artisan db:seed` to seed admin and products
7. Run `php artisan serve` to start the server

## Admin Credentials

- Email: admin@example.com
- Password: password

## API Endpoints

### Authentication
- POST /api/register
- POST /api/login
- POST /api/logout

### Cart
- POST /api/cart/items (add item)
- GET /api/cart (get cart)
- PATCH /api/cart/items/{product_id} (update qty)
- DELETE /api/cart/items/{product_id} (remove item)
- POST /api/cart/checkout

## Testing

Run `php artisan test` to execute the feature tests.

## Postman Collection

Import the provided Postman collection for testing the APIs.

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
