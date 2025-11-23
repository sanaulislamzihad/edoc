# Healthcare Appointment & Prescription Tracking System
## Project Scope Description & ERD Documentation

---

## 1. Project Objectives

### Primary Objectives:
1. **Digital Healthcare Management**: Create a comprehensive web-based system for managing doctor appointments, patient records, and prescriptions
2. **Patient Convenience**: Enable patients to book, reschedule, and manage appointments online without physical visits
3. **Medical Record Management**: Maintain secure and organized medical history, prescriptions, and visit summaries
4. **Doctor Efficiency**: Help doctors manage schedules, appointments, and patient records efficiently
5. **Administrative Control**: Provide admin dashboard for system management, analytics, and reporting
6. **Data Security**: Implement secure authentication, access control, and audit trails for medical records

### Secondary Objectives:
- Reduce appointment booking errors through overlap prevention
- Track prescription history and medication management
- Generate analytical reports for healthcare insights
- Maintain compliance through audit trails and access logging

---

## 2. Project Functionalities

### 2.1 User Authentication & Access Control
- **Patient Registration**: Self-registration with personal and medical information
- **Doctor Registration**: Admin-controlled doctor account creation
- **Admin Access**: System administrator account management
- **Login/Logout**: Secure session-based authentication
- **Password Management**: Password hashing, reset functionality
- **Role-Based Access**: Different access levels for patients, doctors, and admins

### 2.2 Patient Management
- **Patient Profile**: Personal information (name, email, address, NIC, DOB, phone)
- **Medical History**: Record and track medical conditions, diagnosis dates, status
- **Allergies Management**: Store and manage patient allergies
- **Primary Doctor Assignment**: Assign primary care physicians
- **Patient Search**: Search patients by name, email, or other criteria

### 2.3 Doctor Management
- **Doctor Profile**: Professional information (name, email, NIC, phone, specialization)
- **Specialization Management**: Link doctors to medical specialties
- **Availability Management**: Track doctor availability status
- **Location Tracking**: Store doctor location information
- **Doctor Search**: Search by name, email, specialization, or location

### 2.4 Appointment Scheduling
- **Schedule Creation**: Doctors/admins create available time slots
- **Appointment Booking**: Patients book appointments from available schedules
- **Appointment Rescheduling**: Patients can reschedule existing appointments
- **Appointment Cancellation**: Cancel appointments with proper status tracking
- **Overlap Prevention**: Prevent double-booking and ensure schedule capacity
- **Appointment Status**: Track status (pending, confirmed, completed, cancelled, rescheduled)
- **Appointment History**: Maintain complete appointment records

### 2.5 Prescription Management
- **Prescription Creation**: Doctors create prescriptions linked to appointments
- **Medicine Database**: Maintain catalog of medicines with details
- **Multiple Medicines**: Support multiple medicines per prescription
- **Dosage Tracking**: Record dosage, frequency, duration for each medicine
- **Prescription History**: View all prescriptions for patients and doctors
- **Follow-up Management**: Track follow-up dates and instructions

### 2.6 Medical Records
- **Visit Summaries**: Create detailed visit summaries after appointments
- **Chief Complaint**: Record patient's main complaint
- **Examination Findings**: Document physical examination results
- **Diagnosis Tracking**: Record diagnoses for each visit
- **Treatment Plans**: Document treatment plans and recommendations
- **Medical History**: Long-term medical condition tracking

### 2.7 Reports & Analytics
- **Doctor Workload Reports**: Analyze appointment distribution per doctor
- **Patient Visit Frequency**: Track how often patients visit
- **Prescription Statistics**: Most prescribed medicines analysis
- **Diagnosis Analytics**: Common diagnoses tracking
- **System Statistics**: Total patients, doctors, appointments, prescriptions

### 2.8 Audit & Security
- **Access Logging**: Track who accessed which medical records
- **Audit Trail**: Log all changes to records (create, update, delete)
- **Record Access Control**: Control who can view/edit medical records
- **Session Management**: Secure session handling

---

## 3. Entity-Relationship Diagram (ERD) Concepts

### 3.1 Entities

#### Strong Entities:
1. **Patient** (pid as primary key)
2. **Doctor** (docid as primary key)
3. **Admin** (aemail as primary key)
4. **Schedule** (scheduleid as primary key)
5. **Specialties** (id as primary key)
6. **Medicines** (medicine_id as primary key)
7. **Prescriptions** (prescription_id as primary key)
8. **Diagnoses** (diagnosis_id as primary key)

