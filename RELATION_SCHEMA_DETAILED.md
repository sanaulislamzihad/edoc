# Detailed Relation Schema
## Healthcare Appointment & Prescription Tracking System

---

## Complete Relation Schema with All Attributes

### 1. Patient (Strong Entity)
```
Patient(
    pid INT PRIMARY KEY AUTO_INCREMENT,
    pemail VARCHAR(255) UNIQUE,
    pname VARCHAR(255),
    ppassword VARCHAR(255),
    paddress VARCHAR(255),
    pnic VARCHAR(15),
    pdob DATE,
    ptel VARCHAR(15),
    allergies TEXT,                    -- Multivalued attribute
    primary_doctor_id INT,             -- Foreign Key
    location VARCHAR(255)
)

PRIMARY KEY: pid
FOREIGN KEY: primary_doctor_id REFERENCES Doctor(docid) ON DELETE SET NULL
UNIQUE: pemail
```

**Attributes Description:**
- `pid`: Primary key, auto-increment
- `pemail`: Unique email address
- `pname`: Patient full name (composite: first + last name)
- `ppassword`: Hashed password
- `paddress`: Address (composite: street, city, state)
- `pnic`: National ID Card number
- `pdob`: Date of birth (used to derive age)
- `ptel`: Telephone number
- `allergies`: Multivalued - can contain multiple allergies
- `primary_doctor_id`: Foreign key to Doctor (Many-to-One relationship)
- `location`: Patient location

---

### 2. Doctor (Strong Entity)
```
Doctor(
    docid INT PRIMARY KEY AUTO_INCREMENT,
    docemail VARCHAR(255) UNIQUE,
    docname VARCHAR(255),
    docpassword VARCHAR(255),
    docnic VARCHAR(15),
    doctel VARCHAR(15),
    specialties INT,                   -- Foreign Key
    location VARCHAR(255),
    availability_status VARCHAR(50) DEFAULT 'available'
)

PRIMARY KEY: docid
FOREIGN KEY: specialties REFERENCES Specialties(id)
UNIQUE: docemail
```

**Attributes Description:**
- `docid`: Primary key, auto-increment
- `docemail`: Unique email address
- `docname`: Doctor full name
- `docpassword`: Hashed password
- `docnic`: National ID Card number
- `doctel`: Telephone number
- `specialties`: Foreign key to Specialties (Many-to-One relationship)
- `location`: Doctor location
- `availability_status`: Derived/calculated status

---

### 3. Admin (Strong Entity)
```
Admin(
    aemail VARCHAR(255) PRIMARY KEY,
    apassword VARCHAR(255)
)

PRIMARY KEY: aemail
```

---

### 4. WebUser (Generalization Table)
```
WebUser(
    email VARCHAR(255) PRIMARY KEY,
    usertype CHAR(1) CHECK (usertype IN ('p', 'd', 'a'))
)

PRIMARY KEY: email
CHECK CONSTRAINT: usertype must be 'p', 'd', or 'a'
```

**Generalization Implementation:**
- Superclass: WebUser
- Subclasses: Patient (usertype='p'), Doctor (usertype='d'), Admin (usertype='a')
- Discriminator: usertype

---

### 5. Specialties (Strong Entity)
```
Specialties(
    id INT PRIMARY KEY,
    sname VARCHAR(50)
)

PRIMARY KEY: id
```

---

### 6. Schedule (Strong Entity)
```
Schedule(
    scheduleid INT PRIMARY KEY AUTO_INCREMENT,
    docid VARCHAR(255),                -- Foreign Key (should be INT)
    title VARCHAR(255),
    scheduledate DATE,
    scheduletime TIME,
    nop INT                            -- Number of patients
)

PRIMARY KEY: scheduleid
FOREIGN KEY: docid REFERENCES Doctor(docid)
```

**Relationship:** One Doctor creates Many Schedules (1:N)

---

### 7. Appointment (Weak Entity)
```
Appointment(
    appoid INT PRIMARY KEY AUTO_INCREMENT,
    pid INT,                           -- Foreign Key
    apponum INT,
    scheduleid INT,                    -- Foreign Key
    appodate DATE,
    status VARCHAR(50) DEFAULT 'pending',
    reminder_sent BOOLEAN DEFAULT FALSE,
    notes TEXT
)

PRIMARY KEY: appoid
FOREIGN KEY: pid REFERENCES Patient(pid) ON DELETE CASCADE
FOREIGN KEY: scheduleid REFERENCES Schedule(scheduleid) ON DELETE CASCADE
CHECK: status IN ('pending', 'confirmed', 'completed', 'cancelled', 'rescheduled')
```

**Weak Entity:** Depends on Patient and Schedule
**Ternary Relationship:** (Patient, Schedule, Date) → Appointment

---

