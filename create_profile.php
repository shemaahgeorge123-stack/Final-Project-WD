<?php
session_start();
require_once "Configuration/config.php";

// Security Gate: Must be logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

// Role Check: Only teachers can create profiles
if ($_SESSION["role"] !== "teacher") {
    header("location: tutors.php");
    exit;
}

$error_msg = "";
$success_msg = "";

// Handle Profile Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION["id"];
    $teacher_name = trim($_POST["teacher_name"]);
    $contact_email = trim($_POST["contact_email"]);
    $subject = $_POST["subject"];
    $class_duration = trim($_POST["class_duration"]);
    $hourly_rate = trim($_POST["hourly_rate"]);
    $date_range = trim($_POST["date_range"]);
    $available_days = trim($_POST["available_days"]);
    $class_time = trim($_POST["class_time"]);
    $teaching_mode = $_POST["teaching_mode"];

    if (empty($teacher_name) || empty($contact_email) || empty($subject) || empty($class_duration) || empty($hourly_rate) || empty($date_range) || empty($available_days) || empty($class_time) || empty($teaching_mode)) {
        $error_msg = "Please fill in all profile fields.";
    } elseif (!is_numeric($hourly_rate) || $hourly_rate <= 0) {
        $error_msg = "Please enter a valid hourly rate.";
    } else {
        $sql = "INSERT INTO tutor_profiles (user_id, teacher_name, contact_email, subject, class_duration, hourly_rate, date_range, available_days, class_time, teaching_mode) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "issssdssss", $user_id, $teacher_name, $contact_email, $subject, $class_duration, $hourly_rate, $date_range, $available_days, $class_time, $teaching_mode);

            if (mysqli_stmt_execute($stmt)) {
                $success_msg = "Your tutor profile has been published! Students can now view and contact you.";
            } else {
                $error_msg = "Error publishing profile. Please try again.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FineTune - Publish Tutor Profile</title>
    <link rel="stylesheet" href="Css/style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <a href="tutors.php" class="logo">Fine<span>Tune</span></a>
        <ul class="nav-links">
            <li><a href="tutors.php">Browse Tutors</a></li>
            <li><a href="create_profile.php">Publish Profile</a></li>
            <li><a href="manage_profile.php">My Profiles</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="logout.php" class="btn-logout">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="container">
    <div class="page-header">
        <h1>Publish a Tutor Profile</h1>
        <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION["full_name"]); ?></strong>! Fill out your subject and schedule details below.</p>
    </div>

    <div class="form-box">
        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
        <?php endif; ?>

        <form id="profileForm" action="create_profile.php" method="POST">
            <div class="form-group">
                <label for="teacher_name">Teacher Full Name</label>
                <input type="text" id="teacher_name" name="teacher_name" value="<?php echo htmlspecialchars($_SESSION["full_name"]); ?>" required>
            </div>

            <div class="form-group">
                <label for="contact_email">Personal Contact Email</label>
                <input type="email" id="contact_email" name="contact_email" value="<?php echo htmlspecialchars($_SESSION["email"]); ?>" required>
            </div>

            <div class="form-group">
                <label for="subject">STEM Subject Taught</label>
                <select id="subject" name="subject" required>
                    <option value="">-- Select a Subject --</option>
                    <option value="Mathematics">Mathematics</option>
                    <option value="Physics">Physics</option>
                    <option value="Chemistry">Chemistry</option>
                    <option value="Biology">Biology</option>
                </select>
            </div>

            <div class="form-group">
                <label for="teaching_mode">Session Mode</label>
                <select id="teaching_mode" name="teaching_mode" required>
                    <option value="Online">Online (Zoom / Google Meet)</option>
                    <option value="In-Person">In-Person</option>
                    <option value="Online & In-Person">Both (Online &amp; In-Person)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="class_duration">Class Duration</label>
                <input type="text" id="class_duration" name="class_duration" placeholder="e.g. 1.5 Hours or 60 Minutes" required>
            </div>

            <div class="form-group">
                <label for="hourly_rate">Hourly Rate ($ per hour)</label>
                <input type="text" inputmode="decimal" id="hourly_rate" name="hourly_rate" placeholder="e.g. 25.00" required>
            </div>

            <div class="form-group">
                <label for="date_range">Available Date Range</label>
                <input type="text" id="date_range" name="date_range" placeholder="e.g. Jan 2027 - Mar 2027" required>
            </div>

            <div class="form-group">
                <label for="available_days">Days During the Week</label>
                <input type="text" id="available_days" name="available_days" placeholder="e.g. Mondays, Wednesdays & Fridays" required>
            </div>

            <div class="form-group">
                <label for="class_time">Preferred Time Window</label>
                <input type="text" id="class_time" name="class_time" placeholder="e.g. 4:00 PM - 7:00 PM" required>
            </div>

            <button type="submit" class="btn btn-full">Publish Profile</button>
        </form>
    </div>
</main>

<script src="Javascript/finetune.js"></script>
</body>
</html>
