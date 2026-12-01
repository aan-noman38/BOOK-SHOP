DREAM BOOK SHOP - Complete project with Admin, SMTP email + PDF invoice attachment

Shop features:
- Book list from books.json via fetch/AJAX
- Cart controls, coupon DREAM5 (5% discount), checkout
- PHP saves order and reduces inventory
- Invoice page can print / Save as PDF

<<<<<<< HEAD
Admin features:
- Admin login URL: http://localhost/DREAM_BOOK_SHOP/admin-login
- Demo username: admin
- Demo password: admin123 (change before deployment)
- Add/edit books, cost/selling price, quantity and stock controls
- Monthly report and recent orders

Email feature (SMTP + MIME PDF attachment):
1. Install Composer if not installed.
2. Open CMD in C:\xampp\htdocs\DREAM_BOOK_SHOP and run:
   composer install
   (installs PHPMailer and Dompdf dependencies from composer.json)
3. Copy email_config.sample.php inside the project and rename it email_config.local.php.
   The local config file stays inside your project folder (no extra C-drive folder needed).
5. Open email_config.local.php and replace:
   YOUR_GMAIL_ADDRESS@gmail.com with your Gmail address
   YOUR_16_CHARACTER_APP_PASSWORD with the Gmail App Password
   (Use Google App Password, not your normal Gmail password.)
6. Save the config. No real Gmail password/App Password is included in this ZIP.
7. Place a test order with a real customer email address. If SMTP settings are valid,
   customer receives order confirmation with invoice PDF attached.

Security:
- Real SMTP credentials are stored outside this project folder, so they are not included
  when the project is zipped/shared or committed to Git.
- Do not upload the private config file or App Password to GitHub.
- Email sending failure does not cancel the saved order; checkout shows email status.
- Keep Gmail App Password private and revoke it from Google Account if exposed.

Starter inventory is demo data; update stock and cost prices in Admin.
=======
>>>>>>> f51c6adf8219184a7cba6c44822faa5cbe9b5f94
