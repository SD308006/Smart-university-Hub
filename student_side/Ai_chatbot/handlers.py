from datetime import date, datetime, timedelta, time

from db import get_db_connection
def get_day_range(target_date):
    start_dt = datetime.combine(target_date, time.min)
    end_dt = datetime.combine(target_date, time.max)
    return start_dt, end_dt

# -------------------------------
# Classes
# -------------------------------
def _handle_classes_for_day(target_date, title):
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)
    cursor.execute("""
        SELECT course_name, start_time, end_time, room
        FROM class_schedule
        WHERE schedule_date = %s
        ORDER BY start_time
    """, (target_date,))
    rows = cursor.fetchall()
    cursor.close()
    conn.close()

    if not rows:
        return f"📚 No classes on {target_date}."

    reply = f"📚 **{title}:**\n"
    for r in rows:
        reply += f"- {r['course_name']} ({r['start_time']} – {r['end_time']}) in room {r['room']}\n"
    return reply

def handle_today_classes():
    return _handle_classes_for_day(date.today(), "Today's Classes")

def handle_tomorrow_classes():
    return _handle_classes_for_day(date.today() + timedelta(days=1), "Tomorrow's Classes")

def handle_upcoming_classes(days_ahead=7):
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)
    today = date.today()
    end_day = today + timedelta(days=days_ahead)
    cursor.execute("""
        SELECT course_name, schedule_date, start_time, end_time, room
        FROM class_schedule
        WHERE schedule_date BETWEEN %s AND %s
        ORDER BY schedule_date, start_time
    """, (today, end_day))
    rows = cursor.fetchall()
    cursor.close()
    conn.close()

    if not rows:
        return f"📚 No upcoming classes in the next {days_ahead} days."

    reply = "📚 **Upcoming Classes:**\n"
    for r in rows:
        reply += f"- {r['course_name']} on {r['schedule_date']} ({r['start_time']} – {r['end_time']}) in room {r['room']}\n"
    return reply

# -------------------------------
# Events
# -------------------------------



def _handle_events_for_day(target_date, title):
    start_dt, end_dt = get_day_range(target_date)

    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)

    cursor.execute("""
        SELECT title, category, start, end
        FROM events
        WHERE start <= %s AND end >= %s
        ORDER BY start
    """, (end_dt, start_dt))

    rows = cursor.fetchall()
    cursor.close()
    conn.close()

    if not rows:
        return f"🎉 No events on {target_date}."

    reply = f"🎉 **{title}:**\n"
    for r in rows:
        reply += f"- {r['title']} ({r['category']})\n"
    return reply

def handle_today_events():
    return _handle_events_for_day(date.today(), "Today's Events")

def handle_tomorrow_events():
    return _handle_events_for_day(date.today() + timedelta(days=1), "Tomorrow's Events")


def handle_upcoming_events(days=7):
    today = date.today()
    end_day = today + timedelta(days=days)

    start_dt = datetime.combine(today, time.min)
    end_dt = datetime.combine(end_day, time.max)

    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)

    cursor.execute("""
        SELECT title, category, start, end
        FROM events
        WHERE start <= %s AND end >= %s
        ORDER BY start
    """, (end_dt, start_dt))

    rows = cursor.fetchall()
    cursor.close()
    conn.close()

    if not rows:
        return "🎉 No upcoming events."

    reply = "🎉 **Upcoming Events:**\n"
    for r in rows:
        reply += f"- {r['title']} ({r['start']} → {r['end']})\n"
    return reply


# -------------------------------
# Contests
# -------------------------------
def _handle_contests_for_day(target_date, title):
    start_dt = datetime.combine(target_date, time.min)
    end_dt = datetime.combine(target_date, time.max)

    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)

    cursor.execute("""
        SELECT sr_no, link, status, start_datetime, end_datetime
        FROM contests
        WHERE start_datetime <= %s AND end_datetime >= %s
        ORDER BY start_datetime
    """, (end_dt, start_dt))

    rows = cursor.fetchall()
    cursor.close()
    conn.close()

    if not rows:
        return f"🏆 No contests on {target_date}."

    reply = f"🏆 **{title}:**\n"
    for r in rows:
        reply += f"- Contest {r['sr_no']} ({r['status']}): {r['link']} from {r['start_datetime']} to {r['end_datetime']}\n"
    return reply


