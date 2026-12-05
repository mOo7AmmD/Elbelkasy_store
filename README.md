# E-Commerce RESTful API

A backend RESTful API for an E-Commerce application, developed using Laravel and MySQL. The project provides essential e-commerce functionality, including authentication, product management, shopping cart, order processing, address management, and technical support posts.

## Features

### Authentication & Authorization
- User authentication using JWT (JSON Web Tokens).
- Secure API authentication.
- Protected routes for authenticated users.

### Categories & Products
- Create, retrieve, update, and delete categories.
- Product management and organization.
- Product images management.

### Image Management
- Image upload and management.
- Polymorphic relationships (One-to-Many) to associate images with different models.

### Shopping Cart
- Add products to the shopping cart.
- Retrieve cart items.
- Update product quantities.
- Remove products from the cart.

### Orders
- Create and manage customer orders.
- Store order details.
- Associate orders with users.

### Addresses
- Add and manage customer addresses.
- Associate addresses with user accounts.

### Technical Support
- Create technical support posts.
- Manage support requests.
- Attach multiple images to support posts using polymorphic relationships.

## Additional Features

### Order Management
- Create and manage customer orders.
- Store order items and their details.
- Handle order processing logic through dedicated service classes.

### Invoice Management
- Generate invoices for customer orders.
- Manage invoice data.
- Export and download invoices as PDF files from the Admin Dashboard.

### Service Layer Architecture
- Implemented dedicated Service Classes for order and invoice operations.
- Separated business logic from controllers.
- Improved code organization, maintainability, and reusability.

## Technical Highlights

- JWT Authentication.
- Polymorphic Relationships for image management.
- Laravel API Resources for structured API responses.
- Form Request Validation.
- Service Layer Pattern for order and invoice business logic.
- PDF Invoice Generation and Export.
- RESTful API design.
- MySQL database management.
- API testing using Postman.


## Technologies Used

- PHP
- Laravel
- MySQL
- JWT Authentication
- Eloquent ORM
- RESTful API
- Laravel API Resources
- Form Request Validation
- Polymorphic Relationships
- Postman
- laravel service
- laravel middleware
- laravel trait

## Database Structure

The project includes the following main tables:

- `users`
- `categories`
- `products`
- `images`
- `orders`
- `order_items`
- `addresses`
- `cart_items`
- `support_posts`
- `invoices `
- `invoice_items`
- `support_posts`
- `support_comments`
- `offer`


## Installation & Setup

### 1. Clone the Repository

```bash
git clone YOUR_REPOSITORY_URL
```

### 2. Navigate to the Project Directory

```bash
cd YOUR_PROJECT_NAME
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Configure Environment Variables

Create your environment file:

```bash
cp .env.example .env
```

Configure your database credentials in the `.env` file.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Generate JWT Secret

```bash
php artisan jwt:secret
```

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Start the Development Server

```bash
php artisan serve
```

The API will be available at:

```text
http://127.0.0.1:8000/api
```

## API Testing

All API endpoints have been tested using Postman.

You can use Postman to test authentication, product management, categories, shopping cart, orders, addresses, and technical support endpoints.

## Security

- JWT-based authentication.
- Protected API routes.
- Request validation.
- Environment variables excluded from version control.

## Author

**Mohamed Hany**

- GitHub: [Your GitHub Profile](YOUR_GITHUB_PROFILE_URL)

