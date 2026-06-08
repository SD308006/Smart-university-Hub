# server.py
from flask import Flask, request, jsonify
from flask_cors import CORS

from intent_detector import detect_intent
from handlers import (
    handle_small_talk,

    # ===== CLASSES =====
    handle_today_classes,
    handle_tomorrow_classes,
    handle_upcoming_classes,

    # ===== EVENTS =====
    handle_today_events,
    handle_tomorrow_events,
    handle_upcoming_events,

    # ===== CONTESTS =====
    handle_today_contests,
    handle_tomorrow_contests,
    handle_upcoming_contests,

    # ===== POLLS =====
    handle_today_polls,
    handle_tomorrow_polls,
    handle_upcoming_polls,

    # ===== JOBS =====
    handle_jobs,
    handle_applications,
    handle_total_jobs,

    # ===== OVERVIEW =====
    handle_today_overview
)

app = Flask(__name__)
CORS(app)

@app.route("/")
def index():
    return "University Chatbot API is running."

@app.route("/chat", methods=["POST"])
def chat():
    data = request.get_json()
    if not data or "message" not in data:
        return jsonify({"error": "No message provided"}), 400

    intent = detect_intent(data["message"])

    # ================= CLASSES =================
    if intent == "TODAY_CLASSES":
        reply = handle_today_classes()

    elif intent == "TOMORROW_CLASSES":
        reply = handle_tomorrow_classes()

    elif intent == "UPCOMING_CLASSES":
        reply = handle_upcoming_classes()

    # ================= EVENTS =================
    elif intent == "TODAY_EVENTS":
        reply = handle_today_events()

    elif intent == "TOMORROW_EVENTS":
        reply = handle_tomorrow_events()

    elif intent in ["UPCOMING_EVENTS", "CULTURAL_EVENTS", "CLUB_EVENTS"]:
        reply = handle_upcoming_events()

    # ================= CONTESTS =================
    elif intent == "TODAY_CONTESTS":
        reply = handle_today_contests()

    elif intent == "TOMORROW_CONTESTS":
        reply = handle_tomorrow_contests()

    elif intent in ["UPCOMING_CONTESTS", "CODING_CONTESTS"]:
        reply = handle_upcoming_contests()

    # ================= POLLS =================
    elif intent == "TODAY_POLLS":
        reply = handle_today_polls()

    elif intent == "TOMORROW_POLLS":
        reply = handle_tomorrow_polls()

    elif intent in ["ACTIVE_POLLS", "UPCOMING_POLLS"]:
        reply = handle_upcoming_polls()

    # ================= JOBS =================
    elif intent in ["SHOW_JOBS", "JOB_DEADLINE"]:
        reply = handle_jobs(intent)

    elif intent == "TOTAL_JOBS":
        reply = handle_total_jobs()

    elif intent == "MY_APPLICATIONS":
        student_id = data.get('student_id')  # Get student_id from request if provided
        reply = handle_applications(student_id)

    # ================= OVERVIEW =================
    elif intent == "TODAY_OVERVIEW":
        reply = handle_today_overview()

    # ================= SMALL TALK =================
    elif intent in ["GREETING", "THANKS", "GOODBYE", "HOW_ARE_YOU", "WHO_ARE_YOU"]:
        reply = handle_small_talk(intent)

    else:
        reply = "🤖 Sorry, I didn't understand that."

    return jsonify({
        "intent": intent,
        "reply": reply
    })


if __name__ == "__main__":
    app.run(debug=True)
