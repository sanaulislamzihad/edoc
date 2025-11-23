# Healthcare Appointment & Prescription Tracking System
## Final Project Report

---

## 1. Project Scope Description

### 1.1 Project Objectives

#### Primary Objectives:
1. **Digital Healthcare Management**: Develop a comprehensive web-based system for managing doctor appointments, patient medical records, and prescription history
2. **Patient Convenience**: Enable patients to book, reschedule, and manage appointments online without requiring physical visits to the clinic
3. **Medical Record Management**: Maintain secure and organized medical history, prescriptions, and visit summaries for continuity of care
4. **Doctor Efficiency**: Help doctors efficiently manage their schedules, appointments, and patient records
5. **Administrative Control**: Provide comprehensive admin dashboard for system management, analytics, and reporting
6. **Data Security**: Implement secure authentication, role-based access control, and audit trails for medical records compliance

#### Secondary Objectives:
- Reduce appointment booking errors through automated overlap prevention
- Track prescription history and medication management for better patient care
- Generate analytical reports for healthcare insights and decision-making
- Maintain regulatory compliance through comprehensive audit trails and access logging

---

### 1.2 Project Functionalities

#### A. User Authentication & Privacy
- **Multi-role Login System**: Separate login for patients, doctors, and admins
- **User Registration**: Patient self-registration and admin-controlled doctor registration
- **Password Security**: Secure password hashing using bcrypt algorithm
- **Password Reset**: Complete forgot password and reset functionality with token-based system
- **Session Management**: Secure session handling with timeout and validation
- **Role-Based Access Control**: Different access levels and permissions for each user type
- **Access Logging**: Track who accessed which medical records and when

#### B. Patient & Doctor Management
- **Patient Profiles**: Complete patient information including personal details (name, email, address, NIC, DOB, phone)
- **Medical History Management**: Add, view, and track patient medical conditions with diagnosis dates and status
- **Allergies Recording**: Store and manage patient allergies (multivalued attribute)
- **Primary Doctor Assignment**: Assign and track primary care physicians for patients
- **Doctor Profiles**: Professional information including specialization, availability, and location
- **Specialization Management**: Link doctors to medical specialties from comprehensive specialty list
- **Doctor Search**: Search doctors by name, email, specialization, location, and availability
- **Patient Search**: Search patients by name, email, or other criteria

#### C. Appointment Scheduling & Reminders
- **Schedule Creation**: Doctors and admins can create available time slots with capacity limits
- **Appointment Booking**: Patients can book appointments from available schedules
- **Appointment Rescheduling**: Patients can reschedule existing appointments to different time slots
- **Appointment Cancellation**: Cancel appointments with proper status tracking
- **Overlap Prevention**: Automated validation to prevent double-booking and ensure schedule capacity
- **Appointment Status Tracking**: Track status (pending, confirmed, completed, cancelled, rescheduled)
- **Appointment History**: Maintain complete appointment records with dates and details
- **Appointment Notes**: Store additional notes and information for each appointment

#### D. Prescriptions & Medical Records
- **Prescription Creation**: Doctors create prescriptions linked to appointments
- **Medicine Database**: Comprehensive medicine catalog with brand names, generic names, dosage forms, and strengths
- **Multiple Medicines per Prescription**: Support for prescribing multiple medicines in a single prescription
- **Dosage Tracking**: Record dosage, frequency, and duration for each medicine
- **Follow-up Instructions**: Store follow-up dates and special instructions
- **Prescription History**: View all prescriptions for both patients and doctors
- **Visit Summaries**: Create detailed visit summaries after appointments including:
  - Chief complaint
  - Examination findings
  - Diagnosis
  - Treatment plan
  - Additional notes
- **Medical Record Access**: Secure access to medical records with proper authorization
- **Export Capability**: Structure supports exportable medical summaries (implementation ready)