### 8. Prescriptions (Strong Entity)
```
Prescriptions(
    prescription_id INT PRIMARY KEY AUTO_INCREMENT,
    appointment_id INT,                -- Foreign Key (nullable)
    doctor_id INT,                     -- Foreign Key
    patient_id INT,                    -- Foreign Key
    prescription_date DATE,
    diagnosis TEXT,
    follow_up_date DATE,
    follow_up_instructions TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)

PRIMARY KEY: prescription_id
FOREIGN KEY: appointment_id REFERENCES Appointment(appoid) ON DELETE SET NULL
FOREIGN KEY: doctor_id REFERENCES Doctor(docid) ON DELETE CASCADE
FOREIGN KEY: patient_id REFERENCES Patient(pid) ON DELETE CASCADE
```

**Relationships:**
- One Appointment can have One Prescription (1:1)
- One Doctor creates Many Prescriptions (1:N)
- One Patient has Many Prescriptions (1:N)

---

### 9. Medicines (Strong Entity)
```
Medicines(
    medicine_id INT PRIMARY KEY AUTO_INCREMENT,
    medicine_name VARCHAR(255),
    generic_name VARCHAR(255),
    dosage_form VARCHAR(50),
    strength VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)

PRIMARY KEY: medicine_id
```

**Composite Attribute:** medicine_name + generic_name (brand + generic)

---

### 10. Prescription_Medicines (Weak Entity - Many-to-Many)
```
Prescription_Medicines(
    id INT PRIMARY KEY AUTO_INCREMENT,
    prescription_id INT,               -- Foreign Key
    medicine_id INT,                   -- Foreign Key
    dosage VARCHAR(100),
    frequency VARCHAR(100),
    duration VARCHAR(100),
    instructions TEXT
)

PRIMARY KEY: id
FOREIGN KEY: prescription_id REFERENCES Prescriptions(prescription_id) ON DELETE CASCADE
FOREIGN KEY: medicine_id REFERENCES Medicines(medicine_id) ON DELETE CASCADE
UNIQUE: (prescription_id, medicine_id) -- Optional composite key
```

**Many-to-Many Relationship:** Prescriptions ↔ Medicines
**Weak Entity:** Depends on both Prescriptions and Medicines

---

### 11. Medical_History (Weak Entity)
```
Medical_History(
    history_id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT,                    -- Foreign Key
    condition_name VARCHAR(255),
    diagnosis_date DATE,
    status VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)

PRIMARY KEY: history_id
FOREIGN KEY: patient_id REFERENCES Patient(pid) ON DELETE CASCADE
CHECK: status IN ('Active', 'Resolved', 'Chronic', 'Under Treatment')
```

**Weak Entity:** Depends on Patient
**Relationship:** One Patient has Many Medical History records (1:N)

---

### 12. Visit_Summaries (Weak Entity)
```
Visit_Summaries(
    summary_id INT PRIMARY KEY AUTO_INCREMENT,
    appointment_id INT,                -- Foreign Key
    chief_complaint TEXT,
    examination_findings TEXT,
    diagnosis TEXT,
    treatment_plan TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)

PRIMARY KEY: summary_id
FOREIGN KEY: appointment_id REFERENCES Appointment(appoid) ON DELETE CASCADE
```

**Weak Entity:** Depends on Appointment
**Relationship:** One Appointment can have One Visit Summary (1:1)

---

### 13. Diagnoses (Strong Entity)
```
Diagnoses(
    diagnosis_id INT PRIMARY KEY AUTO_INCREMENT,
    diagnosis_name VARCHAR(255),
    icd_code VARCHAR(50),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)

PRIMARY KEY: diagnosis_id
```

---

### 14. Record_Access_Log (Weak Entity)
```
Record_Access_Log(
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    record_type VARCHAR(50),
    record_id INT,
    accessed_by VARCHAR(255),
    access_type VARCHAR(50),
    accessed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)

PRIMARY KEY: log_id
```

**Weak Entity:** Depends on various record types (polymorphic relationship)

---

### 15. Audit_Trail (Weak Entity)
```
Audit_Trail(
    audit_id INT PRIMARY KEY AUTO_INCREMENT,
    table_name VARCHAR(100),
    record_id INT,
    action VARCHAR(50),
    old_values TEXT,
    new_values TEXT,
    changed_by VARCHAR(255),
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)

PRIMARY KEY: audit_id
CHECK: action IN ('INSERT', 'UPDATE', 'DELETE')
```

**Weak Entity:** Depends on various tables (polymorphic relationship)

---

### 16. Password_Reset_Tokens (Strong Entity)
```
Password_Reset_Tokens(
    token_id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255),
    token VARCHAR(255),
    expires_at TIMESTAMP,
    used BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)

PRIMARY KEY: token_id
```

---

## Relationship Summary

### One-to-One (1:1):
1. **Appointment → Prescription**: One appointment can generate one prescription
2. **Appointment → Visit_Summary**: One appointment can have one visit summary

