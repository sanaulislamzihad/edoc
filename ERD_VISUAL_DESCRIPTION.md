# ERD Visual Description
## Healthcare Appointment & Prescription Tracking System

---

## Entity-Relationship Diagram Structure

### Visual Representation Guide

```
┌─────────────┐
│   Patient   │
│  (Strong)   │
└──────┬──────┘
       │
       │ 1
       │
       │ N
┌──────▼──────────┐      ┌──────────────┐
│   Appointment    │──────│   Schedule   │
│    (Weak)       │ N    │  (Strong)    │
└──────┬──────────┘      └──────┬───────┘
       │                        │
       │ 1                      │ 1
       │                        │
       │ N                      │ N
┌──────▼──────────┐      ┌──────▼───────┐
│  Prescriptions   │      │   Doctor    │
│   (Strong)       │      │  (Strong)   │
└──────┬───────────┘      └──────┬──────┘
       │                         │
       │ M                       │ 1
       │                         │
       │ N                       │ N
┌──────▼──────────┐      ┌──────▼───────┐
│Prescription_     │      │ Specialties  │
│Medicines (Weak)  │      │  (Strong)   │
└──────┬───────────┘      └──────────────┘
       │
       │ N
       │
       │ 1
┌──────▼───────┐
│   Medicines   │
│  (Strong)     │
└──────────────┘
```

---

## Detailed Entity Descriptions

### 1. PATIENT (Strong Entity)
**Attributes:**
- pid (PK, INT, Auto-increment)
- pemail (VARCHAR, Unique)
- pname (VARCHAR) - Composite: first + last name
- ppassword (VARCHAR) - Hashed
- paddress (VARCHAR) - Composite: street, city, state
- pnic (VARCHAR)
- pdob (DATE) - Used to derive age (derived attribute)
- ptel (VARCHAR)
- allergies (TEXT) - Multivalued attribute
- primary_doctor_id (FK → Doctor)
- location (VARCHAR)

**Relationships:**
- Has many Appointments (1:N)
- Has many Prescriptions (1:N)
- Has many Medical_History records (1:N)
- Has one Primary Doctor (N:1)

---

### 2. DOCTOR (Strong Entity)
**Attributes:**
- docid (PK, INT, Auto-increment)
- docemail (VARCHAR, Unique)
- docname (VARCHAR)
- docpassword (VARCHAR) - Hashed
- docnic (VARCHAR)
- doctel (VARCHAR)
- specialties (FK → Specialties)
- location (VARCHAR)
- availability_status (VARCHAR) - Derived attribute

**Relationships:**
- Creates many Schedules (1:N)
- Creates many Prescriptions (1:N)
- Has one Specialty (N:1)
- Is primary doctor for many Patients (1:N)
- **Role:** Treating Physician, Prescriber

---

### 3. ADMIN (Strong Entity)
**Attributes:**
- aemail (PK, VARCHAR)
- apassword (VARCHAR) - Hashed

**Relationships:**
- Manages system (no direct entity relationships)

---

### 4. WEBUSER (Generalization)
**Attributes:**
- email (PK, VARCHAR)
- usertype (CHAR) - Discriminator: 'p', 'd', 'a'

**Generalization:**
- Superclass: WebUser
- Subclasses: Patient (usertype='p'), Doctor (usertype='d'), Admin (usertype='a')

---

### 5. SPECIALTIES (Strong Entity)
**Attributes:**
- id (PK, INT)
- sname (VARCHAR)

**Relationships:**
- Has many Doctors (1:N)

---

### 6. SCHEDULE (Strong Entity)
**Attributes:**
- scheduleid (PK, INT, Auto-increment)
- docid (FK → Doctor)
- title (VARCHAR)
- scheduledate (DATE)
- scheduletime (TIME)
- nop (INT) - Number of patients (used to derive available slots)

**Relationships:**
- Belongs to one Doctor (N:1)
- Has many Appointments (1:N)

---

### 7. APPOINTMENT (Weak Entity)
**Attributes:**
- appoid (PK, INT, Auto-increment)
- pid (FK → Patient)
- apponum (INT)
- scheduleid (FK → Schedule)
- appodate (DATE)
- status (VARCHAR) - 'pending', 'confirmed', 'completed', 'cancelled', 'rescheduled'
- reminder_sent (BOOLEAN)
- notes (TEXT)

**Weak Entity:** Depends on Patient and Schedule
**Ternary Relationship:** (Patient, Schedule, Date) → Appointment

**Relationships:**
- Belongs to one Patient (N:1)
- Belongs to one Schedule (N:1)
- Can have one Prescription (1:1)
- Can have one Visit_Summary (1:1)

---

### 8. PRESCRIPTIONS (Strong Entity)
**Attributes:**
- prescription_id (PK, INT, Auto-increment)
- appointment_id (FK → Appointment, nullable)
- doctor_id (FK → Doctor)
- patient_id (FK → Patient)
- prescription_date (DATE)
- diagnosis (TEXT)
- follow_up_date (DATE)
- follow_up_instructions (TEXT)
- created_at (TIMESTAMP)

