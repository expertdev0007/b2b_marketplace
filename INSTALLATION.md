# Installation Guide - B2B eCommerce Platform

## Prerequisites

- PHP >= 8.1
- Composer
- MySQL/PostgreSQL
- Node.js & NPM (for frontend assets)

## Step-by-Step Installation

### 1. Install Dependencies

```bash
cd b2b-ecommerce
composer install
npm install
```

### 2. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` file and configure:
- Database credentials
- Mail settings
- Payment gateway keys (Razorpay, Stripe)
- Storage settings

### 3. Database Setup

```bash
php artisan migrate
php artisan db:seed
```

This will create:
- Admin user: admin@example.com / password
- Seller user: seller@example.com / password
- Buyer user: buyer@example.com / password

### 4. Storage Link

```bash
php artisan storage:link
```

### 5. Start Development Server

```bash
php artisan serve
```

Visit: http://localhost:8000

## Configuration

### Payment Gateways

Add to `.env`:
```
RAZORPAY_KEY=your_razorpay_key
RAZORPAY_SECRET=your_razorpay_secret
STRIPE_KEY=your_stripe_key
STRIPE_SECRET=your_stripe_secret
```

### Mail Configuration

Configure SMTP settings in `.env` for email notifications.

### Storage

For production, configure S3 or Cloudinary in `.env`:
```
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=your_key
AWS_SECRET_ACCESS_KEY=your_secret
AWS_BUCKET=your_bucket
```

## Features Overview

### User Roles
- **Admin**: Full system access
- **Seller**: Can list products, manage orders
- **Buyer**: Can browse, order products

### Key Features
- Business verification (GST, PAN)
- Product management with bulk upload
- Tiered pricing
- Multiple payment methods
- Order tracking
- Invoice generation
- Messaging system
- Admin dashboard

## Troubleshooting

### Permission Issues
```bash
chmod -R 775 storage bootstrap/cache
```

### Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### Database Issues
```bash
php artisan migrate:fresh --seed
```

## Production Deployment

1. Set `APP_ENV=production` and `APP_DEBUG=false`
2. Optimize autoloader: `composer install --optimize-autoloader --no-dev`
3. Cache config: `php artisan config:cache`
4. Cache routes: `php artisan route:cache`
5. Cache views: `php artisan view:cache`

## Support

For issues or questions, please refer to the README.md file.



