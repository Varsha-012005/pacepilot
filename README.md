 PacePilot - AI-Powered Productivity OS
https://img.shields.io/badge/PacePilot-v1.0-blue
https://img.shields.io/badge/PHP-8.0+-purple
https://img.shields.io/badge/MySQL-5.7+-orange
https://img.shields.io/badge/Python-3.8+-green
https://img.shields.io/badge/Hugging%2520Face-Transformers-yellow

PacePilot is an all-in-one productivity system combining task management, habit tracking, goal setting, and media tracking with AI-powered scheduling and insights.

✨ Core Features
Module	Description	AI Integration
 Tasks	Create, edit, delete tasks with priority levels	Natural language parsing, priority classification
 Habits	Track daily/weekly/monthly habits with streaks	Pattern analysis, optimal time prediction
 Goals	Set long-term goals with subtasks & progress tracking	Progress analysis & suggestions
 Media	Track books/articles/videos with spaced repetition	Review scheduling, retention scoring
 Dashboard	Interactive charts & overview of all activities	Task trends, habit frequency, upcoming deadlines
 
 Tech Stack
Backend
PHP 8.0+ - Core application logic
MySQL 5.7+ - Database
Python 3.8+ - AI processing scripts
Hugging Face Transformers - NLP models

Frontend
HTML5, CSS3, JavaScript
Chart.js (visualizations)
Font Awesome 6 (icons)

AI Models
distilbert-base-uncased - Text classification
finiteautomata/bertweet-base-sentiment-analysis - Sentiment analysis

📁 Quick Project Structure
text
pacepilot/
├── ai_integration/
│   ├── habit_engine.py      # Habit analysis & predictions
│   ├── scheduler.py         # Task scheduling algorithms
│   └── task_parser.py       # Natural language parsing
├── docs/
│   ├── schema.sql           # Database structure
│   └── seed.sql             # Sample data
├── auth.php                 # Login/Register system
├── config.php               # Configuration & DB connection
├── dashboard.php            # Main dashboard
├── tasks.php                # Task management
├── habits.php               # Habit tracking
├── goals.php                # Goal setting
├── media.php                # Media management
├── settings.php             # User settings
└── index.php                # Landing page


💾 Database Schema (Core Tables)
-- Users & Authentication
users, sessions, login_attempts

-- Productivity Modules
tasks, habits, habit_completions, goals, goal_tasks

-- Media Tracking
media, media_files, media_reviews
Key Relationships: All tables linked to users(id) with ON DELETE CASCADE

Installation in 5 Steps

Prerequisites
PHP 8.0+, MySQL 5.7+, Python 3.8+
pip, Composer, Web server (Apache/Nginx)

Step 1: Clone & Setup Database

git clone https://github.com/Varsha-012005/pacepilot.git
cd pacepilot
mysql -u root -p < docs/schema.sql    # Create tables
mysql -u root -p pacepilot < docs/seed.sql   # Optional: sample data
Step 2: Configure Database
Edit config.php:

define('DB_HOST', 'localhost');
define('DB_NAME', 'pacepilot');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
Step 3: Install Python Dependencies
pip install transformers torch mysql-connector-python numpy
Step 4: Set Python Path
In config.php:

$pythonPath = 'C:\Users\YourUsername\AppData\Local\Programs\Python\Python311\python.exe';
Step 5: Get Hugging Face Token
Sign up at huggingface.co

Generate token at Settings → Tokens

Update config.php:
define('HF_API_KEY', 'your_new_token_here');

 Security Features
Password hashing with pepper
Session management with CSRF protection
Login attempt limiting (5 attempts, 15-min lockout)
Input sanitization & prepared statements

XSS prevention

 AI Features Explained
1. Natural Language Task Parsing (task_parser.py)
text
Input: "Write 30-min report by Friday"
Output: {
  "task": "Write report",
  "duration": 30,
  "priority": "high",
  "time_suggestion": "morning",
  "sentiment": "neutral"
}
2. Habit Engine (habit_engine.py)
Analyzes completion patterns
Predicts optimal time for new habits
Generates personalized suggestions

3. Smart Scheduler (scheduler.py)
Prioritizes based on deadlines

Considers energy levels (morning/afternoon/evening)
Balances workload across days

 User Flow
Register/Login at index.php
Dashboard overview of all activities
Add Tasks manually or via AI parsing
Track Habits with one-click completion
Set Goals with progress tracking
Manage Media with spaced repetition reviews
View Insights in dashboard charts

🐛 Common Issues & Fixes
Issue	Solution
DB connection failed	Check credentials in config.php
Python script not found	Verify Python path in config.php
Hugging Face error	Check token validity & internet
File upload fails	Check uploads/media/ permissions (755)
