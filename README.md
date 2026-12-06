# Final-Project-WD
# FineTune - STEM Tutoring Directory
A full-stack web application built with HTML5, CSS3, JavaScript, PHP, and MySQL connecting secondary school students with Mathematics, Physics, Chemistry, and Biology tutors.

---

## Live Deployment & Links
* **Live Website (Render):** *(Paste your Render URL here once deployed)*
* **Database Hosting:** Aiven for MySQL (managed via MySQL Workbench)

---

## Core Features

### 1. Dual-Role Authentication (index.php & logout.php)
* Gatekept entry portal requiring visitors to sign up or log in before accessing the platform.
* Supports registration as either a **Student / Parent** or a **Teacher / Tutor**.
* Uses `password_hash()` and `password_verify()` alongside PHP sessions (`$_SESSION`) and prepared SQL statements (`mysqli_prepare`) to prevent SQL injection.

### 2. Interactive Tutor Directory (tutors.php)
* Dynamically displays all published tutor profiles stored in MySQL using a responsive CSS Grid layout.
* Includes vanilla JavaScript subject filtering (**All Subjects**, **Mathematics**, **Physics**, **Chemistry**, **Biology**).
* Role-aware navigation bar tailored to whether a student or teacher is logged in.

### 3. Full Teacher CRUD Management (create_profile.php & manage_profile.php)
* **Create:** Teachers publish profiles specifying their name, personal contact email, STEM subject, location/platform, session duration, hourly rate, available date range, days of the week, and time window.
* **Read / Update / Delete:** Teachers can view, edit, or delete their active listings at any time, as well as view incoming class requests submitted by students.

### 4. Student Class Requests & Administrator Contact (profile_details.php & about.php)
* Students select a tutor profile to view complete details and submit an enrollment request containing their name, secondary school, parent/guardian contact, email, and message.
* `about.php` outlines FineTune's mission, highlights local secondary school reach, provides external CSEC/STEM study links, and includes a direct administrator contact form.

---

## Project Folder Structure

```text
Final-Project-WD/
├── Configuration/
│   └── config.php          # MySQL database connection settings
├── Css/
│   └── style.css           # Responsive dark/blue global stylesheet
├── Images/
│   ├── mcollege.jpg        # Secondary school reach gallery assets
│   ├── saass.jpg
│   └── sjcg.jpg
├── Javascript/
│   └── finetune.js         # Tab switching, subject filters & form validation
├── TutorDatabase/
│   └── tutors.sql          # MySQL schema (users, tutor_profiles, messages)
├── about.php               # About FineTune, school reach & admin contact form
├── create_profile.php      # Teacher profile creation form
├── Dockerfile              # PHP 8.2 + Apache container setup for Render
├── index.php               # Login and dual-role sign-up gateway
├── logout.php              # Session termination script
├── manage_profile.php      # Teacher profile editor, deletion & student inbox
├── profile_details.php     # Full tutor profile view & student class request form
├── README.md               # Project documentation
└── tutors.php              # Main STEM tutor directory
```

---

## Technologies Used
* **Front-End:** HTML5, CSS3 (Flexbox, CSS Grid, Media Queries), Vanilla JavaScript
* **Back-End:** PHP 8.2 (Sessions, Prepared Statements, Password Hashing)
* **Database:** MySQL (XAMPP / phpMyAdmin locally; Aiven & MySQL Workbench in production)
* **DevOps & Hosting:** Git, GitHub, Docker, Render




