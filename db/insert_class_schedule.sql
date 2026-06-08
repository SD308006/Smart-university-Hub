-- Adding class schedule data to university_hub(3) database
USE university_hub;

-- Converting the schedule data with proper date and time format
INSERT INTO class_schedule (course_name, department, teacher_name, schedule_date, start_time, end_time, room) VALUES
-- Sunday Classes
('Software Construction Process', 'CSE', 'SCP', '2025-10-06', '08:30:00', '09:55:00', 'R-312'),
('Software Project Management', 'CSE', 'SHP', '2025-10-06', '08:30:00', '09:55:00', 'R-412'),
('Basic Java', 'CSE', 'BJ', '2025-10-06', '08:30:00', '09:55:00', 'R-413'),
('Knowledge Management', 'CSE', 'KMA', '2025-10-06', '08:30:00', '09:55:00', 'R-412'),
('Programming Concepts', 'CSE', 'PCM', '2025-10-06', '10:00:00', '11:25:00', 'R-214'),
('Research Project', 'CSE', 'RPT', '2025-10-06', '10:00:00', '11:25:00', 'R-117'),
('Knowledge Management Advanced', 'CSE', 'KMA', '2025-10-06', '11:30:00', '12:55:00', 'R-301'),
('Software Requirements Specification', 'CSE', 'SRS', '2025-10-06', '13:00:00', '14:25:00', 'R-117'),

-- Monday Classes
('Software Construction Process', 'CSE', 'SHP', '2025-10-07', '08:30:00', '09:55:00', 'R-312'),
('Social Software', 'SSW', 'MSK', '2025-10-07', '08:30:00', '09:55:00', 'R-501'),
('Physics', 'PHY', 'MI', '2025-10-07', '08:30:00', '09:55:00', 'R-117'),
('Programming Concepts', 'CSE', 'PCM', '2025-10-07', '11:30:00', '12:55:00', 'R-310'),
('Mathematics', 'MAT', 'MSU', '2025-10-07', '08:30:00', '09:55:00', 'R-412'),
('Research Project', 'CSE', 'RPT', '2025-10-07', '10:00:00', '11:25:00', 'R-117'),

-- Tuesday Classes
('Mathematics', 'MAT', 'RCG', '2025-10-08', '08:30:00', '09:55:00', 'R-312'),
('Mobile Development', 'CSE', 'MM', '2025-10-08', '08:30:00', '09:55:00', 'R-312'),
('Programming Concepts', 'CSE', 'PCM', '2025-10-08', '11:30:00', '12:55:00', 'R-117'),
('Programming Advanced', 'CSE', 'PCM', '2025-10-08', '11:30:00', '12:55:00', 'R-310'),
('Research Project', 'CSE', 'RPT', '2025-10-08', '10:00:00', '11:25:00', 'R-117'),
('Knowledge Management', 'CSE', 'KMA', '2025-10-08', '11:30:00', '12:55:00', 'R-117'),

-- Wednesday Classes
('Programming Concepts', 'CSE', 'PCM', '2025-10-09', '08:30:00', '09:55:00', 'R-312'),
('Software Project Management', 'CSE', 'SHP', '2025-10-09', '08:30:00', '09:55:00', 'R-310'),
('Statistics', 'STA', 'MSU', '2025-10-09', '08:30:00', '09:55:00', 'R-412'),
('Algorithm Analysis', 'CSE', 'AAD', '2025-10-09', '11:30:00', '12:55:00', 'R-301'),
('Software Requirements Specification', 'CSE', 'SRS', '2025-10-09', '08:30:00', '09:55:00', 'R-117'),
('Knowledge Management Advanced', 'CSE', 'KMA', '2025-10-09', '11:30:00', '12:55:00', 'R-309'),

-- Thursday Classes
('Physics', 'PHY', 'MI', '2025-10-10', '08:30:00', '09:55:00', 'R-412'),
('Knowledge Management', 'CSE', 'KMA', '2025-10-10', '08:30:00', '09:55:00', 'R-309'),
('Programming Concepts', 'CSE', 'PCM', '2025-10-10', '11:30:00', '12:55:00', 'R-412'),
('Project Planning', 'CSE', 'PRP', '2025-10-10', '11:30:00', '12:55:00', 'R-301'),
('Research Project', 'CSE', 'RPT', '2025-10-10', '10:00:00', '11:25:00', 'R-309'),
('Mobile Internet', 'CSE', 'MIJ', '2025-10-10', '11:30:00', '12:55:00', 'R-412'),
('Blockchain', 'CSE', 'BH', '2025-10-10', '08:30:00', '09:55:00', 'R-117');

-- Note: The dates are set starting from October 6, 2025 (Sunday)
-- You can adjust these dates as needed for your schedule