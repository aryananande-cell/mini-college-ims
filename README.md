# 🎓 Mini College IMS Portal

A role-based Information Management System developed using Laravel for managing student achievements and faculty verification.

The system allows students to submit their academic and extracurricular achievements while faculty members can review, approve, or reject submitted achievements.

---

## 📌 Project Overview

The Mini College IMS Portal is designed to simplify the management and verification of student achievements within a college.

Students can submit achievements along with supporting documents. Faculty members can review these submissions and update their verification status.

The system uses role-based authentication to provide separate functionality for students and faculty members.

---

## ✨ Features

### 👨‍🎓 Student Features

- Student registration and login
- Student profile information
- Submit new achievements
- Upload supporting documents
- View submitted achievements
- Track achievement verification status
- View faculty remarks
- Achievement statistics dashboard

### 👨‍🏫 Faculty Features

- Faculty login
- Faculty dashboard
- View student achievement submissions
- Review achievement details
- Approve achievements
- Reject achievements
- Add verification remarks

### 🔐 Authentication & Authorization

- Secure user registration and login
- Role-based access control
- Student and faculty roles
- Middleware-based route protection
- Password hashing

---

## 🛠️ Technologies Used

- PHP
- Laravel 13
- MySQL
- Blade Templates
- Tailwind CSS
- Vite
- HTML
- CSS
- JavaScript

---

## 📂 Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AchievementController.php
│   │   └── FacultyController.php
│   └── Middleware/
│       └── EnsureUserHasRole.php
│
├── Models/
│   ├── User.php
│   └── Achievement.php
│
database/
├── migrations/
└── seeders/
    └── DatabaseSeeder.php
│
resources/
├── css/
│   └── app.css
└── views/
    ├── achievements/
    ├── faculty/
    ├── auth/
    └── layouts/
│
routes/
└── web.php
```

---

## ⚙️ Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/aryananande-cell/mini-college-ims.git
```

Move into the project directory:

```bash
cd mini-college-ims
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node Dependencies

```bash
npm install
```

### 4. Create the Environment File

Copy `.env.example` and create a `.env` file.

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

---

## 🗄️ Database Setup

Create a MySQL database named:

```text
mini_college_ims
```

Update the database configuration in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mini_college_ims
DB_USERNAME=root
DB_PASSWORD=
```

Run the database migrations and seeders:

```bash
php artisan migrate:fresh --seed
```

Create the storage link:

```bash
php artisan storage:link
```

---

## 👤 Default Test Accounts

The following accounts can be used to test the application.

### Student Account

```text
Email: student@test.com
Password: password
Role: Student

### Faculty Account

```text
Email: faculty@test.com
Password: password
Role: Faculty

> These test accounts are created by the database seeder.

---

## 🚀 Running the Project

Open the first terminal and run:

```bash
php artisan serve
```

Open another terminal and run:

```bash
npm run dev
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

---

## 🔄 Achievement Verification Workflow

```text
Student Login
      ↓
Submit Achievement
      ↓
Achievement Status: Pending
      ↓
Faculty Reviews Achievement
      ↓
Approve / Reject
      ↓
Student Views Updated Status and Faculty Remark
```

---

## 📊 Achievement Status

Achievements can have the following verification statuses:

- 🟡 Pending
- 🟢 Approved
- 🔴 Rejected

---

## 🔒 Role-Based Access Control

The system uses custom Laravel middleware to restrict routes based on user roles.

Student routes are protected using:

```php
middleware(['auth', 'role:student'])
```

Faculty routes are protected using:

```php
middleware(['auth', 'role:faculty'])
```

This prevents users from accessing functionality outside their assigned role.

---

## 📸 Screenshots

### Student Dashboard

![Student Dashboard](screenshots/student-dashboard1.png)
![Student Dashboard](screenshots/student-dashboard2.png)

### Submit Achievement

![Submit Achievement](screenshots/submit-achievement.png)

### Faculty Dashboard

![Faculty Dashboard](screenshots/faculty-dashboard.png)

### Achievement Review

![Achievement Review](screenshots/achievement-review.png)

---

---

## 👨‍💻 Developer

**Aryan Anande**

Mini College IMS Portal

Internship Final Project

---

## 📄 License

This project was developed for educational and internship evaluation purposes.