# E-Commerce RESTful API

A backend RESTful API for an e-commerce / sanitary-ware store, built with Laravel and MySQL. It provides authentication, product and category management, shopping cart, order processing, invoices (PDF), addresses, offers, projects and technical support posts.

## Features

### Authentication & Authorization
- JWT authentication (`tymon/jwt-auth`).
- Protected routes for authenticated users.
- Admin-only routes protected by a custom `admin` middleware.
- Rate limiting on login and register.

### Categories & Products
- Full CRUD for categories.
- Product management with auto-generated `slug` and `sku`.
- Multiple product images, duplicate images are skipped using an image hash.
- Product list cached for 10 minutes and cleared when products change.
- Products are never deleted, so order history stays intact.
- Search, price range, category filter and sorting for customers.

### Images
- Image upload with validation (jpg, jpeg, png).
- Polymorphic one-to-many relationship to attach images to different models (products, offers, projects, support posts).

### Cart, Addresses & Orders
- Add, update and remove cart items.
- Manage shipping addresses.
- Checkout creates an order from the cart; users can view and cancel orders; admins update order status.
- Order and invoice logic lives in dedicated service classes.

### Invoices
- Create invoices manually or from an order.
- Update invoice status.
- View and download invoices as PDF (admin).

### Offers, Projects & Support
- Offers and projects managed by admins, offers visible to customers.
- Support posts with multiple images and comments.

## Technical Highlights
- JWT authentication
- Eloquent relationships, including polymorphic relations
- Eager loading to avoid N+1 queries
- Laravel API Resources for structured responses
- Form Request validation (auth and products) with a consistent JSON error format
- Service layer for order and invoice business logic
- Database transactions when saving products with images
- Caching with Laravel Cache
- PDF invoice generation
- API tested with Postman

## Tech Stack
PHP, Laravel, MySQL, JWT, Eloquent ORM, Postman

## Main Database Tables
`users`, `categories`, `products`, `images`, `cart_items`, `addresses`, `orders`, `order_items`, `invoices`, `invoice_items`, `offer`, `support_posts`, `support_comments`

## Installation

```bash
git clone https://github.com/mOo7AmmD/Elbelkasy_store.git
cd Elbelkasy_store

composer install
cp .env.example .env
```

Set your database credentials in `.env`, then:

```bash
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

The API is available at `http://127.0.0.1:8000/api`.

> - `migrate --seed` creates the tables and runs the database seeder, which creates the **admin account**.
> - The `storage:link` step is required for uploaded images to be accessible.

### Admin account

The seeder in `database/seeders` creates the admin user used for the admin endpoints (products, categories, orders, invoices, offers, projects). Log in with it through `POST /api/login` to get the admin JWT. Change the default admin password before deploying to production.

## API Documentation & Testing (Postman)

A ready-to-use Postman collection is included in [`docs/postman`](docs/postman):

- `santry_ware.postman_collection.json`
- `santry_ware.postman_environment.json`

1. Import both files into Postman and select the environment.
2. Fill `admin_email` and `admin_password` with the admin account created by the seeder, and `user_email` / `user_password` with a normal user (create one with **Auth > register**).
3. Run **Auth > login (user)** and **Auth > login (admin)**. The JWTs are saved automatically.
4. Run any request. Folders marked *(admin)* use the admin token.

Each request includes a description and basic tests (status codes).

## Main Endpoints

| Area | Examples |
|------|----------|
| Auth | `POST /api/register`, `POST /api/login`, `GET /api/me`, `POST /api/refresh`, `POST /api/logout` |
| Products (admin) | `GET/POST /api/Product`, `GET/PUT /api/Product/{slug}` |
| Categories (admin) | `/api/category` (CRUD) |
| Browsing | `GET /api/UserCategory`, `GET /api/get_all_products`, `GET /api/show_one_product/{slug}` |
| Cart | `/api/cart` (CRUD) |
| Orders | `GET /api/order`, `POST /api/CheckOute`, `PATCH /api/cancele/{order_number}` |
| Invoices (admin) | `/api/invoices`, `/api/invoices/{id}/pdf`, `/api/orders/{id}/invoice` |

## Security
- JWT-protected routes and an admin middleware.
- Request validation on all write endpoints.
- Rate limiting on authentication endpoints.
- `.env` is excluded from version control.

## Author

**Mohamed Abd Allah**

- GitHub: [mOo7AmmD](https://github.com/mOo7AmmD)
- LinkedIn: [mohamed-abduallah-011a3a378](https://www.linkedin.com/in/mohamed-abduallah-011a3a378)