#### E. Reports, Analytics & Logging
- **Doctor Workload Reports**: Analyze appointment distribution and workload per doctor
- **Patient Visit Frequency**: Track how often patients visit and identify patterns
- **Prescription Statistics**: Analyze most prescribed medicines and prescription trends
- **Diagnosis Analytics**: Track common diagnoses and disease patterns
- **System Statistics**: Overview of total patients, doctors, appointments, and prescriptions
- **Audit Trail**: Complete logging of all record access and modifications
- **Access Logs**: Track who accessed which records, when, and for what purpose

---

## 2. Entity-Relationship Diagram (ERD) Concepts

### 2.1 Entities

#### Strong Entities (8):
1. **Patient** - Independent entity with primary key `pid`
2. **Doctor** - Independent entity with primary key `docid`
3. **Admin** - Independent entity with primary key `aemail`
4. **Schedule** - Independent entity with primary key `scheduleid`
5. **Specialties** - Independent entity with primary key `id`
6. **Medicines** - Independent entity with primary key `medicine_id`
7. **Prescriptions** - Independent entity with primary key `prescription_id`
8. **Diagnoses** - Independent entity with primary key `diagnosis_id`

#### Weak Entities (6):
1. **Appointment** - Depends on Patient and Schedule (weak entity)
2. **Prescription_Medicines** - Depends on Prescriptions and Medicines (weak entity, implements M:N)
3. **Medical_History** - Depends on Patient (weak entity)
4. **Visit_Summaries** - Depends on Appointment (weak entity)
5. **Record_Access_Log** - Depends on various record types (weak entity, polymorphic)
6. **Audit_Trail** - Depends on various tables (weak entity, polymorphic)

### 2.2 Relationships

#### One-to-One (1:1) - 2 relationships:
1. **Appointment → Prescription**: One appointment can generate one prescription
2. **Appointment → Visit_Summary**: One appointment can have one visit summary

#### One-to-Many (1:N) / Many-to-One (N:1) - 8 relationships:
1. **Doctor → Schedule**: One doctor creates many schedules
2. **Schedule → Appointment**: One schedule has many appointments
3. **Patient → Appointment**: One patient books many appointments
4. **Patient → Medical_History**: One patient has many medical history records
5. **Patient → Prescriptions**: One patient has many prescriptions
6. **Doctor → Prescriptions**: One doctor creates many prescriptions
7. **Specialties → Doctor**: Many doctors have one specialty
8. **Doctor → Patient (Primary)**: Many patients have one primary doctor

#### Many-to-Many (M:N) - 1 relationship:
1. **Prescriptions ↔ Medicines**: Many prescriptions contain many medicines
   - Implemented through Prescription_Medicines junction table

### 2.3 Generalization/Specialization

**WebUser Generalization:**
- **Superclass**: WebUser (email, usertype)
- **Subclasses**: 
  - Patient (usertype='p')
  - Doctor (usertype='d')
  - Admin (usertype='a')
- **Discriminator**: usertype field
- **Implementation**: WebUser table with separate tables for each subclass

### 2.4 Role

**Doctor Roles:**
- **Treating Physician**: Doctor's role in Appointment relationship
- **Prescriber**: Doctor's role in Prescription relationship

**Patient Roles:**
- **Appointment Holder**: Patient's role in Appointment relationship
- **Recipient**: Patient's role in Prescription relationship

### 2.5 Ternary Relationship

**APPOINTMENT_BOOKING (Patient, Schedule, Date) → Appointment**
- A Patient books an Appointment
- For a specific Schedule (which belongs to a Doctor)
- On a specific Date
- This ternary relationship creates a unique appointment record combining all three entities
- Uniqueness: Combination of (pid, scheduleid, appodate) should be unique

### 2.6 Attributes

#### Composite Attributes:
1. **Patient Name**: Can be decomposed into first_name and last_name (stored as single field `pname`)
2. **Patient Address**: Can be decomposed into street, city, state, zip (stored as single field `paddress`)
3. **Medicine Name**: Composed of brand_name (`medicine_name`) and generic_name

#### Multivalued Attributes:
1. **Patient Allergies**: Can contain multiple allergy values (e.g., "Penicillin, Peanuts, Latex")
   - Stored in TEXT field `allergies`
