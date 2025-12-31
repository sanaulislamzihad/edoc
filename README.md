# eDoc - Healthcare Appointment & Prescription Management System

A comprehensive web-based healthcare management system for managing appointments, prescriptions, patient records, and doctor schedules.

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [Database Schema](#database-schema)
- [Database Relations](#database-relations)
- [ERD Diagram](#erd-diagram)
- [Installation](#installation)
- [Screenshots](#screenshots)
- [User Roles](#user-roles)

## 🎯 Overview

eDoc is a healthcare management system that facilitates:
- Patient appointment booking and management
- Doctor schedule management
- Prescription creation and tracking
- Medical history management
- Visit summaries and reports
- Multi-user role-based access (Admin, Doctor, Patient)

## ✨ Features

### Admin Features
- Dashboard with statistics
- Doctor management (Add, Edit, Delete)
- Patient management
- Schedule management
- Appointment oversight
- Reports and analytics

### Doctor Features
- Dashboard with personal statistics
- Appointment management
- Patient management
- Prescription creation and management
- Schedule management
- Visit summary creation

### Patient Features
- Dashboard
- Doctor search and booking
- Appointment booking and management
- Prescription viewing
- Medical history tracking
- Profile management

## 🛠 Technology Stack

- **Frontend**: HTML5, CSS3, Bootstrap 5.3.2, JavaScript
- **Backend**: PHP
- **Database**: MySQL
- **Server**: XAMPP (Apache, MySQL, PHP)
- **Icons**: Bootstrap Icons

## 📊 Database Schema

### Database Name: `edoc`

### Tables Overview

#### 1. **admin**
Stores administrator credentials.

| Column | Type | Constraints | Description |
|-------|------|-------------|-------------|
| aemail | VARCHAR(255) | PRIMARY KEY, NOT NULL | Admin email address |
| apassword | VARCHAR(255) | DEFAULT NULL | Admin password |

#### 2. **patient**
Stores patient information and medical details.

| Column | Type | Constraints | Description |
|-------|------|-------------|-------------|
| pid | INT(11) | PRIMARY KEY, AUTO_INCREMENT | Patient ID |
| pemail | VARCHAR(255) | DEFAULT NULL | Patient email |
| pname | VARCHAR(255) | DEFAULT NULL | Patient name |
| ppassword | VARCHAR(255) | DEFAULT NULL | Patient password |
| paddress | VARCHAR(255) | DEFAULT NULL | Patient address |
| pnic | VARCHAR(15) | DEFAULT NULL | Patient NIC number |
| pdob | DATE | DEFAULT NULL | Date of birth |
| ptel | VARCHAR(15) | DEFAULT NULL | Telephone number |
| allergies | TEXT | - | Patient allergies |
| primary_doctor_id | INT | - | Primary doctor reference |
| location | VARCHAR(255) | - | Patient location |

#### 3. **doctor**
Stores doctor information and specialization.

| Column | Type | Constraints | Description |
|-------|------|-------------|-------------|
| docid | INT(11) | PRIMARY KEY, AUTO_INCREMENT | Doctor ID |
| docemail | VARCHAR(255) | DEFAULT NULL | Doctor email |
| docname | VARCHAR(255) | DEFAULT NULL | Doctor name |
| docpassword | VARCHAR(255) | DEFAULT NULL | Doctor password |
| docnic | VARCHAR(15) | DEFAULT NULL | Doctor NIC number |
| doctel | VARCHAR(15) | DEFAULT NULL | Telephone number |
| specialties | INT(2) | KEY | Specialty ID (FK to specialties) |
| location | VARCHAR(255) | - | Doctor location |
| availability_status | VARCHAR(50) | DEFAULT 'available' | Availability status |

#### 4. **schedule**
Stores doctor's schedule sessions.

| Column | Type | Constraints | Description |
|-------|------|-------------|-------------|
| scheduleid | INT(11) | PRIMARY KEY, AUTO_INCREMENT | Schedule ID |
| docid | VARCHAR(255) | KEY | Doctor ID (FK to doctor) |
| title | VARCHAR(255) | DEFAULT NULL | Session title |
| scheduledate | DATE | DEFAULT NULL | Schedule date |
| scheduletime | TIME | DEFAULT NULL | Schedule time |
| nop | INT(4) | DEFAULT NULL | Number of patients |

#### 5. **appointment**
Stores patient appointments.

| Column | Type | Constraints | Description |
|-------|------|-------------|-------------|
| appoid | INT(11) | PRIMARY KEY, AUTO_INCREMENT | Appointment ID |
| pid | INT(10) | KEY | Patient ID (FK to patient) |
| apponum | INT(3) | DEFAULT NULL | Appointment number |
| scheduleid | INT(10) | KEY | Schedule ID (FK to schedule) |
| appodate | DATE | DEFAULT NULL | Appointment date |
| status | VARCHAR(50) | DEFAULT 'pending' | Appointment status |
| reminder_sent | BOOLEAN | DEFAULT FALSE | Reminder sent flag |
| notes | TEXT | - | Appointment notes |

#### 6. **specialties**
Stores medical specialties list.

| Column | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | INT(2) | PRIMARY KEY | Specialty ID |
| sname | VARCHAR(50) | DEFAULT NULL | Specialty name |

#### 7. **webuser**
Stores user authentication information.

| Column | Type | Constraints | Description |
|-------|------|-------------|-------------|
| email | VARCHAR(255) | PRIMARY KEY, NOT NULL | User email |
| usertype | CHAR(1) | DEFAULT NULL | User type (a=admin, d=doctor, p=patient) |

#### 8. **prescriptions**
Stores prescription records.

| Column | Type | Constraints | Description |
|-------|------|-------------|-------------|
| prescription_id | INT | PRIMARY KEY, AUTO_INCREMENT | Prescription ID |
| appointment_id | INT | - | Appointment ID (FK to appointment) |
| doctor_id | INT | - | Doctor ID (FK to doctor) |
| patient_id | INT | - | Patient ID (FK to patient) |
| prescription_date | DATE | - | Prescription date |
| diagnosis | TEXT | - | Diagnosis details |
| follow_up_date | DATE | - | Follow-up date |
| follow_up_instructions | TEXT | - | Follow-up instructions |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation timestamp |

#### 9. **medicines**
Stores medicine master data.

| Column | Type | Constraints | Description |
|-------|------|-------------|-------------|
| medicine_id | INT | PRIMARY KEY, AUTO_INCREMENT | Medicine ID |
| medicine_name | VARCHAR(255) | - | Medicine name |
| generic_name | VARCHAR(255) | - | Generic name |
| dosage_form | VARCHAR(50) | - | Dosage form |
| strength | VARCHAR(50) | - | Medicine strength |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation timestamp |

#### 10. **prescription_medicines**
Junction table for prescription-medicine relationship (Many-to-Many).

| Column | Type | Constraints | Description |
|-------|------|-------------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | Record ID |
| prescription_id | INT | - | Prescription ID (FK to prescriptions) |
| medicine_id | INT | - | Medicine ID (FK to medicines) |
| dosage | VARCHAR(100) | - | Dosage information |
| frequency | VARCHAR(100) | - | Frequency of intake |
| duration | VARCHAR(100) | - | Duration of medication |
| instructions | TEXT | - | Special instructions |

#### 11. **medical_history**
Stores patient medical history.

| Column | Type | Constraints | Description |
|-------|------|-------------|-------------|
| history_id | INT | PRIMARY KEY, AUTO_INCREMENT | History ID |
| patient_id | INT | - | Patient ID (FK to patient) |
| condition_name | VARCHAR(255) | - | Condition name |
| diagnosis_date | DATE | - | Diagnosis date |
| status | VARCHAR(50) | - | Condition status |
| notes | TEXT | - | Additional notes |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation timestamp |

#### 12. **visit_summaries**
Stores visit summary details.

| Column | Type | Constraints | Description |
|-------|------|-------------|-------------|
| summary_id | INT | PRIMARY KEY, AUTO_INCREMENT | Summary ID |
| appointment_id | INT | FOREIGN KEY | Appointment ID (FK to appointment) |
| chief_complaint | TEXT | - | Chief complaint |
| examination_findings | TEXT | - | Examination findings |
| diagnosis | TEXT | - | Diagnosis |
| treatment_plan | TEXT | - | Treatment plan |
| notes | TEXT | - | Additional notes |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation timestamp |

#### 13. **password_reset_tokens**
Stores password reset tokens.

| Column | Type | Constraints | Description |
|-------|------|-------------|-------------|
| token_id | INT | PRIMARY KEY, AUTO_INCREMENT | Token ID |
| email | VARCHAR(255) | - | User email |
| token | VARCHAR(255) | - | Reset token |
| expires_at | TIMESTAMP | - | Expiration time |
| used | BOOLEAN | DEFAULT FALSE | Token used flag |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation timestamp |

## 🔗 Database Relations

### Primary Relationships

1. **doctor ↔ specialties**
   - `doctor.specialties` → `specialties.id` (Many-to-One)
   - One doctor has one specialty
   - One specialty can have many doctors

2. **doctor ↔ schedule**
   - `schedule.docid` → `doctor.docid` (One-to-Many)
   - One doctor can have many schedules
   - One schedule belongs to one doctor

3. **schedule ↔ appointment**
   - `appointment.scheduleid` → `schedule.scheduleid` (One-to-Many)
   - One schedule can have many appointments
   - One appointment belongs to one schedule

4. **patient ↔ appointment**
   - `appointment.pid` → `patient.pid` (One-to-Many)
   - One patient can have many appointments
   - One appointment belongs to one patient

5. **appointment ↔ prescriptions**
   - `prescriptions.appointment_id` → `appointment.appoid` (One-to-One/Many)
   - One appointment can have one or more prescriptions
   - One prescription belongs to one appointment

6. **doctor ↔ prescriptions**
   - `prescriptions.doctor_id` → `doctor.docid` (One-to-Many)
   - One doctor can create many prescriptions
   - One prescription belongs to one doctor

7. **patient ↔ prescriptions**
   - `prescriptions.patient_id` → `patient.pid` (One-to-Many)
   - One patient can have many prescriptions
   - One prescription belongs to one patient

8. **prescriptions ↔ medicines** (Many-to-Many)
   - `prescription_medicines.prescription_id` → `prescriptions.prescription_id`
   - `prescription_medicines.medicine_id` → `medicines.medicine_id`
   - One prescription can have many medicines
   - One medicine can be in many prescriptions

9. **patient ↔ medical_history**
   - `medical_history.patient_id` → `patient.pid` (One-to-Many)
   - One patient can have many medical history records
   - One medical history record belongs to one patient

10. **appointment ↔ visit_summaries**
    - `visit_summaries.appointment_id` → `appointment.appoid` (One-to-One)
    - One appointment can have one visit summary
    - One visit summary belongs to one appointment
    - **CASCADE DELETE**: If appointment is deleted, visit summary is deleted

11. **patient ↔ doctor** (Primary Doctor)
    - `patient.primary_doctor_id` → `doctor.docid` (Many-to-One)
    - One patient can have one primary doctor
    - One doctor can be primary doctor for many patients

### Relationship Diagram Summary

```
admin (standalone)
    ↓
webuser (authentication)
    ↓
┌─────────────┐
│   patient   │
└──────┬──────┘
       │
       ├──→ appointment ←──┐
       │                    │
       ├──→ prescriptions ←─┤──→ doctor
       │                    │      │
       └──→ medical_history │      ├──→ schedule
                            │      │      │
                            │      └──→ appointment
                            │
                            └──→ visit_summaries
                            
prescriptions ──→ prescription_medicines ──→ medicines
```

## 📐 ERD Diagram

![ERD Diagram](screenshots/erd.png)

*Entity Relationship Diagram showing all tables and their relationships*

## 🚀 Installation

### Prerequisites
- XAMPP (PHP 7.4+ and MySQL 5.7+)
- Web browser (Chrome, Firefox, Edge)

### Setup Steps

1. **Clone/Download the project**
   ```bash
   # Place the project in XAMPP htdocs folder
   C:\xampp\htdocs\edoc_final
   ```

2. **Start XAMPP Services**
   - Start Apache
   - Start MySQL

3. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import the SQL file: `edoc_complete_database.sql`
   - Or run the SQL commands manually

4. **Configure Database Connection**
   - Edit `connection.php` if needed:
   ```php
   $servername = "localhost";
   $username = "root";
   $password = "";
   $dbname = "edoc";
   ```

5. **Access the Application**
   - Open browser: `http://localhost/edoc_final/`
   - Or: `http://localhost/edoc_final/login.php`

### Default Login Credentials

**Admin:**
- Email: `admin@edoc.com`
- Password: `123`

**Doctor:**
- Email: `doctor@edoc.com`
- Password: `123`

**Patient:**
- Email: `patient@edoc.com`
- Password: `123`

## 📸 Screenshots

### Front Page
![Front Page](screenshots/frontpage.png)
*Landing page of the eDoc system*

### Login Page
![Login Page](screenshots/login_page.png)
*User login interface with role selection*

### Create Account Page
![Create Account](screenshots/create_acccount_page.png)
*Patient registration page*

### Admin Dashboard
![Admin Dashboard](screenshots/admin.png)
*Admin dashboard with statistics and management options*

### Doctor Dashboard
![Doctor Dashboard](screenshots/doctor.png)
*Doctor dashboard with personal statistics and quick access*

### Patient Dashboard
![Patient Dashboard](screenshots/pateint.png)
*Patient dashboard with appointments and prescriptions*

### ERD Diagram
![ERD](screenshots/erd.png)
*Database Entity Relationship Diagram*

## 👥 User Roles

### Admin (usertype: 'a')
- Full system access
- Manage doctors, patients, schedules
- View all appointments and reports
- System configuration

### Doctor (usertype: 'd')
- Manage own appointments
- Create prescriptions
- View own patients
- Manage schedule
- Create visit summaries

### Patient (usertype: 'p')
- Book appointments
- View prescriptions
- View medical history
- Manage profile
- View doctor schedules

## 📝 Notes

- All passwords are stored in plain text (for development only)
- Session-based authentication is used
- Timezone is set to 'Asia/Dhaka'
- Bootstrap 5.3.2 is used for responsive design
- Icons are from Bootstrap Icons library

## 🔒 Security Considerations

⚠️ **Note**: This is a development version. For production:
- Implement password hashing (bcrypt/argon2)
- Add CSRF protection
- Implement SQL injection prevention (use prepared statements)
- Add input validation and sanitization
- Implement proper session management
- Add HTTPS/SSL certificates
- Regular security audits

## 📄 License

This project is for educational purposes.

## 👨‍💻 Development

Developed using:
- PHP for backend logic
- MySQL for database management
- Bootstrap for responsive UI
- Vanilla JavaScript for client-side interactions

---

**Version**: 1.0  
**Last Updated**: 2025

