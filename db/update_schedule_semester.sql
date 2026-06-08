-- Add semester column to class_schedule table
ALTER TABLE class_schedule
ADD COLUMN semester VARCHAR(20) NOT NULL DEFAULT '1st' AFTER department;
-- Remove section column if it exists
ALTER TABLE class_schedule
DROP COLUMN IF EXISTS section;