#### Weak Entities:
1. **Appointment** (appoid as primary key, depends on Schedule and Patient)
2. **Prescription_Medicines** (id as primary key, depends on Prescriptions and Medicines)
3. **Medical_History** (history_id as primary key, depends on Patient)
4. **Visit_Summaries** (summary_id as primary key, depends on Appointment)
5. **Record_Access_Log** (log_id as primary key, depends on various record types)
6. **Audit_Trail** (audit_id as primary key, depends on various tables)

### 3.2 Relationships

#### One-to-One (1:1):
- **Admin ↔ Admin Account**: One admin has one account (aemail)

#### One-to-Many (1:N) / Many-to-One (N:1):
- **Doctor → Schedule**: One doctor can have many schedules
- **Schedule → Appointment**: One schedule can have many appointments
- **Patient → Appointment**: One patient can have many appointments
- **Patient → Medical_History**: One patient can have many medical history records
- **Patient → Prescriptions**: One patient can have many prescriptions
- **Doctor → Prescriptions**: One doctor can create many prescriptions
- **Appointment → Prescriptions**: One appointment can have one prescription
- **Appointment → Visit_Summaries**: One appointment can have one visit summary
- **Doctor → Specialties**: Many doctors can have one specialty (specialization)
- **Patient → Doctor**: Many patients can have one primary doctor (primary_doctor_id)

#### Many-to-Many (M:N):
- **Prescriptions ↔ Medicines**: Many prescriptions can have many medicines (through Prescription_Medicines)

### 3.3 Generalization/Specialization:
- **User Generalization**: 
  - Superclass: WebUser (email, usertype)
  - Subclasses: Patient, Doctor, Admin
  - Discriminator: usertype ('p', 'd', 'a')

### 3.4 Role:
- **Doctor Role in Appointment**: Doctor acts as "treating physician" in appointments
- **Patient Role in Appointment**: Patient acts as "appointment holder"
- **Doctor Role in Prescription**: Doctor acts as "prescriber"

### 3.5 Ternary Relationship:
- **Appointment-Schedule-Patient-Doctor**: 
  - An Appointment involves a Patient, a Schedule (which belongs to a Doctor), and occurs on a specific date
  - This creates a ternary relationship: (Patient, Schedule, Date) → Appointment

### 3.6 Attributes

#### Composite Attributes:
- **Patient Address**: Can be broken down into street, city, state (stored as single field in current implementation)
- **Patient Name**: Can be composite (first name, last name) - stored as single field
- **Medicine Name**: Generic name + Brand name (stored separately as medicine_name and generic_name)

#### Multivalued Attributes:
- **Patient Allergies**: Multiple allergies can be stored (stored as TEXT field, can contain multiple values)
- **Prescription Medicines**: One prescription can have multiple medicines (handled through Prescription_Medicines table)

#### Derived Attributes:
- **Appointment Count per Doctor**: Can be calculated from Appointment and Schedule tables
- **Prescription Count per Patient**: Can be calculated from Prescriptions table
- **Schedule Availability**: Calculated as (nop - booked_count)
- **Patient Age**: Can be derived from pdob (date of birth)

---

## 4. Relation Schema

### 4.1 Base Tables

#### Patient (Strong Entity)
```
Patient(pid, pemail, pname, ppassword, paddress, pnic, pdob, ptel, allergies, primary_doctor_id, location)
PK: pid
FK: primary_doctor_id → Doctor(docid)
```

#### Doctor (Strong Entity)
```
Doctor(docid, docemail, docname, docpassword, docnic, doctel, specialties, location, availability_status)
PK: docid
FK: specialties → Specialties(id)
```

#### Admin (Strong Entity)
```
Admin(aemail, apassword)
PK: aemail
```

#### WebUser (Generalization)
```
WebUser(email, usertype)
PK: email
```

#### Specialties (Strong Entity)
```
Specialties(id, sname)
PK: id
```

#### Schedule (Strong Entity)
```
Schedule(scheduleid, docid, title, scheduledate, scheduletime, nop)
PK: scheduleid
FK: docid → Doctor(docid)
```

#### Appointment (Weak Entity - depends on Schedule and Patient)
```
Appointment(appoid, pid, apponum, scheduleid, appodate, status, reminder_sent, notes)
PK: appoid
FK: pid → Patient(pid)
FK: scheduleid → Schedule(scheduleid)
```

#### Medicines (Strong Entity)
```
Medicines(medicine_id, medicine_name, generic_name, dosage_form, strength, created_at)
PK: medicine_id
```