**Relationships:**
- Linked to one Appointment (1:1, optional)
- Created by one Doctor (N:1)
- Belongs to one Patient (N:1)
- Contains many Medicines (M:N through Prescription_Medicines)

---

### 9. MEDICINES (Strong Entity)
**Attributes:**
- medicine_id (PK, INT, Auto-increment)
- medicine_name (VARCHAR) - Brand name
- generic_name (VARCHAR) - Generic name (composite with medicine_name)
- dosage_form (VARCHAR)
- strength (VARCHAR)
- created_at (TIMESTAMP)

**Relationships:**
- In many Prescriptions (M:N through Prescription_Medicines)

---

### 10. PRESCRIPTION_MEDICINES (Weak Entity - Many-to-Many)
**Attributes:**
- id (PK, INT, Auto-increment)
- prescription_id (FK → Prescriptions)
- medicine_id (FK → Medicines)
- dosage (VARCHAR)
- frequency (VARCHAR)
- duration (VARCHAR)
- instructions (TEXT)

**Weak Entity:** Depends on both Prescriptions and Medicines
**Many-to-Many:** Implements Prescriptions ↔ Medicines relationship

---

### 11. MEDICAL_HISTORY (Weak Entity)
**Attributes:**
- history_id (PK, INT, Auto-increment)
- patient_id (FK → Patient)
- condition_name (VARCHAR)
- diagnosis_date (DATE)
- status (VARCHAR) - 'Active', 'Resolved', 'Chronic', 'Under Treatment'
- notes (TEXT)
- created_at (TIMESTAMP)

**Weak Entity:** Depends on Patient
**Relationship:** One Patient has Many Medical History records (1:N)

---

### 12. VISIT_SUMMARIES (Weak Entity)
**Attributes:**
- summary_id (PK, INT, Auto-increment)
- appointment_id (FK → Appointment)
- chief_complaint (TEXT)
- examination_findings (TEXT)
- diagnosis (TEXT)
- treatment_plan (TEXT)
- notes (TEXT)
- created_at (TIMESTAMP)

**Weak Entity:** Depends on Appointment
**Relationship:** One Appointment can have One Visit Summary (1:1)

---

### 13. DIAGNOSES (Strong Entity)
**Attributes:**
- diagnosis_id (PK, INT, Auto-increment)
- diagnosis_name (VARCHAR)
- icd_code (VARCHAR)
- description (TEXT)
- created_at (TIMESTAMP)

---

### 14. RECORD_ACCESS_LOG (Weak Entity)
**Attributes:**
- log_id (PK, INT, Auto-increment)
- record_type (VARCHAR) - Polymorphic reference
- record_id (INT) - Polymorphic reference
- accessed_by (VARCHAR)
- access_type (VARCHAR)
- accessed_at (TIMESTAMP)

**Weak Entity:** Depends on various record types (polymorphic)

---

### 15. AUDIT_TRAIL (Weak Entity)
**Attributes:**
- audit_id (PK, INT, Auto-increment)
- table_name (VARCHAR) - Polymorphic reference
- record_id (INT) - Polymorphic reference
- action (VARCHAR) - 'INSERT', 'UPDATE', 'DELETE'
- old_values (TEXT)
- new_values (TEXT)
- changed_by (VARCHAR)
- changed_at (TIMESTAMP)

**Weak Entity:** Depends on various tables (polymorphic)

---

### 16. PASSWORD_RESET_TOKENS (Strong Entity)
**Attributes:**
- token_id (PK, INT, Auto-increment)
- email (VARCHAR)
- token (VARCHAR)
- expires_at (TIMESTAMP)
- used (BOOLEAN)
- created_at (TIMESTAMP)

---

## Relationship Cardinalities

### One-to-One (1:1):
1. **Appointment → Prescription**
   - One appointment can generate at most one prescription
   - One prescription is linked to at most one appointment

2. **Appointment → Visit_Summary**
   - One appointment can have at most one visit summary
   - One visit summary belongs to exactly one appointment

### One-to-Many (1:N):
1. **Doctor → Schedule**
   - One doctor can create many schedules
   - One schedule belongs to exactly one doctor

2. **Schedule → Appointment**
   - One schedule can have many appointments
   - One appointment belongs to exactly one schedule

3. **Patient → Appointment**
   - One patient can book many appointments
   - One appointment belongs to exactly one patient

4. **Patient → Medical_History**
   - One patient can have many medical history records
   - One medical history record belongs to exactly one patient

5. **Patient → Prescriptions**
   - One patient can have many prescriptions
   - One prescription belongs to exactly one patient

6. **Doctor → Prescriptions**
   - One doctor can create many prescriptions
   - One prescription is created by exactly one doctor

7. **Specialties → Doctor**
   - One specialty can have many doctors
   - One doctor has exactly one specialty

8. **Doctor → Patient (Primary Doctor)**
   - One doctor can be primary doctor for many patients
   - One patient can have at most one primary doctor

### Many-to-Many (M:N):
1. **Prescriptions ↔ Medicines**
   - Many prescriptions contain many medicines
   - Many medicines are in many prescriptions
   - Implemented through Prescription_Medicines table

