<?php
session_start();
require_once "Configuration/config.php";

// Security Gate: Redirect to login page if not logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

$error_msg = "";
$success_msg = "";

// Handle Direct Message to Site Administrator
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sender_name = trim($_POST["sender_name"]);
    $sender_school = trim($_POST["sender_school"]);
    $parent_contact = trim($_POST["parent_contact"]);
    $sender_email = trim($_POST["sender_email"]);
    $message_text = trim($_POST["message_text"]);

    if (empty($sender_name) || empty($sender_email) || empty($message_text)) {
        $error_msg = "Please fill in your name, email, and message.";
    } else {
        $admin_id = 0;
        $admin_label = "Site Administrator";
        $school_val = !empty($sender_school) ? $sender_school : "N/A";
        $contact_val = !empty($parent_contact) ? $parent_contact : "N/A";

        $sql = "INSERT INTO messages (tutor_profile_id, tutor_name, student_name, student_school, parent_contact, student_email, message_text) VALUES (?, ?, ?, ?, ?, ?, ?)";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "issssss", $admin_id, $admin_label, $sender_name, $school_val, $contact_val, $sender_email, $message_text);
            if (mysqli_stmt_execute($stmt)) {
                $success_msg = "Thank you! Your message has been sent to the FineTune administrators.";
            } else {
                $error_msg = "Something went wrong sending your message. Please try again.";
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
    <title>FineTune - About Us</title>
    <link rel="stylesheet" href="Css/style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <a href="tutors.php" class="logo" title="Return to FineTune Tutor Directory">Fine<span>Tune</span></a>
        <ul class="nav-links">
            <li><a href="tutors.php" title="Browse available STEM tutors">Browse Tutors</a></li>
            <?php if ($_SESSION["role"] === "teacher") { ?>
                <li><a href="create_profile.php" title="Create a new tutor listing">Publish Profile</a></li>
                <li><a href="manage_profile.php" title="Manage your profiles and student requests">My Profiles</a></li>
            <?php } ?>
            <li><a href="about.php" title="Learn more about FineTune">About</a></li>
            <li><a href="logout.php" class="btn-logout" title="Sign out of your account">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="container">
    <div class="page-header">
        <h1>Who, What, and Why?</h1>
        <p>Empowering Form 5 secondary school students across Grenada to excel in STEM.</p>
    </div>

    <!-- WHO, WHAT, WHY CARDS -->
    <div class="grid-container" style="margin-bottom: 40px;">
        <div class="card">
            <span class="badge">Our Team</span>
            <h3>Who are we?</h3>
            <p class="card-detail">We are a team of passionate educators and technologists dedicated to connecting students with qualified STEM tutors. Our platform aims to make learning accessible, personalized, and effective for every student in Form 5.</p>
        </div>

        <div class="card">
            <span class="badge">Our Platform</span>
            <h3>What do we do?</h3>
            <p class="card-detail">We provide a user-friendly platform where students can browse through a curated list of STEM tutors, view their profiles, and contact them directly for personalized tutoring sessions. Our goal is to facilitate meaningful learning experiences that cater to individual student needs.</p>
        </div>

        <div class="card">
            <span class="badge">Our Mission</span>
            <h3>Why do we do it?</h3>
            <p class="card-detail">We all collectively recall the times that we struggled with STEM subjects and the impact that a good tutor can have on a student's understanding and confidence. We believe that every student deserves access to quality education, and our platform is designed to bridge the gap between students and skilled tutors.</p>
        </div>
    </div>

    <!-- OUR REACH & SCHOOL GALLERY -->
    <div class="page-header">
        <h2>Our Reach</h2>
        <p>Supporting students across secondary schools on their CSEC STEM journey.</p>
    </div>

    <div class="card" style="margin-bottom: 40px;">
        <p class="card-detail">Our platform has successfully connected hundreds of students with experienced STEM tutors across various parishes and regions. We are committed to expanding our reach and continuously improving our services to meet the evolving needs of students and educators alike.</p>
        <br>
        <p class="card-detail">The images below highlight secondary schools whose students have benefited from our platform and personalized STEM tutoring:</p>

        <div class="grid-container">
            <div class="card" style="padding: 12px; text-align: center;">
                <img src="Images/mcollege.jpg" alt="MacDonald College Students" title="MacDonald College" style="width: 100%; height: 200px; object-fit: cover; border-radius: 6px;">
                <p class="card-detail" style="margin-top: 8px;"><strong>MacDonald College</strong></p>
            </div>
            <div class="card" style="padding: 12px; text-align: center;">
                <img src="Images/saass.jpg" alt="St. Andrew's Anglican Secondary School Students" title="St. Andrew's Anglican Secondary School (SAASS)" style="width: 100%; height: 200px; object-fit: cover; border-radius: 6px;">
                <p class="card-detail" style="margin-top: 8px;"><strong>St. Andrew's Anglican Secondary School</strong></p>
            </div>
            <div class="card" style="padding: 12px; text-align: center;">
                <img src="Images/sjcg.jpg" alt="St. Joseph's Convent Grenville Students" title="St. Joseph's Convent Grenville" style="width: 100%; height: 200px; object-fit: cover; border-radius: 6px;">
                <p class="card-detail" style="margin-top: 8px;"><strong>St. Joseph's Convent Grenville</strong></p>
            </div>
        </div>
    </div>

    <!-- EXTERNAL STEM RESOURCES + CONTACT ADMINISTRATOR -->
    <div class="grid-container">
        <div class="card">
            <h3>Helpful STEM Study Links</h3>
            <br>
            <p class="card-detail" style="margin-bottom: 12px;">Explore these official examination and study resources to supplement your tutoring sessions:</p>
            <ul style="margin-left: 20px; line-height: 2.2;">
                <li><a href="https://cxc.org" target="_blank" title="Visit official CXC / CSEC website" style="color: var(--accent-blue);">Caribbean Examinations Council (CXC)</a></li>
                <li><a href="https://khanacademy.org" target="_blank" title="Free Science & Math video lessons" style="color: var(--accent-blue);">Khan Academy STEM Courses</a></li>
                <li><a href="https://colorado.edu" target="_blank" title="Interactive Physics, Chemistry, Math & Biology simulations" style="color: var(--accent-blue);">PhET Interactive STEM Simulations</a></li>
            </ul>
        </div>

        <div class="card">
            <h3 style="margin-bottom: 14px;">Contact FineTune Administrators</h3>

            <?php if (!empty($error_msg)) { ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
            <?php } ?>

            <?php if (!empty($success_msg)) { ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
            <?php } ?>

            <form action="about.php" method="POST">
                <div class="form-group">
                    <label for="sender_name">Your Full Name</label>
                    <input type="text" id="sender_name" name="sender_name" value="<?php echo htmlspecialchars($_SESSION['full_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="sender_email">Your Email Address</label>
                    <input type="email" id="sender_email" name="sender_email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="sender_school">Secondary School (Optional)</label>
                    <input type="text" id="sender_school" name="sender_school" placeholder="e.g. SAASS, MacDonald College, SJCG">
                </div>

                <div class="form-group">
                    <label for="parent_contact">Phone / Parent Contact (Optional)</label>
                    <input type="text" id="parent_contact" name="parent_contact" placeholder="e.g. +1 (473) 555-0199">
                </div>

                <div class="form-group">
                    <label for="message_text">Message to Site Administrators</label>
                    <textarea id="message_text" name="message_text" rows="4" placeholder="Have a question, feedback, or need support? Write to us directly..." required></textarea>
                </div>

                <button type="submit" class="btn btn-full" title="Send message to FineTune team">Send Message</button>
            </form>
        </div>
    </div>
</main>

<script src="Javascript/finetune.js"></script>
</body>
</html>
