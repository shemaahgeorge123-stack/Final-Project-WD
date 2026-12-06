<?php
session_start();
require_once "Configuration/config.php";

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("location: tutors.php");
    exit;
}

$tutor_id = intval($_GET["id"]);
$tutor = null;

// Fetch the selected tutor's full profile
$sql = "SELECT * FROM tutor_profiles WHERE id = ?";
if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $tutor_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $tutor = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
}

if (!$tutor) {
    header("location: tutors.php");
    exit;
}

$error_msg = "";
$success_msg = "";

// Handle Student Request / Message Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name = trim($_POST["student_name"]);
    $student_school = trim($_POST["student_school"]);
    $parent_contact = trim($_POST["parent_contact"]);
    $student_email = trim($_POST["student_email"]);
    $message_text = trim($_POST["message_text"]);
    $tutor_name = $tutor["teacher_name"];

    if (empty($student_name) || empty($student_school) || empty($parent_contact) || empty($student_email) || empty($message_text)) {
        $error_msg = "Please fill in all fields before sending your request.";
    } else {
        $ins_sql = "INSERT INTO messages (tutor_profile_id, tutor_name, student_name, student_school, parent_contact, student_email, message_text) VALUES (?, ?, ?, ?, ?, ?, ?)";
        if ($stmt = mysqli_prepare($link, $ins_sql)) {
            mysqli_stmt_bind_param($stmt, "issssss", $tutor_id, $tutor_name, $student_name, $student_school, $parent_contact, $student_email, $message_text);
            if (mysqli_stmt_execute($stmt)) {
                $success_msg = "Your request to join " . htmlspecialchars($tutor_name) . "'s class has been sent! You can also reach them directly at " . htmlspecialchars($tutor['contact_email']) . ".";
            } else {
                $error_msg = "Something went wrong sending your request. Please try again.";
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
    <title>FineTune - <?php echo htmlspecialchars($tutor['teacher_name']); ?></title>
    <link rel="stylesheet" href="Css/style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <a href="tutors.php" class="logo">Fine<span>Tune</span></a>
        <ul class="nav-links">
            <li><a href="tutors.php">Browse Tutors</a></li>
            <?php if ($_SESSION["role"] === "teacher") { ?>
                <li><a href="create_profile.php">Publish Profile</a></li>
                <li><a href="manage_profile.php">My Profiles</a></li>
            <?php } ?>
            <li><a href="about.php">About</a></li>
            <li><a href="logout.php" class="btn-logout">Logout</a></li>
        </ul>
    </nav>
</header>


<main class="container">
    <div class="page-header">
        <h1>Tutor Profile &amp; Class Request</h1>
        <p>Review full class details below and submit your enrollment inquiry directly to the tutor.</p>
    </div>

    <div class="grid-container">
        <!-- LEFT CARD: FULL TUTOR PROFILE DETAILS -->
        <div class="card">
            <span class="badge"><?php echo htmlspecialchars($tutor['subject']); ?></span>
            <h2><?php echo htmlspecialchars($tutor['teacher_name']); ?></h2>
            <br>
            <p class="card-detail"><strong>Direct Contact Email:</strong> <?php echo htmlspecialchars($tutor['contact_email']); ?></p>
            <p class="card-detail"><strong>Location / Platform:</strong> <?php echo htmlspecialchars($tutor['location']); ?></p>
            <p class="card-detail"><strong>Session Duration:</strong> <?php echo htmlspecialchars($tutor['class_duration']); ?></p>
            <p class="card-detail"><strong>Hourly Rate:</strong> &#36;<?php echo number_format($tutor['hourly_rate'], 2); ?> / hr</p>
            <p class="card-detail"><strong>Date Range:</strong> <?php echo htmlspecialchars($tutor['date_range']); ?></p>
            <p class="card-detail"><strong>Days of Week:</strong> <?php echo htmlspecialchars($tutor['available_days']); ?></p>
            <p class="card-detail"><strong>Class Time:</strong> <?php echo htmlspecialchars($tutor['class_time']); ?></p>
            <br>
            <a href="tutors.php" class="filter-btn" style="text-decoration: none;">&larr; Back to All Tutors</a>
        </div>

        <!-- RIGHT CARD: STUDENT JOIN CLASS / MESSAGE FORM -->
        <div class="card">
            <h3 style="margin-bottom: 14px;">Request to Join Class</h3>

            <?php if (!empty($error_msg)) { ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
            <?php } ?>

            <?php if (!empty($success_msg)) { ?>
                <div class="alert alert-success"><?php echo $success_msg; ?></div>
            <?php } ?>

            <form action="profile_details.php?id=<?php echo $tutor_id; ?>" method="POST">
                <div class="form-group">
                    <label for="student_name">Student Full Name</label>
                    <input type="text" id="student_name" name="student_name" value="<?php echo htmlspecialchars($_SESSION['full_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="student_school">Secondary School</label>
                    <input type="text" id="student_school" name="student_school" placeholder="e.g. St. Andrew's Anglican Secondary School" required>
                </div>

                <div class="form-group">
                    <label for="parent_contact">Parent / Guardian Contact (Phone or Email)</label>
                    <input type="text" id="parent_contact" name="parent_contact" placeholder="e.g. +1 (473) 555-0192 or parent@email.com" required>
                </div>

                <div class="form-group">
                    <label for="student_email">Your Email Address</label>
                    <input type="email" id="student_email" name="student_email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="message_text">Message to Tutor</label>
                    <textarea id="message_text" name="message_text" rows="4" placeholder="Hi! I would like to join your class. Here are the topics I need help with..." required></textarea>
                </div>

                <button type="submit" class="btn btn-full">Send Class Request</button>
            </form>
        </div>
    </div>
</main>

<script src="Javascript/finetune.js"></script>
</body>
</html>
