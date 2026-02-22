# 🧭 PacePilot - AI-Powered Productivity OS

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

PacePilot is a comprehensive, all-in-one productivity platform that combines task management, habit tracking, goal setting, and media learning with intelligent AI-powered scheduling. Built during an internship, this project demonstrates full-stack development with integrated machine learning capabilities.

![PacePilot Dashboard]<img width="1920" height="975" alt="Screenshot 2026-02-22 183218" src="https://github.com/user-attachments/assets/15934132-37fb-432e-85a0-dec9f5bf8969" />
<img width="1920" height="969" alt="Screenshot 2026-02-22 183346" src="https://github.com/user-attachments/assets/48386af6-9482-4496-96e7-07db4769ad1e" />


## ✨ Features

###  Smart Task Management
- Create tasks with natural language input (e.g., "Write a 30-minute report about the project by Friday")
- AI-powered priority classification (high/medium/low)
- Automatic duration estimation and time suggestions
- Due date tracking and completion status

###  Habit Tracker
- Track daily, weekly, or monthly habits
- Streak counting and maintenance
- AI-powered optimal time suggestions for new habits
- Habit analysis with personalized recommendations
- Visual progress indicators

###  Goal Setting
- Create goals with target dates
- Break goals down into manageable tasks
- Track progress with visual progress bars
- Goal analysis with completion statistics

### Media Learning System
- Track books, articles, videos, podcasts, and courses
- Spaced repetition review system (stages 1-5)
- Retention scoring (1-5 scale)
- File attachments for documents (PDF, images, text)
- Review scheduling with intelligent intervals

###  AI Integration
- Natural language task parsing using Hugging Face models
- Sentiment analysis for task emotional tone
- Habit pattern analysis and recommendations
- Optimal time prediction for new habits
- Smart scheduling based on energy profiles

## Tech Stack

### Backend
- **PHP** (>=7.4) - Core application logic
- **MySQL** - Database management
- **Python 3** - AI/ML integration scripts
- **Hugging Face Transformers** - NLP models

### Frontend
- **HTML5** - Structure
- **CSS3** - Styling with custom properties/variables
- **JavaScript** - Interactive features and AJAX calls
- **Chart.js** - Data visualization

### AI/ML Models
- **distilbert-base-uncased** - Text classification for priority analysis
- **bertweet-base-sentiment-analysis** - Sentiment analysis for tasks
- Custom Python scripts for habit analysis and scheduling

## 📁 Project Structure

pacepilot/

├── ai_integration/ # Python AI scripts

│ ├── habit_engine.py # Habit analysis and prediction

│ ├── scheduler.py # Smart task scheduling

│ └── task_parser.py # Natural language task parsing

├── assets/ # CSS, JS files

├── docs/ # Documentation

│ ├── PacePilot.docx # Project overview

│ ├── schema.sql # Database schema

│ └── seed.sql # Sample data

├── auth.php # Authentication system

├── config.php # Configuration file

├── dashboard.php # Main dashboard

├── tasks.php # Task management

├── habits.php # Habit tracking

├── goals.php # Goal setting

├── media.php # Media learning system

├── settings.php # User settings

├── index.php # Landing page

└── README.md # This file


## 🗄️ Database Schema

The database consists of the following main tables:
- **users** - User authentication and profiles
- **tasks** - Task management with priority, duration, due dates
- **habits** - Habit tracking with streak and frequency
- **habit_completions** - Historical habit completion data
- **goals** - Goal setting with target dates
- **goal_tasks** - Sub-tasks for goals
- **media** - Learning materials with spaced repetition
- **media_files** - File attachments for media items
- **sessions** - User session management
- **login_attempts** - Security tracking

##  Installation & Setup

### Prerequisites
- Web server (Apache/Nginx) or XAMPP/WAMP/MAMP
- PHP >= 7.4
- MySQL
- Python 3 with pip
- Git

### Step 1: Clone the Repository

git clone https://github.com/Varsha-012005/pacepilot.git
cd pacepilot

Step 2: Set Up the Database
Create a MySQL database named pacepilot

Import the schema:

mysql -u root -p pacepilot < docs/schema.sql
(Optional) Import sample data:

mysql -u root -p pacepilot < docs/seed.sql
Step 3: Configure the Application
Edit config.php with your database credentials:

define('DB_HOST', 'localhost');
define('DB_NAME', 'pacepilot');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');

Step 4: Install Python Dependencies
pip install transformers torch mysql-connector-python
Step 5: Configure Python Path
In config.php, update the Python path to match your system:

$pythonPath = 'C:\\Users\\YourUsername\\AppData\\Local\\Programs\\Python\\Python311\\python.exe';
Step 6: Run the Application
Start your web server and MySQL

Navigate to http://localhost/pacepilot

Register a new account or use the seeded test account

 How the AI Integration Works
Natural Language Task Parsing
User enters a task description (e.g., "Write a 30-minute project report by Friday")

JavaScript sends AJAX request to PHP

PHP calls Python script with the task text

Python uses Hugging Face models to analyze:

Priority classification

Duration estimation

Sentiment analysis

Time suggestion

Structured JSON returned to PHP and displayed to user

Habit Analysis
Analyzes user's habit patterns and completion history

Calculates consistency scores

Generates personalized suggestions

Predicts optimal times for new habits

Smart Scheduling
Considers task priorities and durations

Uses energy profiles (morning/afternoon/evening)

Schedules high-priority tasks during peak energy times

Integrates habits into daily routine

📊Sample Usage
Adding a Task with AI
Go to Tasks → AI Assistant tab

Enter: "Read 30 pages of Atomic Habits after dinner"

AI parses to:

Title: "Read Atomic Habits"

Duration: 30 minutes

Priority: medium

Time suggestion: evening

Tracking a Habit
Go to Habits → Add New Habit

Enter habit name, frequency, and preferred time

Click "Complete" each day to maintain streak

View AI analysis for improvement suggestions
