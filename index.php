<?php
session_start();
require_once "Configuration/config.php";

// If user is already logged in, send them straight to the tutors page
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: tutors.php");
    exit;
}

$error_msg = "";
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"] ?? "";

    // --- SIGN UP LOGIC ---
    if ($action === "signup") {
        $full_name = trim($_POST["full_name"]);
        $email = trim($_POST["email"]);
        $password = $_POST["password"];
        $role = $_POST["role"];

        if (empty($full_name) || empty($email) || empty($password) || empty($role)) {
            $error_msg = "Please fill in all sign-up fields.";
        } elseif (strlen($password) < 6) {
            $error_msg = "Password must be at least 6 characters.";
        } else {
            // Check if email already exists
            $check_sql = "SELECT id FROM users WHERE email = ?";
            if ($stmt = mysqli_prepare($link, $check_sql)) {
                mysqli_stmt_bind_param($stmt, "s", $email);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_store_result($stmt);

                if (mysqli_stmt_num_rows($stmt) > 0) {
                    $error_msg = "An account with this email already exists.";
                } else {
                    mysqli_stmt_close($stmt);
                    // Insert new user with hashed password
                    $insert_sql = "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)";
                    if ($insert_stmt = mysqli_prepare($link, $insert_sql)) {
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                        mysqli_stmt_bind_param($insert_stmt, "ssss", $full_name, $email, $hashed_password, $role);

                        if (mysqli_stmt_execute($insert_stmt)) {
                            $success_msg = "Account created successfully! Please log in below.";
                        } else {
                            $error_msg = "Registration failed. Please try again.";
                        }
                        mysqli_stmt_close($insert_stmt);
                    }
                }
            }
        }
    }

    // --- LOGIN LOGIC ---
    if ($action === "login") {
        $email = trim($_POST["email"]);
        $password = $_POST["password"];

        if (empty($email) || empty($password)) {
            $error_msg = "Please enter both email and password.";
        } else {
            $sql = "SELECT id, full_name, email, password, role FROM users WHERE email = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $email);
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);

                    if (mysqli_stmt_num_rows($stmt) == 1) {
                        mysqli_stmt_bind_result($stmt, $id, $full_name, $db_email, $hashed_password, $role);
                        if (mysqli_stmt_fetch($stmt)) {
                            if (password_verify($password, $hashed_password)) {
                                // Start session
                                $_SESSION["loggedin"] = true;
                                $_SESSION["id"] = $id;
                                $_SESSION["full_name"] = $full_name;
                                $_SESSION["email"] = $db_email;
                                $_SESSION["role"] = $role;

                                header("location: tutors.php");
                                exit;
                            } else {
                                $error_msg = "Invalid email or password.";
                            }
                        }
                    } else {
                        $error_msg = "Invalid email or password.";
                    }
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FineTune - Login & Sign Up</title>
    <link rel="stylesheet" href="Css/style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <a href="index.php" class="logo">Fine<span>Tune</span></a>
        <ul class="nav-links">
            <li><a href="index.php">Portal Access</a></li>
        </ul>
    </nav>
</header>

<main class="container">
    <div class="page-header" style="text-align: center;">
        <h1>Welcome to FineTune</h1>
        <p>Connecting Secondary School Students with Educated Math, Physics, Chemistry &amp; Biology Tutors</p>
    </div>

    <div class="form-box">
        <div class="filter-bar" style="justify-content: center; margin-bottom: 24px;">
            <button type="button" id="tab-login" class="filter-btn active" onclick="showAuthForm('login')">Log In</button>
            <button type="button" id="tab-signup" class="filter-btn" onclick="showAuthForm('signup')">Create Account</button>
        </div>

        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
        <?php endif; ?>

        <!-- LOGIN FORM -->
        <div id="login-box">
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="login">
                <div class="form-group">
                    <label for="login_email">Email Address</label>
                    <input type="email" id="login_email" name="email" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label for="login_password">Password</label>
                    <input type="password" id="login_password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-full">Log In</button>
            </form>
        </div>

        <!-- the sign up form !-->
        <div id="signup-box" style="display: none;">
            <form id="signupForm" action="index.php" method="POST">
                <input type="hidden" name="action" value="signup">
                <div class="form-group">
                    <label for="role">I am registering as a:</label>
                    <select id="role" name="role" required>
                        <option value="student">Student / Parent (Looking for a Tutor)</option>
                        <option value="teacher">Teacher / Tutor (Publishing a Profile)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" placeholder="e.g. Jordan Smith" required>
                </div>
                <div class="form-group">
                    <label for="signup_email">Email Address</label>
                    <input type="email" id="signup_email" name="email" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label for="signup_password">Password (Min. 6 characters)</label>
                    <input type="password" id="signup_password" name="password" placeholder="Create a password" required>
                </div>
                <button type="submit" class="btn btn-full">Create Account</button>
            </form>
        </div>
    </div>
</main>

<script src="Javascript/finetune.js"></script>
</body>
</html>
