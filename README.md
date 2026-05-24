# ohhyess – Digital Product Selling Website

A responsive PHP + MySQL digital product store built with [MDBootstrap (MDB UI Kit)](https://mdbootstrap.com/) CDN.

## Features

### User (Frontend)
- Sign up / Login / Forgot & Reset password / Profile
- Landing page with hero, featured products, testimonials, FAQ
- Product listing with search, category, price filters & sorting
- Product detail with screenshots, demo link, buy now & add to cart
- Cart, checkout with coupons, tax (GST/VAT), payment page
- Orders & secure downloads with optional expiry
- Invoice download, contact form, FAQ, support tickets
- **Mobile:** AppBar + bottom navigation (Home, Products, Cart, Profile)
- **Desktop:** Full navbar, grid layout, dashboard sidebar on profile
- Dark / Light mode toggle

### Admin
- Secure admin login with roles (Super Admin, Editor)
- Products CRUD with digital file & screenshot uploads
- Orders, refunds/status management
- Users block/unblock & purchase history
- Coupons (flat/percentage, expiry, usage limits)
- Sales reports & analytics
- Support messages, tickets, FAQ management
- Settings: payment gateways (Razorpay/Stripe/PayPal), tax, branding

## Requirements

- XAMPP (Apache + MySQL + PHP 8+)
- PDO MySQL extension

## Installation

1. Place project in `htdocs/Store Wbsite Test` (or your folder).
2. Start **Apache** and **MySQL** in XAMPP.
3. Edit `config/database.php` if needed (default: root, no password, db `ohyess_store`).
4. Open in browser:
   ```
   http://localhost/Store%20Wbsite%20Test/install/setup.php
   ```
5. Click **Run Installation**.

## Default Credentials

| Role  | Email               | Password   |
|-------|---------------------|------------|
| Admin | admin@ohhyess.com   | Admin@123  |

Create a user account via **Sign Up** on the storefront.

## URLs

| Page        | URL                    |
|-------------|------------------------|
| Storefront  | `/index.php`           |
| Admin       | `/admin/login.php`     |
| Installer   | `/install/setup.php`   |

## Payment

Configure API keys in **Admin → Settings**. Until keys are set, checkout uses **demo simulate payment** for testing.

## Tech Stack

- PHP (vanilla, PDO)
- MySQL
- MDBootstrap 7 (CDN)
- Font Awesome 6

## Project Structure

```
config/          Database & app config
includes/        Bootstrap, auth, layout, helpers
admin/           Admin dashboard
api/             Cart AJAX endpoint
assets/          Custom CSS & JS
database/        schema.sql
install/         Web installer
uploads/         Product images & digital files
```

## License

Built for educational/commercial use. MDBootstrap has its own license – see [mdbootstrap.com](https://mdbootstrap.com/).
