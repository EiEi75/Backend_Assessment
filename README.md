# Backend Developer Assessment (Laravel + Sanctum)

## Setup

composer install
cp .env.example .env

# set DB in .env

php artisan key:generate
php artisan migrate --seed
php artisan serve

## Auth

POST /api/register {name,email,password,password_confirmation}
POST /api/login {email,password}

## Products

GET /api/products?search=abc
POST /api/products (admin) {name,sku,price,stock}
PUT /api/products/{id} (admin)

## Orders

POST /api/orders {items:[{product_id,quantity}]}
GET /api/orders (current user)
PUT /api/orders/{id}/status (admin) {status: pending|confirmed|cancelled}
