<?php
session_start();
require_once "Configuration/config.php";

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

if ($_SESSION["role"] !== "teacher") {
    header("location: tutors.php");
    exit;
}

$user_id = $_SESSION["id"];
$error_msg = "";
$success_msg = "";

// DELETE PROFILE
if (isset($_GET["delete_id"])) {
    $delete_id = intval($_GET["delete_id"]);
    $del_sql = "DELETE FROM tutor_profiles WHERE id = ? AND user_id = ?";
    if ($stmt = mysqli_prepare($link, $del_sql)) {
        mysqli_stmt_bind_param($stmt, "ii", $delete_id, $user_id);
        if (mysqli_stmt_execute($stmt)) {
            $success_msg = "Tutor profile deleted successfully.";
        } else {
            $error_msg = "Could not delete profile.";
        }
        mysqli_stmt_close($stmt);
    }
}

// UPDATE PROFILE
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_profile"])) {
    $profile_id = intval($_POST["profile_id"]);
    $teacher_name = trim($_POST["teacher_name"]);
    $contact_email = trim($_POST["contact_email"]);
    $subject = $_POST["subject"];
    $location = trim($_POST["location"]);
    $class_duration = trim($_POST["class_duration"]);
    $hourly_rate = trim($_POST["hourly_rate"]);
    $date_range = trim($_POST["date_range"]);
    $available_days = trim($_POST["available_days"]);
    $class_time = trim($_POST["class_time"]);

    if (empty($teacher_name) || empty($contact_email) || empty($subject) || empty($location) || empty($class_duration) || empty($hourly_rate) || empty($date_range) || empty($available_days) || empty($class_time)) {
        $error_msg = "Please fill in all fields to update your profile.";
    } elseif (!is_numeric($hourly_rate) || $hourly_rate <= 0) {
        $error_msg = "Please enter a valid hourly rate.";
    } else {
        $upd_sql = "UPDATE tutor_profiles SET teacher_name=?, contact_email=?, subject=?, location=?, class_duration=?, hourly_rate=?, date_range=?, available_days=?, class_time=? WHERE id=? AND user_id=?";
        if ($stmt = mysqli_prepare($link, $upd_sql)) {
            mysqli_stmt_bind_param($stmt, "sssssdsssii", $teacher_name, $contact_email, $subject, $location, $class_duration, $hourly_rate, $date_range, $available_days, $class_time, $profile_id, $user_id);
            if (mysqli_stmt_execute($stmt)) {
                $success_msg = "Profile updated successfully!";
            } else {
                $error_msg = "Error updating profile.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// FETCH PROFILE TO EDIT
$edit_profile = null;
if (isset($_GET["edit_id"])) {
    $edit_id = intval($_GET["edit_id"]);
    $edit_sql = "SELECT * FROM tutor_profiles WHERE id = ? AND user_id = ?";
    if ($stmt = mysqli_prepare($link, $edit_sql)) {
        mysqli_stmt_bind_param($stmt, "ii", $edit_id, $user_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $edit_profile = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }
}

// FETCH ALL PROFILES OWNED BY THIS TEACHER
$my_profiles = [];
$list_sql = "SELECT * FROM tutor_profiles WHERE user_id = ? ORDER BY id DESC";
if ($stmt = mysqli_prepare($link, $list_sql)) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $my_profiles[] = $row;
    }
    mysqli_stmt_close($stmt);
}


// FETCH INCOMING STUDENT REQUESTS FOR THIS TEACHER
$my_messages = [];
$msg_sql = "SELECT m.*, tp.subject FROM messages m JOIN tutor_profiles tp ON m.tutor_profile_id = tp.id WHERE tp.user_id = ? ORDER BY m.sent_at DESC";
if ($stmt = mysqli_prepare($link, $msg_sql)) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $my_messages[] = $row;
    }
    mysqli_stmt_close($stmt);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FineTune - Manage My Profiles</title>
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
        <h1>Manage My Tutor Profiles</h1>
        <p>Edit your schedule, rates, location, or subject offerings, or remove outdated listings.</p>
    </div>

    <?php if (!empty($error_msg)) { ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
    <?php } ?>

    <?php if (!empty($success_msg)) { ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
    <?php } ?>
    <?php if ($edit_profile) { ?>
        <!-- SHOW ONLY THE EDIT FORM WHILE EDITING -->
        <div class="form-box">
            <h2 style="margin-bottom: 18px;">Edit Profile: <?php echo htmlspecialchars($edit_profile['subject']); ?></h2>
            <form action="manage_profile.php" method="POST">
                <input type="hidden" name="update_profile" value="1">
                <input type="hidden" name="profile_id" value="<?php echo $edit_profile['id']; ?>">

                <div class="form-group">
                    <label for="teacher_name">Teacher Full Name</label>
                    <input type="text" id="teacher_name" name="teacher_name" value="<?php echo htmlspecialchars($edit_profile['teacher_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="contact_email">Personal Contact Email</label>
                    <input type="email" id="contact_email" name="contact_email" value="<?php echo htmlspecialchars($edit_profile['contact_email']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="subject">STEM Subject Taught</label>
                    <select id="subject" name="subject" required>
                        <option value="Mathematics" <?php if ($edit_profile['subject'] == 'Mathematics') { echo 'selected'; } ?>>Mathematics</option>
                        <option value="Physics" <?php if ($edit_profile['subject'] == 'Physics') { echo 'selected'; } ?>>Physics</option>
                        <option value="Chemistry" <?php if ($edit_profile['subject'] == 'Chemistry') { echo 'selected'; } ?>>Chemistry</option>
                        <option value="Biology" <?php if ($edit_profile['subject'] == 'Biology') { echo 'selected'; } ?>>Biology</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="location">Location / Platform</label>
                    <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($edit_profile['location'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="class_duration">Class Duration</label>
                    <input type="text" id="class_duration" name="class_duration" value="<?php echo htmlspecialchars($edit_profile['class_duration']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="hourly_rate">Hourly Rate (&#36; per hour)</label>
                    <input type="text" inputmode="decimal" id="hourly_rate" name="hourly_rate" value="<?php echo htmlspecialchars($edit_profile['hourly_rate']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="date_range">Available Date Range</label>
                    <input type="text" id="date_range" name="date_range" value="<?php echo htmlspecialchars($edit_profile['date_range']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="available_days">Days During the Week</label>
                    <input type="text" id="available_days" name="available_days" value="<?php echo htmlspecialchars($edit_profile['available_days']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="class_time">Preferred Time Window</label>
                    <input type="text" id="class_time" name="class_time" value="<?php echo htmlspecialchars($edit_profile['class_time']); ?>" required>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-full">Save Changes</button>
                    <a href="manage_profile.php" class="filter-btn" style="text-align: center; padding: 12px 18px; text-decoration: none;">Cancel</a>
                </div>
            </form>
        </div>

    <?php } else { ?>
        <!-- SHOW PROFILE CARDS WHEN NOT EDITING -->
        <div class="grid-container">
            <?php if (count($my_profiles) > 0) { ?>
                <?php foreach ($my_profiles as $profile) { ?>
                    <div class="card">
                        <span class="badge"><?php echo htmlspecialchars($profile['subject']); ?></span>
                        <h3><?php echo htmlspecialchars($profile['teacher_name']); ?></h3>
                        <p class="card-detail"><strong>Email:</strong> <?php echo htmlspecialchars($profile['contact_email']); ?></p>
                        <p class="card-detail"><strong>Location:</strong> <?php echo htmlspecialchars($profile['location'] ?? 'Online'); ?></p>
                        <p class="card-detail"><strong>Duration:</strong> <?php echo htmlspecialchars($profile['class_duration']); ?></p>
                        <p class="card-detail"><strong>Rate:</strong> &#36;<?php echo number_format($profile['hourly_rate'], 2); ?> / hr</p>
                        <p class="card-detail"><strong>Dates:</strong> <?php echo htmlspecialchars($profile['date_range']); ?></p>
                        <p class="card-detail"><strong>Days:</strong> <?php echo htmlspecialchars($profile['available_days']); ?></p>
                        <p class="card-detail"><strong>Time:</strong> <?php echo htmlspecialchars($profile['class_time']); ?></p>
                        <br>
                        <div style="display: flex; gap: 10px;">
                            <a href="manage_profile.php?edit_id=<?php echo $profile['id']; ?>" class="btn" style="flex: 1;">Edit</a>
                            <a href="manage_profile.php?delete_id=<?php echo $profile['id']; ?>" class="btn btn-danger" style="flex: 1;" onclick="return confirmDelete();">Delete</a>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="card">
                    <h3>No Profiles Published Yet</h3>
                    <p class="card-detail">You haven't created any tutor listings yet.</p>
                    <br>
                    <a href="create_profile.php" class="btn">Publish Your First Profile</a>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
        <?php if (!$edit_profile) { ?>
        <div class="page-header" style="margin-top: 50px;">
            <h2>Student Class Requests</h2>
            <p>Messages and enrollment inquiries submitted by students and parents.</p>
        </div>

        <div class="grid-container">
            <?php if (count($my_messages) > 0) { ?>
                <?php foreach ($my_messages as $msg) { ?>
                    <div class="card">
                        <span class="badge"><?php echo htmlspecialchars($msg['subject']); ?> Request</span>
                        <h3><?php echo htmlspecialchars($msg['student_name']); ?></h3>
                        <p class="card-detail"><strong>School:</strong> <?php echo htmlspecialchars($msg['student_school']); ?></p>
                        <p class="card-detail"><strong>Parent Contact:</strong> <?php echo htmlspecialchars($msg['parent_contact']); ?></p>
                        <p class="card-detail"><strong>Student Email:</strong> <?php echo htmlspecialchars($msg['student_email']); ?></p>
                        <p class="card-detail"><strong>Message:</strong> <?php echo htmlspecialchars($msg['message_text']); ?></p>
                        <p class="card-detail" style="font-size: 0.85rem; margin-top: 8px;"><em>Sent: <?php echo htmlspecialchars($msg['sent_at']); ?></em></p>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="card">
                    <h3>No Requests Yet</h3>
                    <p class="card-detail">When students submit a request on your profile, their details will appear here.</p>
                </div>
            <?php } ?>
        </div>
    <?php } ?>

</main>

<script src="Javascript/finetune.js"></script>
</body>
</html>
