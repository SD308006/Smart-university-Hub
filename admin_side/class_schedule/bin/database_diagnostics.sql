-- ================================================================
-- DATABASE DIAGNOSTICS & VERIFICATION SCRIPT
-- University Hub - Class Schedule Module
-- ================================================================

-- 1. CHECK TABLE SCHEMA
-- Verify schedule_date is DATE type (should be)
DESCRIBE class_schedule;

-- 2. CHECK CURRENT SERVER DATE
SELECT 
    CURDATE() AS current_date,
    NOW() AS current_datetime;

-- 3. COUNT ALL SCHEDULES
SELECT 
    COUNT(*) AS total_schedules
FROM class_schedule;

-- 4. COUNT PAST vs FUTURE SCHEDULES
SELECT 
    COUNT(CASE WHEN schedule_date < CURDATE() THEN 1 END) AS past_schedules,
    COUNT(CASE WHEN schedule_date = CURDATE() THEN 1 END) AS today_schedules,
    COUNT(CASE WHEN schedule_date > CURDATE() THEN 1 END) AS future_schedules
FROM class_schedule;

-- 5. LIST ALL SCHEDULES (ordered by date, most recent first)
SELECT 
    id,
    course_name,
    department,
    teacher_name,
    schedule_date,
    DATE_FORMAT(start_time, '%h:%i %p') AS start_time_formatted,
    DATE_FORMAT(end_time, '%h:%i %p') AS end_time_formatted,
    room,
    semester,
    created_at,
    CASE 
        WHEN schedule_date < CURDATE() THEN 'PAST'
        WHEN schedule_date = CURDATE() THEN 'TODAY'
        ELSE 'FUTURE'
    END AS status
FROM class_schedule
ORDER BY schedule_date DESC, start_time
LIMIT 50;

-- 6. LIST ONLY FUTURE SCHEDULES (what students will see)
SELECT 
    id,
    course_name,
    department,
    schedule_date,
    DATE_FORMAT(start_time, '%h:%i %p') AS start_time,
    DATE_FORMAT(end_time, '%h:%i %p') AS end_time,
    room,
    semester
FROM class_schedule
WHERE schedule_date >= CURDATE()
ORDER BY schedule_date, start_time;

-- 7. GROUP BY DATE (to see distribution)
SELECT 
    schedule_date,
    COUNT(*) AS classes_count,
    GROUP_CONCAT(course_name SEPARATOR ', ') AS courses
FROM class_schedule
GROUP BY schedule_date
ORDER BY schedule_date DESC
LIMIT 20;

-- 8. TEST DATE COMPARISON (troubleshooting)
SELECT 
    '2026-01-19' AS test_date,
    CURDATE() AS current_date,
    ('2026-01-19' >= CURDATE()) AS is_future_or_today,
    ('2026-01-29' >= CURDATE()) AS next_day_check;

-- ================================================================
-- NOTES:
-- - schedule_date is already DATE type (verified)
-- - No schema changes needed
-- - No data migration needed
-- - Student views filter with: WHERE schedule_date >= CURDATE()
-- - Admin views show all dates (no date filter)
-- ================================================================