def handle_today_contests():
    return _handle_contests_for_day(date.today(), "Today's Contests")


def handle_tomorrow_contests():
    return _handle_contests_for_day(date.today() + timedelta(days=1), "Tomorrow's Contests")


def handle_upcoming_contests(days_ahead=7):
    today = date.today()
    end_day = today + timedelta(days=days_ahead)
    start_dt = datetime.combine(today, time.min)
    end_dt = datetime.combine(end_day, time.max)

    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)
    cursor.execute("""
        SELECT sr_no, link, status, start_datetime, end_datetime
        FROM contests
        WHERE start_datetime <= %s AND end_datetime >= %s
        ORDER BY start_datetime
    """, (end_dt, start_dt))
    rows = cursor.fetchall()
    cursor.close()
    conn.close()

    if not rows:
        return f"🏆 No upcoming contests in the next {days_ahead} days."

    reply = f"🏆 **Upcoming Contests ({today} → {end_day}):**\n"
    for r in rows:
        reply += f"- Contest {r['sr_no']} ({r['status']}): {r['link']} from {r['start_datetime']} to {r['end_datetime']}\n"
    return reply


# -------------------------------
# Polls
# -------------------------------
def _handle_polls_for_day(target_date, title):
    start_dt = target_date
    end_dt = target_date

    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)

    cursor.execute("""
        SELECT title, start_date, end_date
        FROM polls
        WHERE start_date <= %s AND end_date >= %s
        ORDER BY start_date
    """, (end_dt, start_dt))

    rows = cursor.fetchall()
    cursor.close()
    conn.close()

    if not rows:
        return f"📊 No polls on {target_date}."

    reply = f"📊 **{title}:**\n"
    for r in rows:
        reply += f"- {r['title']} ({r['start_date']} → {r['end_date']})\n"
    return reply


def handle_today_polls():
    return _handle_polls_for_day(date.today(), "Today's Polls")


def handle_tomorrow_polls():
    return _handle_polls_for_day(date.today() + timedelta(days=1), "Tomorrow's Polls")


def handle_upcoming_polls(days_ahead=7):
    today = date.today()
    end_day = today + timedelta(days=days_ahead)

    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)
    cursor.execute("""
        SELECT title, start_date, end_date
        FROM polls
        WHERE start_date <= %s AND end_date >= %s
        ORDER BY start_date
    """, (end_day, today))
    rows = cursor.fetchall()
    cursor.close()
    conn.close()

    if not rows:
        return f"📊 No upcoming polls in the next {days_ahead} days."

    reply = f"📊 **Upcoming Polls ({today} → {end_day}):**\n"
    for r in rows:
        reply += f"- {r['title']} ({r['start_date']} → {r['end_date']})\n"
    return reply


# -------------------------------
# Jobs & Applications
# -------------------------------
def handle_jobs(intent=None):
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)
    today = date.today()
    
    # If asking about deadlines, show only jobs with upcoming deadlines
    if intent == "JOB_DEADLINE":
        cursor.execute("""
            SELECT id, title, company_name, category, location, deadline, salary
            FROM jobs 
            WHERE deadline >= %s
            ORDER BY deadline ASC
        """, (today,))
        title_msg = "💼 **Jobs with Upcoming Deadlines:**"
    else:
        # Show all active jobs (deadline not passed)
        cursor.execute("""
            SELECT id, title, company_name, category, location, deadline, salary
            FROM jobs 
            WHERE deadline >= %s
            ORDER BY deadline ASC, created_at DESC
        """, (today,))
        title_msg = "💼 **Available Jobs:**"
    
    rows = cursor.fetchall()
    cursor.close()
    conn.close()

    if not rows:
        if intent == "JOB_DEADLINE":
            return "⏰ No jobs with upcoming deadlines found."
        return "💼 No available jobs found at the moment."

    reply = f"{title_msg}\n"
    reply += f"📊 Total: {len(rows)} job(s)\n\n"
    
    for r in rows:
        deadline_str = r['deadline'].strftime('%B %d, %Y') if isinstance(r['deadline'], date) else str(r['deadline'])
        salary_info = f" | Salary: {r['salary']}" if r.get('salary') else ""
        reply += f"**{r['title']}**\n"
        reply += f"   🏢 Company: {r['company_name']}\n"
        reply += f"   📍 Location: {r['location']} | Category: {r['category']}{salary_info}\n"
        reply += f"   ⏰ Deadline: {deadline_str}\n\n"
    
    return reply.strip()