#### Prescriptions (Strong Entity)
```
Prescriptions(prescription_id, appointment_id, doctor_id, patient_id, prescription_date, diagnosis, follow_up_date, follow_up_instructions, created_at)
PK: prescription_id
FK: appointment_id → Appointment(appoid)
FK: doctor_id → Doctor(docid)
FK: patient_id → Patient(pid)
```

#### Prescription_Medicines (Weak Entity - Many-to-Many relationship)
```
Prescription_Medicines(id, prescription_id, medicine_id, dosage, frequency, duration, instructions)
PK: id
FK: prescription_id → Prescriptions(prescription_id)
FK: medicine_id → Medicines(medicine_id)
```

#### Medical_History (Weak Entity - depends on Patient)
```
Medical_History(history_id, patient_id, condition_name, diagnosis_date, status, notes, created_at)
PK: history_id
FK: patient_id → Patient(pid)
```

#### Visit_Summaries (Weak Entity - depends on Appointment)
```
Visit_Summaries(summary_id, appointment_id, chief_complaint, examination_findings, diagnosis, treatment_plan, notes, created_at)
PK: summary_id
FK: appointment_id → Appointment(appoid)
```

#### Diagnoses (Strong Entity)
```
Diagnoses(diagnosis_id, diagnosis_name, icd_code, description, created_at)
PK: diagnosis_id
```

#### Record_Access_Log (Weak Entity - depends on various records)
```
Record_Access_Log(log_id, record_type, record_id, accessed_by, access_type, accessed_at)
PK: log_id
```

#### Audit_Trail (Weak Entity - depends on various tables)
```
Audit_Trail(audit_id, table_name, record_id, action, old_values, new_values, changed_by, changed_at)
PK: audit_id
```

#### Password_Reset_Tokens (Strong Entity)
```
Password_Reset_Tokens(token_id, email, token, expires_at, used, created_at)
PK: token_id
```

### 4.2 Relationship Mappings

#### One-to-Many Relationships:
1. **Doctor → Schedule**: 
   - Doctor(docid) → Schedule(docid)
   
2. **Schedule → Appointment**: 
   - Schedule(scheduleid) → Appointment(scheduleid)
   
3. **Patient → Appointment**: 
   - Patient(pid) → Appointment(pid)
   
4. **Patient → Medical_History**: 
   - Patient(pid) → Medical_History(patient_id)
   
5. **Doctor → Prescriptions**: 
   - Doctor(docid) → Prescriptions(doctor_id)
   
6. **Patient → Prescriptions**: 
   - Patient(pid) → Prescriptions(patient_id)
   
7. **Appointment → Prescriptions**: 
   - Appointment(appoid) → Prescriptions(appointment_id)
   
8. **Appointment → Visit_Summaries**: 
   - Appointment(appoid) → Visit_Summaries(appointment_id)
   
9. **Specialties → Doctor**: 
   - Specialties(id) → Doctor(specialties)
   
10. **Doctor → Patient (Primary Doctor)**: 
    - Doctor(docid) → Patient(primary_doctor_id)

#### Many-to-Many Relationships:
1. **Prescriptions ↔ Medicines**: 
   - Through: Prescription_Medicines(prescription_id, medicine_id)
   - Prescriptions(prescription_id) → Prescription_Medicines(prescription_id)
   - Medicines(medicine_id) → Prescription_Medicines(medicine_id)

### 4.3 Generalization Implementation:
- **WebUser** table implements generalization
- **usertype** discriminator: 'p' (Patient), 'd' (Doctor), 'a' (Admin)
- Each subclass has its own table (Patient, Doctor, Admin)
- Shared attribute: email (used as foreign key in WebUser)

### 4.4 Composite Key Example:
- **Prescription_Medicines**: Could use composite key (prescription_id, medicine_id) but uses separate id for flexibility

### 4.5 Derived Attributes (Not Stored, Calculated):
- **appointment_count**: COUNT(Appointment) GROUP BY doctor_id
- **prescription_count**: COUNT(Prescriptions) GROUP BY patient_id
- **available_slots**: Schedule.nop - COUNT(Appointment WHERE scheduleid)
- **patient_age**: YEAR(CURDATE()) - YEAR(Patient.pdob)

---

## 5. ERD Diagram Description

### 5.1 Entity Types:

**Strong Entities:**
- Patient, Doctor, Admin, Schedule, Specialties, Medicines, Prescriptions, Diagnoses

**Weak Entities:**
- Appointment (depends on Schedule and Patient)
- Prescription_Medicines (depends on Prescriptions and Medicines)
- Medical_History (depends on Patient)
- Visit_Summaries (depends on Appointment)
- Record_Access_Log (depends on various records)
- Audit_Trail (depends on various tables)

