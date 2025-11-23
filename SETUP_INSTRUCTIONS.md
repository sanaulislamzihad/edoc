# Database Setup Instructions

## Step 1: Import Base Database

**First, you MUST import the base database:**

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `edoc` (if it doesn't exist)
3. Select the `edoc` database
4. Go to the "Import" tab
5. Choose the file: `SQL_Database_edoc.sql`
6. Click "Go" to import

This will create all the base tables:
- admin
- patient  
- doctor
- appointment
- schedule
- specialties
- webuser

## Step 2: Run Database Updates

**After Step 1 is complete:**

1. Make sure you're still in the `edoc` database
2. Go to the "Import" tab again (or "SQL" tab)
3. Choose the file: `database_updates.sql`
4. Click "Go" to import

**Note:** If you see errors like "Duplicate column name", that's okay - it means the column already exists. Just ignore those errors.

This will add:
- New columns to existing tables
- New tables (prescriptions, medicines, medical_history, etc.)
- Sample data (medicines and diagnoses)

## Step 3: Verify Installation

After both imports, check that these tables exist:
- ✅ prescriptions
- ✅ medicines
- ✅ prescription_medicines
- ✅ medical_history
- ✅ visit_summaries
- ✅ diagnoses
- ✅ record_access_log
- ✅ audit_trail
- ✅ password_reset_tokens

## Troubleshooting

### Error: "Table 'edoc.patient' doesn't exist"
**Solution:** You haven't imported `SQL_Database_edoc.sql` yet. Do Step 1 first.

### Error: "Duplicate column name 'allergies'"
**Solution:** This is normal - the column already exists. Just ignore this error and continue.

### Error: "Duplicate key name"
**Solution:** Foreign key already exists. This is okay, just continue.

## Quick Check

Run this SQL to check if everything is set up:

```sql
SHOW TABLES;
```

You should see all the tables listed above.

