# EkhaneiSob — Multi-Vendor E-commerce Marketplace

PHP 8+ / MySQL multi-vendor marketplace starter project.

## Included
- Responsive storefront, product listing and product details
- Customer and seller registration / sign in
- Password hashing, PDO prepared statements, CSRF checks and role guards
- Seller application approval flow in admin dashboard
- Seller product submission with image MIME/size validation
- Shopping cart, checkout (Cash on Delivery), stock decrement and order creation
- Commission calculation stored per order item
- SQL schema and GitHub-ready project structure

## Run locally (XAMPP)
1. Copy this folder to `C:\xampp\htdocs\multi-vendor-marketplace`.
2. Start Apache and MySQL.
3. Import `database/schema.sql` using phpMyAdmin.
4. Check database credentials in `app/database.php` (defaults: database `gather_marketplace`, user `root`, blank password).
5. In `app/bootstrap.php`, `BASE_PATH` is set to `/multi-vendor-marketplace`. Change it if the folder name differs.
6. Open `http://localhost/multi-vendor-marketplace/`.
7. Register a user, then make the first admin using phpMyAdmin:
   `UPDATE users SET role='admin' WHERE email='your-email@example.com';`
8. Sign in as admin, approve seller applications. Sellers can then submit products; admin approval of products must currently be done in SQL:
   `UPDATE products SET status='approved' WHERE id=1;`

## GitHub
```bash
git init
git add .
git commit -m "Initial multi-vendor marketplace"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/YOUR-REPOSITORY.git
git push -u origin main
```

GitHub Pages does not run PHP. Deploy to a PHP-enabled host. Never commit real credentials, `.env`, customer data, or private uploads. This is a functional starter, not a fully audited production commerce system. Add payment gateway integration, automated tests, rate limiting, upload scanning, email verification, password reset, order cancellation/refunds and full admin product/order management before production use.
