# 🎓 EduPay — Installation Guide
## Laravel 10 Education Payment System

---

## 📦 What's in This ZIP

```
edu-payment/                         ← Copy this INTO your Laravel project
│
├── .env.example                     ← Rename to .env and fill values
├── INSTALL.md                       ← This file
│
├── public/
│   ├── index.php                    ← Laravel entry point (already exists)
│   └── .htaccess                    ← Apache URL rewriting
│
├── bootstrap/
│   └── app.php                      ← App bootstrap (already exists)
│
├── config/
│   ├── app.php                      ← App name, timezone, aliases
│   ├── database.php                 ← MySQL connection settings
│   ├── mail.php                     ← Gmail SMTP settings
│   ├── services.php                 ← Razorpay keys
│   └── session.php                  ← Session driver settings
│
├── app/
│   ├── Http/
│   │   ├── Kernel.php               ← ⚠️ Middleware registration (IMPORTANT!)
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── CourseController.php
│   │   │   ├── StaffController.php
│   │   │   ├── StudentController.php
│   │   │   └── PaymentController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   ├── Mail/
│   │   └── PaymentConfirmationMail.php
│   └── Models/
│       ├── Course.php
│       ├── Staff.php
│       ├── Student.php
│       └── Payment.php
│
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_courses_table.php
│   │   ├── 2024_01_01_000002_create_staff_table.php
│   │   ├── 2024_01_01_000003_create_students_table.php
│   │   └── 2024_01_01_000004_create_payments_table.php
│   └── seeders/
│       └── DatabaseSeeder.php       ← Sample data (optional)
│
├── routes/
│   └── web.php
│
└── resources/views/
    ├── layouts/admin.blade.php
    ├── auth/login.blade.php
    ├── admin/
    │   ├── dashboard.blade.php
    │   ├── courses/index.blade.php
    │   ├── staff/index.blade.php
    │   ├── students/index.blade.php
    │   └── payments/
    │       ├── index.blade.php
    │       └── invoice.blade.php    ← PDF template
    └── emails/
        └── payment_confirmation.blade.php
```

---

## 🚀 Step-by-Step Setup

### STEP 1 — Create Laravel 10 Project
```bash
composer create-project laravel/laravel:^10 edu-payment
cd edu-payment
```

### STEP 2 — Install Required Packages
```bash
composer require razorpay/razorpay
composer require barryvdh/laravel-dompdf
```

### STEP 3 — Copy Project Files
Copy ALL files from this zip into your `edu-payment` folder.
When asked to overwrite — click **Yes/Replace All**.

### STEP 4 — Setup .env
```bash
cp .env.example .env
php artisan key:generate
```
Then edit `.env` and fill:
- DB_DATABASE, DB_USERNAME, DB_PASSWORD
- MAIL_USERNAME, MAIL_PASSWORD (Gmail App Password)
- RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET

### STEP 5 — Create Database
```bash
# In MySQL:
CREATE DATABASE edu_payment;
```

### STEP 6 — Run Migrations
```bash
php artisan migrate
```

### STEP 7 — (Optional) Seed Sample Data
```bash
php artisan db:seed
```
This adds 3 sample courses and 3 staff members for testing.

### STEP 8 — Clear Cache & Run
```bash
php artisan config:clear
php artisan cache:clear
php artisan serve
```

### STEP 9 — Open Browser
```
http://localhost:8000/login
Email:    admin@edupay.com
Password: admin123
```

---

## ⚙️ Gmail App Password Setup
1. Go to → myaccount.google.com
2. Security → Enable 2-Step Verification
3. Security → App Passwords → Select "Mail" → Generate
4. Copy the 16-character password → paste in .env MAIL_PASSWORD

## 🔑 Razorpay Test Keys
1. Go to → dashboard.razorpay.com
2. Sign up (free) → Settings → API Keys → Generate Test Key
3. Copy Key ID and Key Secret → paste in .env

## 💳 Test Payment Card
| Field   | Value                    |
|---------|--------------------------|
| Card No | 4111 1111 1111 1111      |
| Expiry  | Any future date          |
| CVV     | Any 3 digits             |
| OTP     | 1234                     |

---

## 🔁 Recommended Flow to Test
1. Login → Dashboard
2. Add a Course (e.g. "Laravel Development", 3 Months, ₹5000)
3. Add a Staff member
4. Add a Student → select Course → Staff dropdown loads automatically
5. Go to Payments → New Payment → select student → pay
6. Check student email for PDF invoice
7. Download invoice from Payments table
