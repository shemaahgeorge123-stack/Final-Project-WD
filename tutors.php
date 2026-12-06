<?php
session_start();
require_once "Configuration/config.php";

// Security Gate: Redirect to login page if not logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

// Fetch all published tutor profiles from the database
$sql = "SELECT * FROM tutor_profiles ORDER BY id DESC";
$result = mysqli_query($link, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FineTune - Browse STEM Tutors</title>
    <link rel="stylesheet" href="Css/style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <a href="tutors.php" class="logo">Fine<span>Tune</span></a>
        <ul class="nav-links">
            <li><a href="tutors.php">Browse Tutors</a></li>
            <?php if ($_SESSION["role"] === "teacher"): ?>
                <li><a href="create_profile.php">Publish Profile</a></li>
                <li><a href="manage_profile.php">My Profiles</a></li>
            <?php endif; ?>
            <li><a href="about.php">About</a></li>
            <li><a href="logout.php" class="btn-logout">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="container">
    <div class="page-header">
        <h1>Find a STEM Tutor</h1>
        <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION["full_name"]); ?></strong>! Filter by subject and select a tutor to view details or send an inquiry.</p>
    </div>

    <!-- JavaScript Subject Filter Buttons -->
    <div class="filter-bar">
        <button type="button" class="filter-btn active" onclick="filterTutors('All', this)">All Subjects</button>
        <button type="button" class="filter-btn" onclick="filterTutors('Mathematics', this)">Mathematics</button>
        <button type="button" class="filter-btn" onclick="filterTutors('Physics', this)">Physics</button>
        <button type="button" class="filter-btn" onclick="filterTutors('Chemistry', this)">Chemistry</button>
        <button type="button" class="filter-btn" onclick="filterTutors('Biology', this)">Biology</button>
    </div>

    <!-- Responsive Grid of Tutor Profile Cards -->
    <div class="grid-container">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="card tutor-card" data-subject="<?php echo htmlspecialchars($row['subject']); ?>">
                    <span class="badge"><?php echo htmlspecialchars($row['subject']); ?></span>
                    <h3><?php echo htmlspecialchars($row['teacher_name']); ?></h3>
                    <p class="card-detail"><strong>Location:</strong> <?php echo htmlspecialchars($row['location'] ?? 'Online'); ?></p>
                    <p class="card-detail"><strong>Duration:</strong> <?php echo htmlspecialchars($row['class_duration']); ?></p>
                    <p class="card-detail"><strong>Rate:</strong> &#36;<?php echo number_format($row['hourly_rate'], 2); ?> / hr</p>
                    <p class="card-detail"><strong>Dates:</strong> <?php echo htmlspecialchars($row['date_range']); ?></p>
                    <p class="card-detail"><strong>Days:</strong> <?php echo htmlspecialchars($row['available_days'] ?? 'Flexible'); ?></p>
                    <p class="card-detail"><strong>Time:</strong> <?php echo htmlspecialchars($row['class_time'] ?? 'Flexible'); ?></p>
                    <br>
                     <?php if ($_SESSION["role"] === "student") { ?>
                        <br>
                        <a href="profile_details.php?id=<?php echo $row['id']; ?>" class="btn btn-full">View &amp; Contact</a>
                    <?php } ?>

                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="card">
                <h3>No Tutor Profiles Yet</h3>
                <p class="card-detail">No tutors have published profiles yet. Check back soon!</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<script src="Javascript/finetune.js"></script>
</body>
</html>