def handle_total_jobs():
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)
    today = date.today()
    
    cursor.execute("""
        SELECT COUNT(*) as total
        FROM jobs 
        WHERE deadline >= %s
    """, (today,))
    
    result = cursor.fetchone()
    total = result['total'] if result else 0
    cursor.close()
    conn.close()
    
    if total == 0:
        return "💼 There are currently **0 available jobs**."
    
    return f"💼 There are currently **{total} available job(s)** with upcoming deadlines."

def handle_applications(student_id=None):
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)
    
    # JOIN with jobs table to get job details, filter by student_id if provided
    if student_id:
        cursor.execute("""
            SELECT a.id, a.student_id, a.status, a.applied_at,
                   j.title as job_title, j.company_name, j.deadline as job_deadline
            FROM applications a
            LEFT JOIN jobs j ON a.job_id = j.id
            WHERE a.student_id = %s
            ORDER BY a.applied_at DESC
        """, (student_id,))
    else:
        cursor.execute("""
            SELECT a.id, a.student_id, a.status, a.applied_at,
                   j.title as job_title, j.company_name, j.deadline as job_deadline
            FROM applications a
            LEFT JOIN jobs j ON a.job_id = j.id
            ORDER BY a.applied_at DESC
        """)
    
    rows = cursor.fetchall()
    cursor.close()
    conn.close()

    if not rows:
        return "📄 No applications found."

    reply = "📄 **My Applications:**\n"
    reply += f"📊 Total: {len(rows)} application(s)\n\n"
    
    # Status emoji mapping for better visualization
    status_emoji = {
        'Pending': '⏳',
        'Accepted': '✅',
        'Rejected': '❌',
        'Under Review': '👀',
        'Interview Scheduled': '📅'
    }
    
    for r in rows:
        status_icon = status_emoji.get(r['status'], '📋')
        applied_date = r['applied_at']
        if isinstance(applied_date, datetime):
            applied_str = applied_date.strftime('%B %d, %Y at %I:%M %p')
        elif isinstance(applied_date, date):
            applied_str = applied_date.strftime('%B %d, %Y')
        else:
            applied_str = str(applied_date)
        
        job_info = f"{r.get('job_title', 'Unknown Job')} at {r.get('company_name', 'Unknown Company')}" if r.get('job_title') else "Unknown Job"
        
        reply += f"**Application #{r['id']}:**\n"
        reply += f"   💼 {job_info}\n"
        reply += f"   {status_icon} Status: {r['status']}\n"
        reply += f"   📅 Applied: {applied_str}\n\n"
    
    return reply.strip()


# -------------------------------
# Small Talk
# -------------------------------
def handle_small_talk(intent):
    responses = {
        "GREETING": "👋 Hello! How can I help you today?",
        "THANKS": "😊 You're welcome!",
        "GOODBYE": "👋 Goodbye! Have a nice day!",
        "HOW_ARE_YOU": "🤖 I'm a bot, always ready to assist you! How about you?",
        "WHO_ARE_YOU": "🤖 I'm your University Assistant Bot. I can help with classes, events, jobs, contests, and polls."
    }
    return responses.get(intent, "🤖 I didn't understand that.")


# -------------------------------
# Today Overview
# -------------------------------
def handle_today_overview():
    events = handle_today_events()
    classes = handle_today_classes()
    polls = handle_today_polls()

    reply = f"📅 **Today's Overview ({date.today()})**\n\n"
    reply_parts = []

    if events:
        reply_parts.append(events)
    if classes:
        reply_parts.append(classes)
    if polls:
        reply_parts.append(polls)

    if not reply_parts:
        reply += "✅ You have no events, classes, or polls today."
    else:
        reply += "\n".join(reply_parts)

    return reply
