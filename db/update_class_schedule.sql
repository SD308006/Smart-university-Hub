-- Add semester and section columns to class_schedule table
ALTER TABLE class_schedule
ADD COLUMN semester VARCHAR(20) NOT NULL DEFAULT '1st' AFTER department,
ADD COLUMN section VARCHAR(10) NOT NULL DEFAULT 'A' AFTER semester;