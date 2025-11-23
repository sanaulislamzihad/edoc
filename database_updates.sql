-- Database Updates for Healthcare Appointment & Prescription Tracking System
-- IMPORTANT: First run SQL_Database_edoc.sql to create the base database, then run this file

-- Add missing fields to existing tables (using simple ALTER - will error if column exists, just ignore those errors)

-- Add columns to patient table
ALTER TABLE patient ADD COLUMN allergies TEXT;
ALTER TABLE patient ADD COLUMN primary_doctor_id INT;
ALTER TABLE patient ADD COLUMN location VARCHAR(255);

-- Add columns to doctor table  
ALTER TABLE doctor ADD COLUMN location VARCHAR(255);
ALTER TABLE doctor ADD COLUMN availability_status VARCHAR(50) DEFAULT 'available';

-- Add columns to appointment table
ALTER TABLE appointment ADD COLUMN status VARCHAR(50) DEFAULT 'pending';
ALTER TABLE appointment ADD COLUMN reminder_sent BOOLEAN DEFAULT FALSE;
ALTER TABLE appointment ADD COLUMN notes TEXT;

-- Prescriptions table
CREATE TABLE IF NOT EXISTS prescriptions (
    prescription_id INT PRIMARY KEY AUTO_INCREMENT,
    appointment_id INT,
    doctor_id INT,
    patient_id INT,
    prescription_date DATE,
    diagnosis TEXT,
    follow_up_date DATE,
    follow_up_instructions TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Medicines table
CREATE TABLE IF NOT EXISTS medicines (
    medicine_id INT PRIMARY KEY AUTO_INCREMENT,
    medicine_name VARCHAR(255),
    generic_name VARCHAR(255),
    dosage_form VARCHAR(50),
    strength VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Prescription Medicines (Many-to-Many)
CREATE TABLE IF NOT EXISTS prescription_medicines (
    id INT PRIMARY KEY AUTO_INCREMENT,
    prescription_id INT,
    medicine_id INT,
    dosage VARCHAR(100),
    frequency VARCHAR(100),
    duration VARCHAR(100),
    instructions TEXT
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Medical History
CREATE TABLE IF NOT EXISTS medical_history (
    history_id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT,
    condition_name VARCHAR(255),
    diagnosis_date DATE,
    status VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Visit Summaries
CREATE TABLE IF NOT EXISTS visit_summaries (
    summary_id INT PRIMARY KEY AUTO_INCREMENT,
    appointment_id INT,
    chief_complaint TEXT,
    examination_findings TEXT,
    diagnosis TEXT,
    treatment_plan TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Diagnoses table
CREATE TABLE IF NOT EXISTS diagnoses (
    diagnosis_id INT PRIMARY KEY AUTO_INCREMENT,
    diagnosis_name VARCHAR(255),
    icd_code VARCHAR(50),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Record Access Log
CREATE TABLE IF NOT EXISTS record_access_log (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    record_type VARCHAR(50),
    record_id INT,
    accessed_by VARCHAR(255),
    access_type VARCHAR(50),
    accessed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Audit Trail
CREATE TABLE IF NOT EXISTS audit_trail (
    audit_id INT PRIMARY KEY AUTO_INCREMENT,
    table_name VARCHAR(100),
    record_id INT,
    action VARCHAR(50),
    old_values TEXT,
    new_values TEXT,
    changed_by VARCHAR(255),
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Password Reset Tokens
CREATE TABLE IF NOT EXISTS password_reset_tokens (
    token_id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255),
    token VARCHAR(255),
    expires_at TIMESTAMP,
    used BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Add foreign key for primary_doctor_id (only if column was added)
-- Note: This might fail if foreign key already exists, that's okay

-- Insert some sample medicines (ignore duplicates)
INSERT IGNORE INTO medicines (medicine_name, generic_name, dosage_form, strength) VALUES
('Paracetamol', 'Acetaminophen', 'Tablet', '500mg'),
('Amoxicillin', 'Amoxicillin', 'Capsule', '250mg'),
('Ibuprofen', 'Ibuprofen', 'Tablet', '400mg'),
('Cetirizine', 'Cetirizine', 'Tablet', '10mg'),
('Omeprazole', 'Omeprazole', 'Capsule', '20mg');

-- Insert some common diagnoses (ignore duplicates)
INSERT IGNORE INTO diagnoses (diagnosis_name, icd_code, description) VALUES
('Common Cold', 'J00', 'Viral upper respiratory infection'),
('Hypertension', 'I10', 'High blood pressure'),
('Diabetes Type 2', 'E11', 'Type 2 diabetes mellitus'),
('Asthma', 'J45', 'Chronic inflammatory disease of airways'),
('Migraine', 'G43', 'Recurrent headache disorder');