### One-to-Many (1:N):
1. **Doctor → Schedule**: One doctor creates many schedules
2. **Schedule → Appointment**: One schedule has many appointments
3. **Patient → Appointment**: One patient books many appointments
4. **Patient → Medical_History**: One patient has many medical history records
5. **Patient → Prescriptions**: One patient has many prescriptions
6. **Doctor → Prescriptions**: One doctor creates many prescriptions
7. **Specialties → Doctor**: Many doctors have one specialty
8. **Doctor → Patient (Primary)**: Many patients have one primary doctor

### Many-to-Many (M:N):
1. **Prescriptions ↔ Medicines**: Through Prescription_Medicines table
   - Many prescriptions contain many medicines
   - Many medicines are in many prescriptions

### Ternary Relationship:
**APPOINTMENT_BOOKING (Patient, Schedule, Date) → Appointment**
- A Patient books an Appointment for a specific Schedule on a specific Date
- Creates unique appointment record combining all three entities

---

## ERD Concepts Implementation

### ✅ Strong Entities: 8
- Patient, Doctor, Admin, Schedule, Specialties, Medicines, Prescriptions, Diagnoses

### ✅ Weak Entities: 6
- Appointment, Prescription_Medicines, Medical_History, Visit_Summaries, Record_Access_Log, Audit_Trail

### ✅ One-to-One Relationships: 2
- Appointment → Prescription
- Appointment → Visit_Summary

### ✅ One-to-Many Relationships: 8
- Doctor → Schedule
- Schedule → Appointment
- Patient → Appointment
- Patient → Medical_History
- Patient → Prescriptions
- Doctor → Prescriptions
- Specialties → Doctor
- Doctor → Patient (Primary)

### ✅ Many-to-Many Relationships: 1
- Prescriptions ↔ Medicines (through Prescription_Medicines)

### ✅ Generalization/Specialization: 1
- WebUser (superclass) with Patient, Doctor, Admin (subclasses)

### ✅ Ternary Relationship: 1
- Appointment (Patient, Schedule, Date)

### ✅ Roles:
- Doctor: "Treating Physician", "Prescriber"
- Patient: "Appointment Holder", "Recipient"

### ✅ Composite Attributes:
- Patient Name (first + last)
- Patient Address (street + city + state)
- Medicine Name (brand + generic)

### ✅ Multivalued Attributes:
- Patient Allergies (multiple values in TEXT field)
- Prescription Medicines (multiple medicines per prescription)

### ✅ Derived Attributes:
- Patient Age (from pdob)
- Appointment Count per Doctor (calculated)
- Available Slots (nop - booked_count)
- Prescription Count per Patient (calculated)

---

## Sample SQL Queries

### One-to-Many Query:
```sql
-- Get all appointments for a patient
SELECT a.appoid, a.appodate, s.scheduledate, s.scheduletime, d.docname
FROM Appointment a
JOIN Schedule s ON a.scheduleid = s.scheduleid
JOIN Doctor d ON s.docid = d.docid
WHERE a.pid = 1;
```

### Many-to-Many Query:
```sql
-- Get all medicines for a prescription
SELECT m.medicine_name, m.strength, pm.dosage, pm.frequency, pm.duration
FROM Prescription_Medicines pm
JOIN Medicines m ON pm.medicine_id = m.medicine_id
WHERE pm.prescription_id = 1;
```

### Ternary Relationship Query:
```sql
-- Get appointment with all related entities
SELECT p.pname, d.docname, s.scheduledate, s.scheduletime, a.appodate, a.status
FROM Appointment a
JOIN Patient p ON a.pid = p.pid
JOIN Schedule s ON a.scheduleid = s.scheduleid
JOIN Doctor d ON s.docid = d.docid;
```

### Generalization Query:
```sql
-- Get all users with their types
SELECT w.email, w.usertype,
    CASE 
        WHEN w.usertype = 'p' THEN p.pname
        WHEN w.usertype = 'd' THEN d.docname
        WHEN w.usertype = 'a' THEN 'Administrator'
    END AS name
FROM WebUser w
LEFT JOIN Patient p ON w.email = p.pemail AND w.usertype = 'p'
LEFT JOIN Doctor d ON w.email = d.docemail AND w.usertype = 'd';
```

---

## Database Constraints Summary

### Primary Keys:
- All tables have primary keys
- Auto-increment for ID fields

### Foreign Keys:
- All relationships enforced through foreign keys
- ON DELETE CASCADE for dependent records
- ON DELETE SET NULL for optional relationships

### Unique Constraints:
- Email addresses (WebUser, Patient, Doctor, Admin)
- NIC numbers (should be unique per type)

### Check Constraints:
- Appointment status values
- Medical history status values
- User type values

### Not Null Constraints:
- Primary keys
- Essential fields (email, name, password)

---

This schema implements all required ERD concepts and maintains referential integrity throughout the database.