---

## Ternary Relationship

### APPOINTMENT_BOOKING (Patient, Schedule, Date)
- **Entities Involved:** Patient, Schedule, Date
- **Resulting Entity:** Appointment
- **Description:** 
  - A Patient books an Appointment
  - For a specific Schedule (which belongs to a Doctor)
  - On a specific Date
  - This creates a unique appointment record combining all three entities
- **Uniqueness:** The combination of (pid, scheduleid, appodate) should be unique

---

## Generalization/Specialization

### WebUser Generalization:
```
                    WebUser (Superclass)
                    - email (PK)
                    - usertype (discriminator)
                           |
            ┌──────────────┼──────────────┐
            |              |              |
      Patient (p)    Doctor (d)     Admin (a)
      - pid          - docid        - aemail
      - pname         - docname      - apassword
      - ...           - ...
```

**Implementation:**
- Superclass: WebUser table
- Discriminator: usertype field ('p', 'd', 'a')
- Subclasses: Separate tables (Patient, Doctor, Admin)
- Shared attribute: email (used as foreign key)

---

## Role Indicators

### Doctor Roles:
1. **Treating Physician**: Doctor's role in Appointment relationship
   - Doctor treats patient during appointment
   
2. **Prescriber**: Doctor's role in Prescription relationship
   - Doctor prescribes medicines to patient

### Patient Roles:
1. **Appointment Holder**: Patient's role in Appointment relationship
   - Patient holds/books the appointment
   
2. **Recipient**: Patient's role in Prescription relationship
   - Patient receives the prescription

---

## Attribute Types

### Composite Attributes:
1. **Patient Name**: 
   - Can be decomposed into: first_name, last_name
   - Currently stored as single field (pname)

2. **Patient Address**: 
   - Can be decomposed into: street, city, state, zip
   - Currently stored as single field (paddress)

3. **Medicine Name**: 
   - Composed of: brand_name (medicine_name) + generic_name
   - Stored as separate fields

### Multivalued Attributes:
1. **Patient Allergies**: 
   - Can have multiple values (e.g., "Penicillin, Peanuts, Latex")
   - Stored in TEXT field, can contain comma-separated values

2. **Prescription Medicines**: 
   - One prescription can have multiple medicines
   - Implemented through Prescription_Medicines table (proper M:N relationship)

### Derived Attributes:
1. **Patient Age**: 
   - Derived from: pdob (date of birth)
   - Formula: YEAR(CURDATE()) - YEAR(pdob)

2. **Appointment Count per Doctor**: 
   - Derived from: COUNT(Appointment) WHERE doctor_id
   - Calculated dynamically

3. **Available Slots**: 
   - Derived from: Schedule.nop - COUNT(Appointment WHERE scheduleid)
   - Formula: nop - booked_count

4. **Prescription Count per Patient**: 
   - Derived from: COUNT(Prescriptions) WHERE patient_id
   - Calculated dynamically

---

## ERD Diagram Notation

### Entity Notation:
```
┌─────────────┐
│  EntityName │
│  (Type)     │
│             │
│ Attributes: │
│ - attr1 (PK)│
│ - attr2     │
│ - attr3 (FK)│
└─────────────┘
```

### Relationship Notation:
```
Entity1 ──(1)── Relationship ──(N)── Entity2
```

### Weak Entity Notation:
```
Entity1 ──(1)──┐
               │
Entity2 ──(1)──┼── WeakEntity
               │
```

---

## Complete ERD Structure

```
WebUser (Generalization)
    │
    ├── Patient (Strong)
    │   ├── Appointment (Weak) ──(1:1)── Prescription (Strong)
    │   │                                    │
    │   │                                    └──(M:N)── Medicines (Strong)
    │   │                                    │
    │   │                                    └── Prescription_Medicines (Weak)
    │   │
    │   ├── Appointment (Weak) ──(1:1)── Visit_Summary (Weak)
    │   │
    │   ├── Medical_History (Weak)
    │   │
    │   └──(N:1)── Doctor (Primary)
    │
    ├── Doctor (Strong)
    │   ├── Schedule (Strong) ──(1:N)── Appointment (Weak)
    │   │
    │   ├── Prescription (Strong)
    │   │
    │   └──(N:1)── Specialties (Strong)
    │
    └── Admin (Strong)
```

---

## Key ERD Concepts Coverage

✅ **Strong Entities**: 8 entities
✅ **Weak Entities**: 6 entities
✅ **One-to-One**: 2 relationships
✅ **One-to-Many**: 8 relationships
✅ **Many-to-Many**: 1 relationship
✅ **Generalization**: WebUser with 3 subclasses
✅ **Ternary Relationship**: Appointment (Patient, Schedule, Date)
✅ **Roles**: Doctor (2 roles), Patient (2 roles)
✅ **Composite Attributes**: Name, Address, Medicine Name
✅ **Multivalued Attributes**: Allergies, Prescription Medicines
✅ **Derived Attributes**: Age, Counts, Availability

---

This ERD structure fully implements all required database concepts and maintains proper relationships throughout the system.

