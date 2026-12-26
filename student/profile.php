
<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

include "../config/database.php";

$student_id = (int) $_SESSION['student_id'];

$sql = "SELECT id, name, email, created_at FROM students WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$student) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$student_name = htmlspecialchars($student['name']);
$student_email = htmlspecialchars($student['email']);
$student_id_display = htmlspecialchars((string)$student['id']);

$created_date = !empty($student['created_at'])
    ? date("d M Y", strtotime($student['created_at']))
    : "Not available";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile | Online Examination System</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #faf9fc, #eef3fa);
    color: #444;
    min-height: 100vh;
}

.navbar {
    background: rgba(255,255,255,0.95);
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 15px rgba(60,50,90,0.07);
}

.logo {
    color: #625b91;
    font-size: 21px;
    font-weight: bold;
}

/* Top Back to Dashboard Button */
.nav-link {
    text-decoration: none;
    color: white;
    background: #7770a8;
    padding: 11px 20px;
    border-radius: 9px;
    font-weight: bold;
    display: inline-block;
    transition: 0.3s;
}

.nav-link:hover {
    background: #625b91;
    transform: translateY(-2px);
}

.container {
    max-width: 950px;
    margin: 45px auto;
    padding: 0 20px;
}

.heading {
    text-align: center;
    margin-bottom: 30px;
}

.heading h1 {
    color: #55506f;
    font-size: 30px;
    margin-bottom: 10px;
}

.heading p {
    color: #777;
    font-size: 15px;
}

.profile-card {
    background: #fff;
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 10px 35px rgba(70,60,100,0.09);
    display: flex;
    gap: 35px;
    align-items: center;
}

.profile-left {
    width: 220px;
    text-align: center;
    flex-shrink: 0;
}

.avatar {
    width: 125px;
    height: 125px;
    border-radius: 50%;
    background: linear-gradient(135deg, #e9e5f7, #dce7f5);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 55px;
    margin: 0 auto 18px;
}

.profile-left h2 {
    color: #55506f;
    font-size: 21px;
    margin-bottom: 8px;
    overflow-wrap: anywhere;
}

.student-label {
    display: inline-block;
    background: #f0eef8;
    color: #625b91;
    padding: 7px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
}

.profile-right {
    flex: 1;
    min-width: 0;
}

.profile-right h3 {
    color: #625b91;
    font-size: 21px;
    margin-bottom: 22px;
}

.info-row {
    padding: 16px 0;
    border-bottom: 1px solid #eeeaf4;
    display: flex;
    justify-content: space-between;
    gap: 15px;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    color: #777;
    font-size: 14px;
}

.info-value {
    color: #444;
    font-weight: bold;
    font-size: 14px;
    text-align: right;
    overflow-wrap: anywhere;
}

.buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.btn {
    text-decoration: none;
    padding: 13px 25px;
    border-radius: 9px;
    font-weight: bold;
    font-size: 14px;
    transition: 0.3s;
}

.back-btn {
    background: #7770a8;
    color: white;
}

.back-btn:hover {
    background: #625b91;
    transform: translateY(-2px);
}

.exam-btn {
    background: white;
    color: #625b91;
    border: 1px solid #7770a8;
}

.exam-btn:hover {
    background: #f0eef8;
}

footer {
    text-align: center;
    color: #888;
    font-size: 13px;
    padding: 25px 10px;
    margin-top: 30px;
}

@media(max-width: 650px) {
    .navbar {
        padding: 16px 5%;
        gap: 10px;
    }

    .logo {
        font-size: 17px;
    }

    .nav-link {
        padding: 9px 12px;
        font-size: 12px;
    }

    .container {
        margin: 30px auto;
    }

    .profile-card {
        flex-direction: column;
        padding: 25px 20px;
        gap: 30px;
    }

    .profile-left {
        width: 100%;
    }

    .profile-right {
        width: 100%;
    }

    .heading h1 {
        font-size: 25px;
    }

    .info-row {
        flex-direction: column;
        gap: 7px;
    }

    .info-value {
        text-align: left;
    }

    .btn {
        width: 100%;
        text-align: center;
    }
}
</style>
</head>

<body>

<nav class="navbar">

    <div class="logo">
        Online Examination System
    </div>

    <a href="dashboard.php" class="nav-link">
        ← Back to Dashboard
    </a>

</nav>

<div class="container">

    <div class="heading">
        <h1>My Profile</h1>
        <p>View your personal and account information</p>
    </div>

    <div class="profile-card">

        <div class="profile-left">

            <div class="avatar">👩🏻‍🎓</div>

            <h2><?php echo $student_name; ?></h2>

            <span class="student-label">
                Student Account
            </span>

        </div>

        <div class="profile-right">

            <h3>Personal Information</h3>

            <div class="info-row">
                <span class="info-label">Student ID</span>
                <span class="info-value">
                    <?php echo $student_id_display; ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Full Name</span>
                <span class="info-value">
                    <?php echo $student_name; ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Email Address</span>
                <span class="info-value">
                    <?php echo $student_email; ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Registration Date</span>
                <span class="info-value">
                    <?php echo htmlspecialchars($created_date); ?>
                </span>
            </div>

        </div>

    </div>

    <div class="buttons">

        <a href="dashboard.php" class="btn back-btn">
            ← Back to Dashboard
        </a>

        <a href="exams.php" class="btn exam-btn">
            View Available Exams
        </a>

    </div>

</div>

<footer>
    © 2026 Online Examination System. All Rights Reserved.
</footer>

</body>
</html>
