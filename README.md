# HR Management System

A comprehensive **Human Resources Management System** built with **Laravel**.

The system is designed to manage core HR operations including employees, attendance, leave management, recruitment, payroll, performance, training, organization structure, and asset management.

---

## 🚀 Technologies

- **PHP 8.2+**
- **Laravel 12**
- **MySQL**
- **JavaScript**
- **Vite**
- **Tailwind CSS**
- **Bootstrap**
- **jQuery**
- **Laravel Toastr**

---

## 📦 Main Features

### 👥 Employee Management

- Employee Master
- Employee information management
- Employee lifecycle
- Employee salary
- Employee training
- Employee reviews
- Employee documents

### 🏢 Organization Management

- Branches
- Departments
- Designations
- Organization structure

### ⏰ Attendance Management

- Attendance records
- Attendance policies
- Biometric attendance
- Shifts
- Timesheets
- Attendance regularization

### 🏖️ Leave Management

- Leave types
- Leave policies
- Leave applications
- Leave balances

### 💰 Payroll Management

- Salary components
- Payroll runs
- Payroll details
- Payslips
- Pay stubs

### 🎯 Performance Management

- Performance indicators
- Indicator categories
- Goals
- Goal types
- Review cycles
- Employee reviews

### 👨‍💼 Recruitment

- Candidates
- Job postings
- Job categories
- Job locations
- Job types
- Candidate sources
- Candidate assessments
- Interviews
- Interview rounds
- Interview types
- Interview feedback

### 🎓 Training

- Training programs
- Training sessions
- Training types
- Training assessments
- Employee training

### 📋 Other Modules

- Asset Management
- Asset Types
- Asset Maintenance
- Awards
- Complaints
- Expenses
- Holidays
- Promotions
- Resignations
- Terminations
- Transfers
- Trips
- Warnings

---

## 📚 Documentation

The project includes an integrated documentation section with module explanations and screenshots.

Available documentation sections include:

- Employee Master
- Attendance
- Leave
- Employee Lifecycle
- Organization
- Performance
- Recruitment
- Training
- Payroll
- Asset Management

The documentation routes are protected by authentication and are available through the application's `/docs` section.

---

## 📸 Screenshots

### Employee Management

![Employee Management](public/docs/img/add-employee.png)

### Attendance

![Attendance](public/docs/img/attendance-record.png)

### Payroll

![Payroll](public/docs/img/Payroll-Run.png)

### Recruitment

![Recruitment](public/docs/img/Candidate.png)

### Performance

![Performance](public/docs/img/Goal.png)

### Asset Management

![Asset Management](public/docs/img/Asset-Dashboard.png)

---

## ⚙️ Installation

### 1. Clone the Repository

```bash
git clone https://github.com/hazem20190/hr-management-system.git

cd hr-management-system
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Configure Environment

```bash
cp .env.example .env
```

Configure your database connection inside `.env`.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Install Frontend Dependencies

```bash
npm install
```

### 7. Build Frontend Assets

```bash
npm run build
```

### 8. Start the Development Server

```bash
php artisan serve
```

For frontend development:

```bash
npm run dev
```

---

## 🧪 Testing

Run the Laravel test suite using:

```bash
php artisan test
```

---

## 📁 Project Structure

```text
hr-management-system/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
│   └── docs/
├── resources/
│   └── views/
│       └── docs/
├── routes/
│   └── docs.php
├── storage/
├── tests/
├── composer.json
└── package.json
```

---

## 🔐 Authentication & Access Control

The application uses authentication to protect application features and the integrated documentation section.

---

## 👨‍💻 Developer

**Hazem Mohammed**

GitHub:
https://github.com/hazem20190

---

## 📌 Project Status

This project is actively maintained and developed as part of my practical experience in **Laravel, PHP, MySQL, and business management systems**.
