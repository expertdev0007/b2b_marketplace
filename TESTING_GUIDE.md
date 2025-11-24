# Testing Guide

## Running Tests

### Run All Tests
```bash
php artisan test
```

### Run Specific Test Suite
```bash
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit
```

### Run Specific Test File
```bash
php artisan test tests/Feature/AuthenticationTest.php
```

### Run Specific Test Method
```bash
php artisan test --filter=test_user_can_login
```

## Test Coverage

### Feature Tests Created

1. **AuthenticationTest.php**
   - User login/logout
   - User registration
   - Authentication guards
   - Dashboard access

2. **ProductTest.php**
   - Product listing (public)
   - Product detail view
   - Admin product creation
   - Admin product management
   - Customer restrictions

3. **CartTest.php**
   - Add to cart
   - View cart
   - Update cart
   - Remove from cart
   - Cart AJAX data

4. **OrderTest.php**
   - Customer order viewing
   - Order checkout
   - Admin order management
   - Order status updates

5. **AdminTest.php**
   - Admin dashboard access
   - Admin panel sections
   - Customer restrictions
   - Category management
   - Page management

6. **RouteTest.php**
   - Public route access
   - Authenticated route protection
   - Admin route protection
   - Route redirects

7. **ViewLinkTest.php**
   - Homepage links
   - Product pages
   - Admin navigation
   - Customer dashboard

## Test Database Setup

The tests use a separate testing database. Make sure your `.env.testing` or `phpunit.xml` is configured:

```xml
<env name="DB_DATABASE" value="testing"/>
```

## Running Manual Verification

### 1. Check All Routes
```bash
php artisan route:list
```

### 2. Verify Route Names
All routes should have proper names for use in `route()` helper.

### 3. Test Navigation Links
- Visit homepage and click all links
- Test admin panel navigation
- Verify cart popup functionality
- Check authentication flows

### 4. Test User Flows

**Customer Flow:**
1. Register → Login → Browse Products → Add to Cart → Checkout → View Orders

**Admin Flow:**
1. Login as Admin → Dashboard → Products → Create Product → Orders → Customers

## Common Issues

### Test Database Not Found
Create a testing database:
```sql
CREATE DATABASE testing;
```

### Factory Not Found
Run:
```bash
php artisan make:factory ModelNameFactory
```

### Route Not Found
Clear route cache:
```bash
php artisan route:clear
```

## Expected Test Results

All tests should pass with:
- ✅ Authentication flows working
- ✅ Product CRUD operations
- ✅ Cart functionality
- ✅ Order processing
- ✅ Admin access control
- ✅ Route protection
- ✅ View rendering

