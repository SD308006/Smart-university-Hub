# Database Role Setup Guide

## Recommended Database Schema

### Table: `admin_log`

The `role` column should be defined as follows:

#### Option 1: VARCHAR (Recommended for flexibility)
```sql
ALTER TABLE admin_log 
MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'employee_admin';
```

#### Option 2: ENUM (More restrictive, better for data integrity)
```sql
ALTER TABLE admin_log 
MODIFY COLUMN role ENUM(
    'superadmin',
    'admin',
    'job_manager',
    'schedule_manager',
    'event_manager',
    'contest_manager',
    'poll_manager',
    'content_manager',
    'student_affairs',
    'university_staff',
    'employee_admin'
) NOT NULL DEFAULT 'employee_admin';
```

### Recommended Role Values

1. **superadmin** - Full system access, can manage all admins
2. **admin** - General admin (if needed for future use)
3. **job_manager** - Manages jobs and applications (requires company_name)
4. **schedule_manager** - Manages class schedules
5. **event_manager** - Manages events
6. **contest_manager** - Manages contests
7. **poll_manager** - Manages polls
8. **content_manager** - Manages content
9. **student_affairs** - Student affairs management
10. **university_staff** - University staff (legacy, same as schedule_manager)
11. **employee_admin** - Employee admin (legacy, same as job_manager)

### Migration SQL Script

```sql
-- Update existing admin_log table
-- Make sure role column exists and has proper type

-- If role column doesn't exist:
ALTER TABLE admin_log 
ADD COLUMN role VARCHAR(50) NOT NULL DEFAULT 'employee_admin' AFTER admin_pass;

-- If role column exists but needs updating:
ALTER TABLE admin_log 
MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'employee_admin';

-- Add other columns if they don't exist
ALTER TABLE admin_log 
ADD COLUMN IF NOT EXISTS company_name VARCHAR(255) NULL AFTER role,
ADD COLUMN IF NOT EXISTS created_by INT NULL AFTER company_name,
ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER created_by;

-- Create a superadmin account (if none exists)
-- Replace 'your_password' with a secure password
INSERT INTO admin_log (admin_name, admin_pass, role, company_name)
SELECT 'superadmin', '$2y$10$YourHashedPasswordHere', 'superadmin', 'System'
WHERE NOT EXISTS (
    SELECT 1 FROM admin_log WHERE role = 'superadmin'
);

-- Update existing admins to have proper roles (if needed)
-- Example: Set default role for admins without a role
UPDATE admin_log 
SET role = 'employee_admin' 
WHERE role IS NULL OR role = '';
```

### Security Notes

1. **Never allow non-superadmins to create/edit superadmin accounts**
2. **Prevent superadmins from demoting themselves**
3. **Always validate role assignments server-side**
4. **Use prepared statements to prevent SQL injection**
5. **Hash all passwords using `password_hash()` with PASSWORD_DEFAULT**

### Testing Checklist

- [ ] Verify superadmin can access all modules
- [ ] Verify other roles have limited access
- [ ] Verify non-superadmins cannot access admin_management
- [ ] Verify non-superadmins cannot access users.php
- [ ] Verify superadmin cannot demote themselves
- [ ] Verify superadmin accounts cannot be deleted
- [ ] Test role-based menu visibility


