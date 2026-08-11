# Savanna Feast Outside Catering Website — Version 2

A responsive PHP 8 and MySQL outside-catering management system for XAMPP or a standard PHP hosting account.

## Main Features

### Public website

- Home, About, Services, Menus, Packages, Gallery, Blog and Contact pages
- Dynamic MySQL content
- Catering quotation request form
- WhatsApp contact button
- Responsive mobile design

### Customer accounts

- Customer registration and secure login
- Password hashing and session authentication
- Customer dashboard
- Quote history
- Booking history and booking details
- Payment summary and payment history
- Profile management
- Invitation flow for customers whose account is created from an approved quote

### M-Pesa payments

- Safaricom Daraja M-Pesa Express/STK Push service class
- Configurable sandbox or production environment
- Kenyan phone-number normalization
- Pending payment record before API request
- Callback endpoint for successful and failed payments
- M-Pesa receipt storage
- Automatic booking balance update
- Raw callback log in `storage/mpesa_callbacks.log`
- Admin payment report
- Manual cash, bank, card or M-Pesa payment recording

### Email notifications

Notifications are generated for:

- New customer registration
- New quotation request
- Contact-form submission
- Quote status changes
- Booking confirmation
- Customer account invitation
- Booking updates
- Staff assignments
- Successful M-Pesa payments
- Manually recorded payments

By default, messages are written to `storage/mail.log` so the project works safely on XAMPP. Set `MAIL_ENABLED` to `true` in `config/app.php` only after configuring your server to send email.

### Inventory management

- Inventory item CRUD
- Ingredients, drinks, disposables, equipment and decorations
- Stock-in transactions
- Stock-out transactions
- Quantity adjustments
- Event/booking linkage
- Running balance after every transaction
- Low-stock alerts using reorder levels

### Staff and event assignments

- Staff CRUD
- Roles, contacts, daily rates and employment status
- Assign staff to confirmed bookings
- Reporting date and time
- Event-specific duty
- Duplicate assignment prevention
- Assignment email notification

### Admin management

- Admin dashboard
- Quotes and quote status management
- Convert a quote into a confirmed booking
- Customer account invitation when needed
- Booking and payment management
- Customer status management
- Staff assignments
- Inventory transactions
- Contact messages
- Email notification log
- Audit log database table

### Full content CRUD

The reusable admin CRUD module supports create, read, update and delete operations for:

- Catering services
- Menu categories
- Menu items
- Catering packages
- Gallery
- Testimonials
- Blog posts
- Staff
- Inventory items

## Fresh XAMPP Installation

1. Extract `outside_catering_website` into:

   `C:\xampp\htdocs\`

2. Start **Apache** and **MySQL** in XAMPP.

3. Open phpMyAdmin:

   `http://localhost/phpmyadmin`

4. Import:

   `outside_catering_website/database/database.sql`

   The fresh-install SQL drops and recreates the project tables, then loads sample website, staff and inventory data.

5. Confirm database credentials in:

   `config/database.php`

   Default XAMPP values are already configured:

   - Host: `localhost`
   - Database: `outside_catering`
   - Username: `root`
   - Password: blank

6. Open:

   `http://localhost/outside_catering_website/`

7. Create the first administrator once:

   `http://localhost/outside_catering_website/setup_admin.php`

8. Sign in:

   `http://localhost/outside_catering_website/admin/login.php`

   Default credentials created by the setup page:

   - Email: `admin@savannafeast.co.ke`
   - Password: `Admin@123`

9. Delete `setup_admin.php` immediately after creating the administrator.

## Upgrading the Earlier Version

Back up the database first, then import:

`database/upgrade_v2.sql`

A fresh import of `database/database.sql` is simpler during development, but it deletes existing project data.

## Application Configuration

Edit:

`config/app.php`

Update:

- `APP_URL`
- Company name, phone, email and location
- Email settings
- Daraja credentials
- M-Pesa shortcode, passkey and callback URL

If the project folder is renamed, update `APP_URL`.

## Daraja Sandbox Configuration

1. Create or sign in to a Safaricom Daraja developer account.
2. Create a sandbox application that has M-Pesa Express access.
3. Copy the Consumer Key and Consumer Secret into `config/app.php`.
4. Add the sandbox passkey supplied for your application.
5. Keep `MPESA_ENVIRONMENT` as `sandbox` while testing.
6. The callback URL must be public and use HTTPS. Localhost cannot receive a callback directly from Safaricom.
7. During local development, expose the project through a secure HTTPS development tunnel and replace `APP_URL` and `MPESA_CALLBACK_URL` with the public address.
8. Test from the customer booking page.

Important: never commit production Daraja credentials to a public repository.

## Email Configuration

The included `Mailer` class uses PHP `mail()` when `MAIL_ENABLED` is true and always logs a preview to:

`storage/mail.log`

For reliable production email, replace the internal sending section with an authenticated SMTP library such as PHPMailer and keep the existing `Mailer::send()` interface.

## Important Production Security Steps

- Change the default administrator password
- Delete `setup_admin.php`
- Use HTTPS
- Store credentials outside the public web root or in environment variables
- Protect the `storage` directory from direct web access
- Add CAPTCHA and rate limiting to public forms
- Add password reset and email verification
- Use authenticated SMTP
- Validate and optimize uploaded images if file uploads are added
- Create automated backups
- Review administrator permissions before adding multiple admin roles
- Use production Daraja credentials only after Safaricom approval

## Key Folders

- `admin/` — administration system
- `customer/` — customer account portal
- `payments/` — M-Pesa callback endpoint
- `includes/` — authentication, email and M-Pesa services
- `database/` — fresh installation and upgrade SQL
- `storage/` — email and callback logs
- `config/` — application and database settings