### 5.2 Relationship Types:

1. **DOCTOR_CREATES_SCHEDULE** (1:N)
   - One Doctor creates many Schedules
   
2. **SCHEDULE_HAS_APPOINTMENTS** (1:N)
   - One Schedule has many Appointments
   
3. **PATIENT_BOOKS_APPOINTMENT** (1:N)
   - One Patient books many Appointments
   
4. **APPOINTMENT_GENERATES_PRESCRIPTION** (1:1)
   - One Appointment can generate one Prescription
   
5. **APPOINTMENT_HAS_SUMMARY** (1:1)
   - One Appointment can have one Visit Summary
   
6. **DOCTOR_PRESCRIBES** (1:N)
   - One Doctor creates many Prescriptions
   
7. **PATIENT_HAS_PRESCRIPTIONS** (1:N)
   - One Patient has many Prescriptions
   
8. **PRESCRIPTION_CONTAINS_MEDICINES** (M:N)
   - Many Prescriptions contain many Medicines (through Prescription_Medicines)
   
9. **PATIENT_HAS_HISTORY** (1:N)
   - One Patient has many Medical History records
   
10. **DOCTOR_SPECIALIZES_IN** (N:1)
    - Many Doctors specialize in one Specialty
    
11. **PATIENT_HAS_PRIMARY_DOCTOR** (N:1)
    - Many Patients have one Primary Doctor

### 5.3 Ternary Relationship:
**APPOINTMENT_BOOKING** (Patient, Schedule, Date) → Appointment
- A Patient books an Appointment for a specific Schedule on a specific Date
- This creates a unique appointment record

### 5.4 Role Indicators:
- **Doctor** plays role of "Treating Physician" in Appointments
- **Doctor** plays role of "Prescriber" in Prescriptions
- **Patient** plays role of "Appointment Holder" in Appointments
- **Patient** plays role of "Recipient" in Prescriptions

---

## 6. Database Constraints

### 6.1 Primary Key Constraints:
- Each table has a unique primary key
- Auto-increment for ID fields

### 6.2 Foreign Key Constraints:
- Referential integrity maintained through foreign keys
- ON DELETE CASCADE for dependent records
- ON DELETE SET NULL for optional relationships

### 6.3 Check Constraints:
- Appointment status: 'pending', 'confirmed', 'completed', 'cancelled', 'rescheduled'
- Doctor availability_status: 'available', 'unavailable', 'busy'
- Medical history status: 'Active', 'Resolved', 'Chronic', 'Under Treatment'

### 6.4 Unique Constraints:
- Email addresses must be unique (WebUser table)
- NIC numbers should be unique per user type
- Appointment number per schedule should be unique

---

## 7. Sample Queries Demonstrating Relationships

### One-to-Many:
```sql
-- Get all appointments for a patient
SELECT * FROM Appointment WHERE pid = 1;

-- Get all schedules for a doctor
SELECT * FROM Schedule WHERE docid = 1;
```

### Many-to-Many:
```sql
-- Get all medicines for a prescription
SELECT m.medicine_name, pm.dosage, pm.frequency 
FROM Prescription_Medicines pm
JOIN Medicines m ON pm.medicine_id = m.medicine_id
WHERE pm.prescription_id = 1;
```

### Ternary Relationship:
```sql
-- Get appointment details with patient, schedule, and doctor
SELECT a.appoid, p.pname, s.scheduledate, s.scheduletime, d.docname
FROM Appointment a
JOIN Patient p ON a.pid = p.pid
JOIN Schedule s ON a.scheduleid = s.scheduleid
JOIN Doctor d ON s.docid = d.docid;
```

---

## 8. Summary

This Healthcare Appointment & Prescription Tracking System implements:

✅ **Strong Entities**: 8 entities
✅ **Weak Entities**: 6 entities  
✅ **One-to-Many Relationships**: 10 relationships
✅ **Many-to-Many Relationships**: 1 relationship (Prescriptions ↔ Medicines)
✅ **One-to-One Relationships**: 2 relationships (Appointment → Prescription, Appointment → Visit Summary)
✅ **Generalization**: WebUser with subclasses (Patient, Doctor, Admin)
✅ **Ternary Relationship**: Appointment (Patient, Schedule, Date)
✅ **Roles**: Doctor (treating physician, prescriber), Patient (appointment holder, recipient)
✅ **Composite Attributes**: Address, Name (stored as single fields)
✅ **Multivalued Attributes**: Allergies, Prescription Medicines
✅ **Derived Attributes**: Appointment counts, availability, patient age

All ERD concepts are properly implemented in the database schema and application logic.