2. **Prescription Medicines**: One prescription can have multiple medicines
   - Properly implemented through Prescription_Medicines table (M:N relationship)

#### Derived Attributes:
1. **Patient Age**: Derived from `pdob` (date of birth)
   - Formula: YEAR(CURDATE()) - YEAR(pdob)
2. **Appointment Count per Doctor**: Derived from Appointment and Schedule tables
   - Formula: COUNT(Appointment) WHERE doctor_id
3. **Available Slots**: Derived from Schedule capacity and booked appointments
   - Formula: Schedule.nop - COUNT(Appointment WHERE scheduleid AND status != 'cancelled')
4. **Prescription Count per Patient**: Derived from Prescriptions table
   - Formula: COUNT(Prescriptions) WHERE patient_id

---

## 3. Entity-Relationship Diagram (ERD)

### 3.1 ERD Structure

```
                    ┌─────────────┐
                    │   WebUser   │ (Generalization)
                    │  (Strong)   │
                    └──────┬──────┘
                           │
        ┌──────────────────┼──────────────────┐
        │                  │                  │
   ┌────▼────┐      ┌─────▼─────┐      ┌────▼────┐
   │ Patient │      │  Doctor   │      │  Admin  │
   │(Strong) │      │ (Strong)  │      │(Strong) │
   └────┬────┘      └─────┬─────┘      └─────────┘
        │                  │
        │ 1                │ 1
        │                  │
        │ N                │ N
   ┌────▼──────────┐  ┌────▼──────────┐
   │  Appointment │  │   Schedule    │
   │   (Weak)     │  │   (Strong)    │
   └────┬─────────┘  └──────┬───────┘
        │                    │
        │ 1                  │ 1
        │                    │
        │ N                  │ N
   ┌────▼──────────┐  ┌─────▼──────┐
   │ Prescriptions │  │ Specialties │
   │  (Strong)     │  │  (Strong)  │
   └────┬──────────┘  └────────────┘
        │
        │ M
        │
        │ N
   ┌────▼──────────────┐
   │Prescription_      │
   │Medicines (Weak)   │
   └────┬──────────────┘
        │
        │ N
        │
        │ 1
   ┌────▼────────┐
   │  Medicines  │
   │  (Strong)   │
   └─────────────┘

   ┌─────────────┐
   │   Patient   │
   │  (Strong)   │
   └──────┬──────┘
          │ 1
          │
          │ N
   ┌──────▼──────────┐
   │ Medical_History│
   │    (Weak)      │
   └────────────────┘

   ┌─────────────┐
   │ Appointment │
   │   (Weak)    │
   └──────┬──────┘
          │ 1
          │
          │ 1
   ┌──────▼──────────┐
   │ Visit_Summaries │
   │     (Weak)      │
   └─────────────────┘
```

### 3.2 ERD Software Tool Recommendation
- **Draw.io** (diagrams.net)
- **Lucidchart**
- **MySQL Workbench** (for database-specific ERD)
- **dbdiagram.io**

---

## 4. Relation Schema

### 4.1 Complete Relation Schema

#### Patient (Strong Entity)
```
Patient(
    pid INT PRIMARY KEY AUTO_INCREMENT,
    pemail VARCHAR(255) UNIQUE NOT NULL,
    pname VARCHAR(255) NOT NULL,
    ppassword VARCHAR(255) NOT NULL,
    paddress VARCHAR(255),
    pnic VARCHAR(15),
    pdob DATE,
    ptel VARCHAR(15),
    allergies TEXT,                    -- Multivalued
    primary_doctor_id INT,             -- FK → Doctor(docid)
    location VARCHAR(255)
)
```

#### Doctor (Strong Entity)
```
Doctor(
    docid INT PRIMARY KEY AUTO_INCREMENT,
    docemail VARCHAR(255) UNIQUE NOT NULL,
    docname VARCHAR(255) NOT NULL,
    docpassword VARCHAR(255) NOT NULL,
    docnic VARCHAR(15),
    doctel VARCHAR(15),
    specialties INT,                   -- FK → Specialties(id)
    location VARCHAR(255),
    availability_status VARCHAR(50) DEFAULT 'available'
)
```

