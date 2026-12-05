# E-Commerce Web Application (JIAT WP1)

Full-featured responsive clothing e-commerce web application developed with PHP, MySQL, HTML, CSS, and JavaScript.

## Features

- User authentication (sign up with email verification, login, password reset, user profile management)
- Product browsing, search, detailed product view, size/color selection, and stock status
- Interactive shopping cart with item selection, quantity updates, and dynamic subtotal/shipping calculation
- PayHere sandbox checkout integration and order invoice generation
- Admin panel for stock and product uploads
- Responsive desktop, tablet, and mobile layouts

## Tech Stack

- **Front End:** HTML, CSS, JavaScript
- **Back End:** PHP, PHPMailer
- **Database:** MySQL
- **Payments:** PayHere (Sandbox)

## Setup & Configuration

1. Place this folder inside your local Apache/PHP web root (e.g., XAMPP/MAMP `htdocs`).
2. Create a MySQL database named `gap` and import your schema.
3. Set environment variables (or update defaults in `connection.php`, `forgotPasswordProcess.php`, `sendVerification.php`, and `paymentProcess.php`):
   - `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `DB_PORT`
   - `SMTP_USER`, `SMTP_PASS`
   - `PAYHERE_MERCHANT_ID`, `PAYHERE_MERCHANT_SECRET`
4. Open `http://localhost/jiat-wp1-ecommerce/` in your browser.

## Screenshots

### Desktop
![Homepage](screenshots/homepage.png)
![Product Page](screenshots/product.png)
![Search](screenshots/search.png)
![Login](screenshots/login.png)
![User Profile](screenshots/profile.png)

### Tablet & Mobile
![Tablet Homepage](screenshots/tab_homepage_full.png)
![Mobile Homepage](screenshots/mobile_homepage.png)
![Mobile Product](screenshots/mobile_product.png)
