from datetime import date, timedelta

def detect_intent(question: str) -> str:
    """
    Keyword-based intent detection for university chatbot.
    Includes: greetings, thanks, goodbyes, classes, jobs, events, contests, polls, feedback.
    """
    if not question or not isinstance(question, str):
        return "UNKNOWN"

    q = " " + question.lower().strip() + " "  # pad for safer word boundary matching

    # ================= GREETINGS & SMALL TALK =================
    greeting_kw = [
        " hi ", " hello ", " hey ", " hii ", " helo ", " hellooo ", " heya ",
        "good morning", "good afternoon", "good evening", "good day",
        "hi there", "hello there", "hey there", "hey bot", "hi bot",
        "greetings", "greet", "morning", "evening", "afternoon",
        "what's up", "whats up", "wassup", "sup", "yo", " sup ",
        "howdy", "hiya", "hola", "namaste", "aloha",
        "start chat", "new chat", "begin"
    ]
    if any(kw in q for kw in greeting_kw):
        return "GREETING"

    thanks_kw = [
        "thank", "thanks", "thankyou", "thank you", "thank u", "thnx", "thx",
        " ty ", " tysm ", "tyvm", "thnks", "thanku", "thnk u",
        "appreciate", "appreciated", "grateful", "gratitude",
        "thanks a lot", "thank you so much", "many thanks", "thanks alot", "lot of thanks",
        "cheers", "kudos", "awesome", "great help", "helpful", "helped me",
        "much appreciated", "very helpful", "really helped", "you're great"
    ]
    if any(kw in q for kw in thanks_kw):
        return "THANKS"

    goodbye_kw = [
                " bye ", " byee ", " by ", "goodbye", "good bye", "see you", "see ya", " cya ",
        "catch you later", "talk to you later", "ttyl", "later", " l8r ",
        "gotta go", "have to go", "take care", "bye bye", "byebye",
        "until next time", "farewell", "see you soon", "see u soon",
        "peace out", "peace", "signing off", "log off", "exit", "quit",
        "that's all", "thats all", "done here", "i'm done", "im done"
    ]
    if any(kw in q for kw in goodbye_kw):
        return "GOODBYE"

    how_are_you_kw = [
         "how are you", "how r u", "how are u", "how r you",
        "how do you do", "how you doing", "hows it going",
        "how's it going", "how are things", "you okay", "you ok",
        "are you fine", "you alright", "everything ok", "wassup with you"
    ]
    if any(kw in q for kw in how_are_you_kw):
        return "HOW_ARE_YOU"

    who_are_you_kw = [
        "who are you", "what are you", "your name", "who r u", "who ru",
        "what can you do", "what do you do", "how can you help", "how to use",
        "what are your features", "what features", "capabilities", "functions",
        "can you help", "help me", " help ", "assist me", "assistance",
        "what is your purpose", "why are you here", "your purpose",
        "tell me about yourself", "introduce yourself", "about you", "about yourself",
        "what should i ask", "how to use you", "guide me", "instructions",
        "menu", "options", "commands", "what to ask", "what can i ask"
    ]
    if any(kw in q for kw in who_are_you_kw):
        return "WHO_ARE_YOU"
    
    # ================= TODAY OVERVIEW (MOVE UP) =================
    today_overview_kw = [
            "today overview", "today summary", "today schedule overview",
            "today plan", "today agenda", "today what's happening",
            "today's overview", "today events and classes"
    ]
    if any(kw in q for kw in today_overview_kw):
        return "TODAY_OVERVIEW"


    # ================= CLASS SCHEDULE =================
    tomorrow_kw = [
        "next day class", "day after class", "following day class",
        "tomorrow class", "class tomorrow", "classes tomorrow", "tomorrows class",
        "schedule tomorrow", "timetable tomorrow", "lecture tomorrow", "lectures tomorrow",
        "what tomorrow", "tomorrow schedule", "tomorrow timetable",
        "whats tomorrow", "what's on tomorrow", "what is tomorrow", "whats tmrw",
        "do i have class tomorrow", "any class tomorrow", "tomorrow lecture",
        "periods tomorrow", "session tomorrow", "tomorrow ke class"
    ]
    if any(kw in q for kw in tomorrow_kw):
        return "TOMORROW_CLASSES"

    today_kw = [
        "this day class", "right now class", "current class",
        "today class", "todayc class","class today", "classes today", "todays class",
        "schedule today", "timetable today", "lecture today", "lectures today",
        "what today", "today schedule", "today timetable",
        "whats today", "what's on today", "what is today", "whats 2day",
        "do i have class", "any class today", "classes now", "class now",
        "current class", "present class", "ongoing class",
        "periods today", "session today", "aaj ka class", "today ke class"
    ]
    if any(kw in q for kw in today_kw):
        return "TODAY_CLASSES"

    upcoming_classes_kw = [
       "upcoming class", "upcoming classes", "next class", "next classes",
        "future class", "future classes", "coming class", "coming classes",
        "this week class", "week schedule", "weekly schedule", "weekly timetable",
        "class schedule", "my schedule", "my timetable", "show schedule",
        "show timetable", "all classes", "list classes", "when is my class",
        "when are my classes", "next lecture", "upcoming lecture", "future lecture",
        "schedule for", "timetable for", "classes for", "lectures for",
        "what are my classes", "show my classes", "display schedule", "display timetable",
        "view schedule", "view timetable", "check schedule", "check timetable",
        "my class schedule", "my class timetable", "semester schedule",
        "periods schedule", "session schedule", "routine", "class routine"
    ]
    if any(kw in q for kw in upcoming_classes_kw):
        return "UPCOMING_CLASSES"

    # ================= JOBS & APPLICATIONS =================
    my_applications_kw = [
        "my application", "my applications", "application status", "status of my application",
        "job status", "status of application", "applied jobs", "jobs applied",
        "jobs i applied", "where did i apply", "track application", "track my application",
        "check application", "check my application", "application history", "my job application",
        "applications i submitted", "submitted applications", "jobs applied to",
        "application tracking", "application progress", "job application status",
        "status of job application", "how many applied", "applied for what",
        "which jobs applied", "show applications", "list applications", "view applications",
        "see my applications", "my job applications", "application list"
    ]
    if any(kw in q for kw in my_applications_kw):
        return "MY_APPLICATIONS"

    job_deadline_kw = [
         "job deadline", "application deadline", "last date to apply", "last date for application",
        "when is deadline", "deadline for job", "apply by when", "when to apply by",
        "job closing date", "application closing", "last date apply", "final date",
        "expiring jobs", "jobs expiring", "deadline approaching", "deadline near",
        "urgent jobs", "apply soon", "closing soon", "ending soon",
        "deadline today", "deadline tomorrow", "deadline this week",
        "time left to apply", "how much time", "when does it close",
        "before when", "submission deadline", "due date", "expiry date"
    ]
    if any(kw in q for kw in job_deadline_kw):
        return "JOB_DEADLINE"

    total_jobs_kw = [
         "how many job", "total job", "number of job", "count job",
        "job count", "available job", "jobs available", "job opening",
        "how much job", "all job", "job vacancies", "vacancy count",
        "openings available", "total opening", "total vacancies", "total positions",
        "how many opening", "how many position", "how many vacancy",
        "count of jobs", "number of opening", "number of vacancy",
        "kitne job", "total opportunities", "opportunities count"
    ]
    if any(kw in q for kw in total_jobs_kw):
        return "TOTAL_JOBS"

    show_jobs_kw = [
        "show job", "list job", "display job", "view job", "see job",
        "latest job", "recent job", "new job", "job posting", "fresh job",
        "job listing", "job opportunities", "current job", "open position",
        "find job", "search job", "looking for job", "job opening", "get job",
        "internship", "placement", "career opportunity", "hiring", "jobs hiring",
        "recruitment", "vacancies", "job vacancy", "available position",
        "what jobs", "which jobs", "all jobs", "jobs list", "job board",
        "campus placement", "campus recruitment", "campus hiring",
        "off campus", "companies hiring", "who is hiring", "openings list",
        "opportunities list", "part time job", "full time job", "freelance"
    ]
    if any(kw in q for kw in show_jobs_kw):
        return "SHOW_JOBS"

    # ================= EVENTS & ACTIVITIES =================
    cultural_events_kw = [
       "cultural event", "cultural activity", "fest", "festival", "celebration",
        "cultural fest", "college fest", "university fest", "annual day", "annual function",
        "cultural program", "cultural show", "cultural competition", "cultural night",
        "dance event", "music event", "art event", "drama event", "singing event",
        "theatre event", "performance event", "stage show", "cultural show",
        "talent show", "variety show", "ethnic day", "traditional event",
        "diwali event", "holi event", "christmas event", "new year event",
        "freshers", "freshers party", "farewell", "farewell party"
    ]
    if any(kw in q for kw in cultural_events_kw):
        return "CULTURAL_EVENTS"

    club_events_kw = [
         "club event", "club activity", "club meeting", "club program", "club session",
        "student club", "tech club", "coding club", "robotics club", "innovation club",
        "sports club", "literary club", "debate club", "music club", "dance club",
        "art club", "photography club", "drama club", "chess club", "gaming club",
        "quiz club", "club schedule", "club calendar", "club registration",
        "join club", "club membership", "astronomy club", "nature club",
        "nss", "ncc", "rotaract", "ieee", "acm", "society event"
    ]
    if any(kw in q for kw in club_events_kw):
        return "CLUB_EVENTS"

 
    today_event_kw = [
            "today event","todays event" ,"events today","event today", "happening today", "what event today",
            "what's on today", "any event today", "today's events", "event list today",
            "display today's events", "show today's events", "event happening today",
            "seminar today", "webinar today", "workshop today", "guest lecture today",
            "cultural event today", "sports event today", "club event today",
            "conference today", "festival today", "college fest today", "university fest today"
     ]
    if any(kw in q for kw in today_event_kw):
        return "TODAY_EVENTS"

    tomorrow_event_kw = [
    "tomorrow event", "events tomorrow", "what event tomorrow",
    "what's on tomorrow", "any event tomorrow", "tomorrow's events",
    "display tomorrow's events", "show tomorrow's events",
    "seminar tomorrow", "webinar tomorrow", "workshop tomorrow",
    "guest lecture tomorrow", "cultural event tomorrow",
    "sports event tomorrow", "club event tomorrow", "conference tomorrow"
    ]
    if any(kw in q for kw in tomorrow_event_kw):
        return "TOMORROW_EVENTS"

    event_kw = [
        "upcoming event", "future event",
        "seminar", "workshop", "webinar", "conference", "symposium",
        "university event", "college event", "department event", "happening",
        "what's on", "whats on", "event schedule", "coming event",
        "event calendar", "event list", "show events", "list events", "display events",
        "this week event", "this month event", "any event", 
        "guest lecture", "guest speaker", "orientation", "induction",
        "tech talk", "technical event", "non technical event",
        "sports event", "sports day", "athletic", "tournament",
        "exhibition", "expo", "fair", "function", "ceremony"
    ]
    if any(kw in q for kw in event_kw):
        return "UPCOMING_EVENTS"
    
    # ================= CONTESTS & COMPETITIONS =================
    coding_contest_kw = [
         "coding contest", "programming contest", "hackathon", "code competition",
        "coding competition", "programming competition", "algorithm contest",
        "competitive programming", "cp contest", "codeathon", "tech contest",
        "coding challenge", "programming challenge", "developer contest",
        "hack challenge", "hack event", "hack competition", "code sprint",
        "algorithmic challenge", "data structure contest", "leetcode contest",
        "codechef", "codeforces", "coding round", "programming round"
    ]
    if any(kw in q for kw in coding_contest_kw):
        return "CODING_CONTESTS"
    
    today_contest_kw = [
    "contest today", "contests today", "today's contest", "today's contests","todays contest",
    "ongoing contest today", "happening contest today", "register contest today",
    "join contest today", "participate contest today", "quiz contest today",
    "coding contest today", "programming contest today", "hackathon today",
    "competition today", "algorithm contest today", "cp contest today"
    ]
    if any(kw in q for kw in today_contest_kw):
        return "TODAY_CONTESTS"

    tomorrow_contest_kw = [
        "contest tomorrow", "contests tomorrow", "tomorrow's contest","tomorrow contest",
        "tomorrow's contests", "coding contest tomorrow",
        "programming contest tomorrow", "hackathon tomorrow",
        "competition tomorrow"
    ]
    if any(kw in q for kw in tomorrow_contest_kw):
        return "TOMORROW_CONTESTS"

    contest_kw = [
        "competition", "competitions", "compete",
        "upcoming contest", "future contest", "coming contest",
        "contest list", "show contest", "active contest", "list contest",
        "contest schedule", "live contest",
        "quiz competition", "debate competition", "sports competition",
        "any contest", "what contest", "which contest", 
         "contest this week", "register contest",
        "join contest", "participate contest", "contest registration"
    ]
    if any(kw in q for kw in contest_kw):
        return "UPCOMING_CONTESTS"

    # ================= POLLS & SURVEYS =================
 

    
    today_poll_kw = [
    "poll today", "polls today", "todays polls", "today's poll", "todays polls",
    "active poll today", "ongoing poll today", "vote today", "voting today",
    "student poll today", "feedback survey today", "opinion poll today", 
    "questionnaire today", "cast vote today", "participate poll today"
    ]
    if any(kw in q for kw in today_poll_kw):
        return "TODAY_POLLS"

    upcoming_poll_kw = [
    "upcoming poll", "upcoming polls", "future poll", "future polls",
    "poll coming", "poll next", "next poll", "poll after", "polls later"
    ]

    if any(kw in q for kw in upcoming_poll_kw):
        return "UPCOMING_POLLS"




    tomorrow_poll_kw = [
        "poll tomorrow", "polls tomorrow", "tomorrow's poll",
        "tomorrow's polls", "active poll tomorrow", "ongoing poll tomorrow",
        "vote tomorrow", "voting tomorrow", "student poll tomorrow"
    ]
    if any(kw in q for kw in tomorrow_poll_kw):
        return "TOMORROW_POLLS"
    
    poll_kw = [
                "poll", "polls", "vote", "voting", "survey", "surveys", "ballot",
        "active poll", "current poll",
        "what are we voting", "student poll", "latest poll", "new poll",
        "poll list", "show poll", "available poll", "take poll", "see poll",
        "participate poll", "vote now", "cast vote", "student survey",
        "feedback survey", "opinion poll", "questionnaire", 
        "any poll", "which poll", "what poll", "give vote", "voting on",
        "opinion needed", "vote for", "voting for", "poll question",
        "online poll", "student opinion", "campus poll"
    ]
    if any(kw in q for kw in poll_kw):
        return "ACTIVE_POLLS"




    return "UNKNOWN"
