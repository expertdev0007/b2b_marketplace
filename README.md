# B2B eCommerce Platform - MVP

A modern B2B eCommerce platform built with Laravel, inspired by Amazon Business, Meesho, Flipkart Wholesale, and Udaan.

## Features

### 1. User Management (Authentication & Access)
- Buyer and Seller registration with business verification (GST, PAN, etc.)
- Login / Logout / Password reset (Email, OTP)
- Business profile setup (Company name, address, tax info)
- Role-based access (Admin, Seller, Buyer)

### 2. Product Management
- Product listing (title, images, description, price, MOQ, stock)
- Category & subcategory management
- Bulk product upload (CSV/Excel)
- Product status (active/inactive)
- Basic search & filters (category, price, supplier, etc.)

### 3. Catalog & Product Display
- Product detail page (pricing, specifications, reviews)
- Tiered/Bulk pricing display (e.g., 10+ units = discounted price)
- Product comparison (optional in MVP)
- Recommended products (simple algorithm)

### 4. Order Management
- Add to cart / Buy now
- Multi-product order handling
- Checkout process with address & payment selection
- Order summary & confirmation
- Order tracking (basic status: Pending, Shipped, Delivered)
- Order history for buyers & sellers

### 5. Payment & Transaction Module
- Multiple payment options (UPI, Bank Transfer, COD)
- Payment gateway integration (Stripe, Razorpay, Paytm)
- Basic invoice generation (auto-generated PDF)
- Order confirmation email/SMS
- Wallet/Credit option (optional MVP feature)

### 6. Admin Dashboard
- Manage users (buyers/sellers)
- Manage orders & product listings
- Manage categories & subcategories
- View revenue reports & analytics (basic)
- Manage banners, featured products, and announcements

### 7. Communication & Notifications
- Email/SMS/Push notifications (Order updates, verification)
- Chat between buyer and seller (simple chat API like Twilio/CometChat)
- Inquiry form / quotation request option

### 8. Search & SEO
- Basic keyword search with autocomplete
- SEO-friendly URLs and meta tags
- Sitemap generation (optional for MVP)

### 9. Shipping & Logistics (Basic Version)
- Shipping zones & rates setup
- Manual shipping status updates
- Integration-ready API structure (for logistics providers)

### 10. Security & Compliance
- HTTPS, SSL setup
- Secure payments via gateway
- Role-based access control
- GDPR/Privacy Policy ready structure

### 11. Analytics & Reporting (Basic)
- Sales summary
- User registration stats
- Top-selling products
- Low stock alerts

## Installation

1. Clone the repository
2. Install dependencies: `composer install`
3. Copy `.env.example` to `.env` and configure
4. Generate application key: `php artisan key:generate`
5. Run migrations: `php artisan migrate --seed`
6. Link storage: `php artisan storage:link`
7. Start server: `php artisan serve`

## Tech Stack

- **Backend**: Laravel 10
- **Database**: MySQL/PostgreSQL
- **Frontend**: Blade Templates (can be extended with React/Next.js)
- **Payment**: Razorpay, Stripe
- **Storage**: AWS S3 / Cloudinary
- **Notifications**: Twilio, SendGrid

## Default Credentials

After seeding:
- **Admin**: admin@example.com / password
- **Seller**: seller@example.com / password
- **Buyer**: buyer@example.com / password

## License

MIT