#### Admin (Strong Entity)
```
Admin(
    aemail VARCHAR(255) PRIMARY KEY,
    apassword VARCHAR(255) NOT NULL
)
```

#### WebUser (Generalization)
```
WebUser(
    email VARCHAR(255) PRIMARY KEY,
    usertype CHAR(1) CHECK (usertype IN ('p', 'd', 'a')) NOT NULL
)
```

#### Specialties (Strong Entity)
```
Specialties(
    id INT PRIMARY KEY,
    sname VARCHAR(50) NOT NULL
)
```

#### Schedule (Strong Entity)
```
Schedule(
    scheduleid INT PRIMARY KEY AUTO_INCREMENT,
    docid INT NOT NULL,                -- FK → Doctor(docid)
    title VARCHAR(255),
    scheduledate DATE NOT NULL,
    scheduletime TIME NOT NULL,
    nop INT                            -- Number of patients (capacity)
)
```

#### Appointment (Weak Entity)
```
Appointment(
    appoid INT PRIMARY KEY AUTO_INCREMENT,
    pid INT NOT NULL,                  -- FK → Patient(pid)
    apponum INT,
    scheduleid INT NOT NULL,            -- FK → Schedule(scheduleid)
    appodate DATE NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    reminder_sent BOOLEAN DEFAULT FALSE,
    notes TEXT
)
```

#### Prescriptions (Strong Entity)
```
Prescriptions(
    prescription_id INT PRIMARY KEY AUTO_INCREMENT,
    appointment_id INT,                -- FK → Appointment(appoid), nullable
    doctor_id INT NOT NULL,            -- FK → Doctor(docid)
    patient_id INT NOT NULL,           -- FK → Patient(pid)
    prescription_date DATE NOT NULL,
    diagnosis TEXT,
    follow_up_date DATE,
    follow_up_instructions TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
```

#### Medicines (Strong Entity)
```
Medicines(
    medicine_id INT PRIMARY KEY AUTO_INCREMENT,
    medicine_name VARCHAR(255) NOT NULL,
    generic_name VARCHAR(255),
    dosage_form VARCHAR(50),
    strength VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
```

#### Prescription_Medicines (Weak Entity - M:N)
```
Prescription_Medicines(
    id INT PRIMARY KEY AUTO_INCREMENT,
    prescription_id INT NOT NULL,      -- FK → Prescriptions(prescription_id)
    medicine_id INT NOT NULL,          -- FK → Medicines(medicine_id)
    dosage VARCHAR(100),
    frequency VARCHAR(100),
    duration VARCHAR(100),
    instructions TEXT,
    UNIQUE(prescription_id, medicine_id)  -- Optional composite unique constraint
)
```

#### Medical_History (Weak Entity)
```
Medical_History(
    history_id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,           -- FK → Patient(pid)
    condition_name VARCHAR(255) NOT NULL,
    diagnosis_date DATE NOT NULL,
    status VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
```

#### Visit_Summaries (Weak Entity)
```
Visit_Summaries(
    summary_id INT PRIMARY KEY AUTO_INCREMENT,
    appointment_id INT NOT NULL,       -- FK → Appointment(appoid)
    chief_complaint TEXT,
    examination_findings TEXT,
    diagnosis TEXT,
    treatment_plan TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
```

#### Diagnoses (Strong Entity)
```
Diagnoses(
    diagnosis_id INT PRIMARY KEY AUTO_INCREMENT,
    diagnosis_name VARCHAR(255) NOT NULL,
    icd_code VARCHAR(50),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
```

#### Record_Access_Log (Weak Entity)
```
Record_Access_Log(
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    record_type VARCHAR(50) NOT NULL,
    record_id INT NOT NULL,
    accessed_by VARCHAR(255) NOT NULL,
    access_type VARCHAR(50),
    accessed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
```

