# Prescription Create করার Guide

## Step-by-Step Instructions

### Doctor হিসেবে Prescription Create করতে:

#### Step 1: Login করুন
- Doctor account দিয়ে login করুন
- Email: `doctor@edoc.com`
- Password: `123`

#### Step 2: Appointment Page এ যান
- Left menu থেকে **"My Appointments"** click করুন
- অথবা directly `doctor/appointment.php` এ যান

#### Step 3: Prescription Button Click করুন
- আপনার appointment list এ দেখবেন
- প্রতিটি appointment এর পাশে **"Prescription"** button আছে
- যে appointment এর জন্য prescription create করতে চান, সেই appointment এর **"Prescription"** button click করুন

#### Step 4: Prescription Form Fill করুন
Form এ এই fields গুলো fill করতে হবে:

1. **Patient Name**: Automatically show হবে
2. **Prescription Date**: Date select করুন (default today's date)
3. **Diagnosis**: রোগের diagnosis লিখুন
4. **Medicines**: 
   - Medicine select করুন dropdown থেকে
   - Dosage লিখুন (e.g., "1 tablet")
   - Frequency লিখুন (e.g., "Twice daily")
   - Duration লিখুন (e.g., "7 days")
   - Instructions লিখুন (optional)
   - Multiple medicines add করতে পারেন "Add Another Medicine" button click করে
5. **Follow-up Date**: (Optional) Next visit date
6. **Follow-up Instructions**: (Optional) Special instructions

#### Step 5: Submit করুন
- **"Create Prescription"** button click করুন
- Prescription successfully create হবে

### Important Notes:

1. **Medicine Database**: আগে থেকে কিছু sample medicines database এ আছে:
   - Paracetamol
   - Amoxicillin
   - Ibuprofen
   - Cetirizine
   - Omeprazole

2. **New Medicine Add করতে**: 
   - phpMyAdmin এ `medicines` table এ manually add করতে পারেন
   - অথবা admin panel থেকে add করার feature add করতে পারেন

3. **Prescription View করতে**:
   - Doctor: `doctor/prescriptions.php` এ যান
   - Patient: `patient/prescriptions.php` এ যান

## Troubleshooting

### Problem: "Prescription" button দেখা যাচ্ছে না
**Solution**: 
- Appointment page refresh করুন
- Appointment আছে কিনা check করুন
- Doctor account দিয়ে login করেছেন কিনা verify করুন

### Problem: Medicine dropdown empty
**Solution**:
- `database_updates.sql` run করেছেন কিনা check করুন
- `medicines` table এ data আছে কিনা check করুন
- Sample medicines automatically add হবে `database_updates.sql` run করলে

### Problem: Form submit হচ্ছে না
**Solution**:
- Required fields সব fill করেছেন কিনা check করুন
- Browser console এ error check করুন
- Database connection check করুন

## Example Prescription:

**Diagnosis**: Common Cold

**Medicines**:
1. Paracetamol
   - Dosage: 1 tablet
   - Frequency: Every 6 hours
   - Duration: 3 days
   - Instructions: After meals

2. Cetirizine
   - Dosage: 1 tablet
   - Frequency: Once daily
   - Duration: 5 days
   - Instructions: At night

**Follow-up Date**: 2024-01-15
**Follow-up Instructions**: Come back if symptoms persist

## Database Check:

Prescription create হওয়ার পর check করতে:
```sql
SELECT * FROM prescriptions;
SELECT * FROM prescription_medicines;
```

## Next Steps:

1. Prescription create করার পর patient তাদের prescription view করতে পারবে
2. Doctor সব prescriptions `doctor/prescriptions.php` এ দেখতে পারবে
3. Reports এ prescription statistics দেখতে পারবেন

