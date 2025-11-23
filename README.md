# Healthcare Appointment & Prescription Tracking System
![](https://github.com/hshnudr/edoc-echanneling/blob/main/Screenshots/Screenshot%20(1).png)

[Edoc](https://github.com/HashenUdara/edoc-doctor-appointment-system/) is a comprehensive Healthcare Appointment & Prescription Tracking System made using PHP, HTML & CSS.

This system facilitates online appointment management for patients, doctors, and administrators. It includes complete prescription management, medical history tracking, visit summaries, and comprehensive analytics. The system comprises three key roles: administrator, doctor, and patient. The system admin manages doctors, schedules, and system analytics. Patients can browse doctors, book appointments, view prescriptions, and manage their medical history. Doctors can manage appointments, create prescriptions, write visit summaries, and view patient records.

## 🚀 Features

### 👤 Admin Features
- **Doctor Management**: Add, edit, and delete doctors with specialization
- **Schedule Management**: Create and manage doctor schedules with capacity limits
- **Patient Management**: View all patient details and records
- **Appointment Management**: View and manage all appointments
- **Reports & Analytics Dashboard**: 
  - Total patients, doctors, appointments, prescriptions statistics
  - Doctor workload reports (Top 10 doctors by appointments)
  - Most prescribed medicines analysis
  - Patient visit frequency tracking
  - Common diagnoses analytics
- **System Overview**: Complete system statistics and insights

### 👨‍⚕️ Doctor Features
- **Appointment Management**: View all appointments with patient details
- **Prescription Management**: 
  - Create prescriptions linked to appointments
  - Add multiple medicines per prescription
  - Set dosage, frequency, duration, and instructions
  - Track follow-up dates and instructions
  - View all prescriptions created
- **Visit Summaries**: 
  - Create detailed visit summaries after appointments
  - Record chief complaint, examination findings, diagnosis, and treatment plan
- **Patient Records**: View patient details and medical history
- **Schedule Management**: Create and manage personal schedules
- **Account Settings**: Edit profile and change password

### 👥 Patient Features
- **Online Appointment Booking**: 
  - Browse available doctors and schedules
  - Book appointments online
  - Reschedule existing appointments
  - Cancel appointments
  - View complete appointment history
- **Prescription Viewing**: 
  - View all prescriptions
  - See detailed prescription with medicines, dosage, and instructions
  - Track follow-up dates
- **Medical History Management**: 
  - Add medical conditions and history
  - Track diagnosis dates and status
  - View complete medical history
- **Allergies Management**: Record and manage allergies in profile
- **Doctor Search**: Search doctors by name, email, specialization, or location
- **Account Management**: Edit profile, manage allergies, change password, delete account

### 🔐 Security & Authentication
- **Secure Password Storage**: Bcrypt password hashing
- **Password Reset**: Complete forgot password and reset functionality
- **Role-Based Access Control**: Different permissions for patients, doctors, and admins
- **Session Management**: Secure session handling
- **Access Logging**: Track who accessed which records
- **Audit Trail**: Complete logging of all changes

### 📊 Advanced Features
- **Overlap Prevention**: Automatic validation to prevent double-booking
- **Schedule Capacity Management**: Track available slots and prevent overbooking
- **Appointment Status Tracking**: Track status (pending, confirmed, completed, cancelled, rescheduled)
- **Medical Record Security**: Secure access to medical records with proper authorization
- **Analytics & Reporting**: Comprehensive reports for healthcare insights

## 🗄️ Database Schema

### Core Tables:
- `patient` - Patient information and profiles
- `doctor` - Doctor information and specializations
- `admin` - Administrator accounts
- `webuser` - User authentication (generalization)
- `schedule` - Doctor schedules and availability
- `appointment` - Appointment records
- `specialties` - Medical specialties list

### Enhanced Tables:
- `prescriptions` - Prescription records
- `medicines` - Medicine database
- `prescription_medicines` - Many-to-many relationship (prescriptions ↔ medicines)
- `medical_history` - Patient medical history
- `visit_summaries` - Visit summaries after appointments
- `diagnoses` - Diagnosis database
- `record_access_log` - Access logging
- `audit_trail` - Audit trail for changes
- `password_reset_tokens` - Password reset tokens

## 📋 ERD Concepts Implemented

✅ **Strong Entities**: 8 entities
✅ **Weak Entities**: 6 entities
✅ **One-to-One Relationships**: 2 relationships
✅ **One-to-Many Relationships**: 8 relationships
✅ **Many-to-Many Relationships**: 1 relationship (Prescriptions ↔ Medicines)
✅ **Generalization/Specialization**: WebUser with subclasses (Patient, Doctor, Admin)
✅ **Ternary Relationship**: Appointment (Patient, Schedule, Date)
✅ **Roles**: Doctor (treating physician, prescriber), Patient (appointment holder, recipient)
✅ **Composite Attributes**: Patient Name, Patient Address, Medicine Name
✅ **Multivalued Attributes**: Patient Allergies, Prescription Medicines
✅ **Derived Attributes**: Patient Age, Appointment Count, Available Slots

## 🛠️ Technology Stack

- **Backend**: PHP 7.3+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache (XAMPP)
- **Security**: Bcrypt password hashing, Session management

## 📦 Installation

### Prerequisites:
- XAMPP (Apache + MySQL)
- PHP 7.3 or higher
- MySQL 5.7 or higher

### Setup Steps:

1. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

2. **Database Setup**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `edoc`
   - Import `SQL_Database_edoc.sql` (base database)
   - Import `database_updates.sql` (enhanced features)

3. **Project Setup**
   - Place project folder in `C:\xampp\htdocs\edoc`
   - Ensure `connection.php` has correct database credentials

4. **Access Application**
   - Open browser: `http://localhost/edoc/`
   - Login with default credentials (see below)

## 🔑 Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| **Admin** | `admin@edoc.com` | `123` |
| **Doctor** | `doctor@edoc.com` | `123` |
| **Patient** | `patient@edoc.com` | `123` |

## 📁 Project Structure

```
edoc/
├── admin/              # Admin dashboard files
│   ├── index.php      # Admin dashboard
│   ├── doctors.php    # Doctor management
│   ├── patient.php    # Patient management
│   ├── appointment.php # Appointment management
│   ├── schedule.php   # Schedule management
│   └── reports.php    # Reports & analytics
├── doctor/            # Doctor dashboard files
│   ├── index.php      # Doctor dashboard
│   ├── appointment.php # Appointment management
│   ├── prescriptions.php # Prescription management
│   ├── patient.php    # Patient records
│   ├── schedule.php   # Schedule management
│   └── visit-summary.php # Visit summary creation
├── patient/           # Patient dashboard files
│   ├── index.php      # Patient dashboard
│   ├── appointment.php # Appointment management
│   ├── prescriptions.php # Prescription viewing
│   ├── medical-history.php # Medical history
│   ├── doctors.php    # Doctor search
│   └── settings.php   # Account settings
├── includes/          # Helper files
│   └── auth-helper.php # Authentication helpers
├── css/              # Stylesheets
├── img/              # Images and icons
├── connection.php    # Database connection
├── login.php         # Login page
├── signup.php        # Patient registration
├── forgot-password.php # Password reset
├── reset-password.php # Password reset form
└── SQL_Database_edoc.sql # Base database
```

## 🎯 Key Functionalities

### Appointment System
- ✅ Online booking with real-time availability
- ✅ Reschedule appointments
- ✅ Cancel appointments
- ✅ Overlap prevention
- ✅ Status tracking
- ✅ Complete appointment history

### Prescription System
- ✅ Create prescriptions with multiple medicines
- ✅ Medicine database with details
- ✅ Dosage, frequency, duration tracking
- ✅ Follow-up instructions
- ✅ Prescription history for patients and doctors

### Medical Records
- ✅ Medical history management
- ✅ Visit summaries
- ✅ Allergies tracking
- ✅ Secure record access
- ✅ Audit trails

### Analytics & Reports
- ✅ Doctor workload analysis
- ✅ Patient visit frequency
- ✅ Prescription statistics
- ✅ Diagnosis analytics
- ✅ System-wide statistics

## 🔒 Security Features

- ✅ Secure password hashing (bcrypt)
- ✅ Password reset functionality
- ✅ Role-based access control
- ✅ Session management
- ✅ Access logging
- ✅ Audit trails
- ✅ SQL injection prevention (prepared statements)

## 📝 Documentation

- **PROJECT_SCOPE_AND_ERD.md** - Complete project scope and ERD description
- **RELATION_SCHEMA_DETAILED.md** - Detailed database schema
- **ERD_VISUAL_DESCRIPTION.md** - Visual ERD structure
- **PROJECT_REPORT.md** - Complete project report
- **FINAL_PROJECT_SUBMISSION.md** - Final submission document
- **PRESCRIPTION_GUIDE.md** - How to create prescriptions
- **SETUP_INSTRUCTIONS.md** - Database setup guide

## 🐛 Troubleshooting

### Database Connection Error
- Check MySQL is running in XAMPP
- Verify database name is `edoc`
- Check credentials in `connection.php`

### Password Reset Not Working
- Ensure `password_reset_tokens` table exists
- Check email configuration (currently shows token - configure SMTP for production)

### Prescription Button Not Showing
- Verify appointment exists
- Check doctor is logged in
- Refresh the page

### Medicine Dropdown Empty
- Run `database_updates.sql` to add sample medicines
- Check `medicines` table has data

## 📸 Screenshots

| Admin Dashboard | Doctor Dashboard | Patient Dashboard |
|----------------|------------------|-------------------|
| ![](https://github.com/hshnudr/edoc-echanneling/blob/main/Screenshots/Screenshot%20(3).png) | ![](https://github.com/hshnudr/edoc-echanneling/blob/main/Screenshots/Screenshot%20(9).png) | ![](https://github.com/hshnudr/edoc-echanneling/blob/main/Screenshots/Screenshot%20(6).png) |

## 🚧 Future Enhancements

- Email/SMS notifications for appointments
- PDF export for prescriptions and medical summaries
- Advanced search and filtering
- Mobile app integration
- Telemedicine features
- Payment integration

## 📄 License

This project is open source and available for educational purposes.

## 👨‍💻 Development

**Original Project**: [HashenUdara/edoc-doctor-appointment-system](https://github.com/HashenUdara/edoc-doctor-appointment-system/)

**Enhanced Version**: Complete Healthcare Appointment & Prescription Tracking System with all ERD concepts implemented.

## 📊 System Requirements

- **Apache Version**: 2.4.39+
- **PHP Version**: 7.3.5+
- **MySQL Version**: 5.7.26+
- **Server Software**: Apache/2.4.39 (Win64) PHP/7.3.5

---

**Project Status**: ✅ Complete
**All Features**: ✅ Implemented
**ERD Concepts**: ✅ All Covered