#### Audit_Trail (Weak Entity)
```
Audit_Trail(
    audit_id INT PRIMARY KEY AUTO_INCREMENT,
    table_name VARCHAR(100) NOT NULL,
    record_id INT NOT NULL,
    action VARCHAR(50) NOT NULL,       -- 'INSERT', 'UPDATE', 'DELETE'
    old_values TEXT,
    new_values TEXT,
    changed_by VARCHAR(255) NOT NULL,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
```

#### Password_Reset_Tokens (Strong Entity)
```
Password_Reset_Tokens(
    token_id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    used BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
```

### 4.2 Foreign Key Relationships

```
Patient.primary_doctor_id → Doctor.docid (ON DELETE SET NULL)
Doctor.specialties → Specialties.id
Schedule.docid → Doctor.docid (ON DELETE CASCADE)
Appointment.pid → Patient.pid (ON DELETE CASCADE)
Appointment.scheduleid → Schedule.scheduleid (ON DELETE CASCADE)
Prescriptions.appointment_id → Appointment.appoid (ON DELETE SET NULL)
Prescriptions.doctor_id → Doctor.docid (ON DELETE CASCADE)
Prescriptions.patient_id → Patient.pid (ON DELETE CASCADE)
Prescription_Medicines.prescription_id → Prescriptions.prescription_id (ON DELETE CASCADE)
Prescription_Medicines.medicine_id → Medicines.medicine_id (ON DELETE CASCADE)
Medical_History.patient_id → Patient.pid (ON DELETE CASCADE)
Visit_Summaries.appointment_id → Appointment.appoid (ON DELETE CASCADE)
```

### 4.3 ERD Concepts Summary

| Concept | Count | Examples |
|---------|-------|----------|
| **Strong Entities** | 8 | Patient, Doctor, Admin, Schedule, Specialties, Medicines, Prescriptions, Diagnoses |
| **Weak Entities** | 6 | Appointment, Prescription_Medicines, Medical_History, Visit_Summaries, Record_Access_Log, Audit_Trail |
| **One-to-One** | 2 | Appointment→Prescription, Appointment→Visit_Summary |
| **One-to-Many** | 8 | Doctor→Schedule, Schedule→Appointment, Patient→Appointment, etc. |
| **Many-to-Many** | 1 | Prescriptions↔Medicines |
| **Generalization** | 1 | WebUser (Patient, Doctor, Admin) |
| **Ternary Relationship** | 1 | Appointment (Patient, Schedule, Date) |
| **Roles** | 4 | Doctor (Treating Physician, Prescriber), Patient (Appointment Holder, Recipient) |
| **Composite Attributes** | 3 | Patient Name, Patient Address, Medicine Name |
| **Multivalued Attributes** | 2 | Patient Allergies, Prescription Medicines |
| **Derived Attributes** | 4 | Patient Age, Appointment Count, Available Slots, Prescription Count |

---

## 5. Database Implementation

### 5.1 Technology Stack
- **Database**: MySQL 5.7+
- **Backend**: PHP 7.3+
- **Frontend**: HTML, CSS, JavaScript
- **Server**: Apache (XAMPP)

### 5.2 Database Files
- `SQL_Database_edoc.sql` - Base database schema
- `database_updates.sql` - Additional tables and fields for enhanced features

### 5.3 Key Features Implemented
- ✅ All ERD concepts properly implemented
- ✅ Referential integrity maintained
- ✅ Proper normalization (3NF)
- ✅ Indexes on foreign keys
- ✅ Timestamps for audit purposes
- ✅ Secure password storage

---

## 6. Conclusion

This Healthcare Appointment & Prescription Tracking System successfully implements all required ERD concepts including strong and weak entities, all relationship types (1:1, 1:N, M:N), generalization/specialization, roles, ternary relationships, and all attribute types (composite, multivalued, derived). The system provides comprehensive functionality for managing healthcare appointments, prescriptions, and medical records while maintaining data integrity and security.

---

**Project Status**: ✅ Complete
**All ERD Concepts**: ✅ Implemented
**Database Schema**: ✅ Fully Defined
**Functionalities**: ✅ All Core Features Implemented

