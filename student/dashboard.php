
<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_name = $_SESSION['student_name'];
$student_email = $_SESSION['student_email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Dashboard | Online Examination System</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #faf9fc, #eef3fa);
    color: #444;
}

/* Header */

header {
    background: white;
    padding: 18px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 20px rgba(50,40,90,0.07);
    position: sticky;
    top: 0;
    z-index: 10;
}

.logo {
    color: #625b91;
    font-size: 23px;
    font-weight: 750;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 18px;
}

.student-label {
    color: #77738b;
    font-size: 14px;
}

.logout-btn {
    text-decoration: none;
    background: #7770a8;
    color: white;
    padding: 10px 19px;
    border-radius: 9px;
    font-weight: 600;
    transition: 0.3s;
}

.logout-btn:hover {
    background: #625b91;
    transform: translateY(-2px);
}

/* Main */

.container {
    width: 90%;
    max-width: 1200px;
    margin: 35px auto;
}

/* Welcome Section */

.welcome-section {
    background: linear-gradient(120deg, #7770a8, #625b91);
    border-radius: 22px;
    padding: 38px 42px;
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    box-shadow: 0 10px 30px rgba(98,91,145,0.18);
    overflow: hidden;
}

.welcome-content h1 {
    font-size: 30px;
    margin-bottom: 12px;
}

.welcome-content p {
    line-height: 1.7;
    font-size: 15px;
    color: #f0eef9;
}

.welcome-content .student-name {
    font-weight: 750;
    color: white;
}

.welcome-art {
    width: 190px;
    min-width: 150px;
}

/* Section Heading */

.section-heading {
    margin: 38px 0 22px;
}

.section-heading h2 {
    color: #625b91;
    font-size: 24px;
    margin-bottom: 7px;
}

.section-heading p {
    color: #88849a;
    font-size: 14px;
}

/* Dashboard Cards */

.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 23px;
}

.card {
    background: white;
    padding: 27px 25px;
    border-radius: 18px;
    box-shadow: 0 7px 25px rgba(65,55,100,0.07);
    border: 1px solid #eeecf5;
    transition: 0.3s;
    display: flex;
    flex-direction: column;
    min-height: 245px;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 13px 30px rgba(65,55,100,0.12);
}

.card-icon {
    width: 57px;
    height: 57px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    margin-bottom: 20px;
}

.exam-icon {
    background: #eeeafa;
}

.result-icon {
    background: #e8f5ee;
}

.profile-icon {
    background: #fff1e7;
}

.card h3 {
    color: #55506f;
    font-size: 19px;
    margin-bottom: 10px;
}

.card p {
    color: #88849a;
    font-size: 14px;
    line-height: 1.6;
    flex: 1;
}

.card-link {
    display: inline-block;
    margin-top: 22px;
    color: #625b91;
    font-weight: 700;
    text-decoration: none;
    font-size: 14px;
}

.card-link:hover {
    color: #8179b4;
}

/* Student Information */

.info-section {
    margin-top: 35px;
    background: white;
    border: 1px solid #eeecf5;
    border-radius: 18px;
    padding: 25px 28px;
    box-shadow: 0 7px 25px rgba(65,55,100,0.05);
}

.info-section h3 {
    color: #625b91;
    margin-bottom: 20px;
    font-size: 19px;
}

.info-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.info-item {
    background: #faf9fc;
    border-radius: 10px;
    padding: 15px;
}

.info-item small {
    display: block;
    color: #88849a;
    margin-bottom: 7px;
    font-size: 12px;
}

.info-item strong {
    color: #55506f;
    font-size: 15px;
    overflow-wrap: anywhere;
}

/* Footer */

footer {
    text-align: center;
    padding: 25px 15px;
    color: #88849a;
    font-size: 13px;
}

/* Responsive */

@media(max-width: 850px) {
    .cards {
        grid-template-columns: repeat(2, 1fr);
    }

    .welcome-content h1 {
        font-size: 25px;
    }
}

@media(max-width: 600px) {
    header {
        padding: 15px 5%;
        flex-wrap: wrap;
        gap: 12px;
    }

    .logo {
        font-size: 18px;
    }

    .header-right {
        gap: 10px;
    }

    .student-label {
        display: none;
    }

    .logout-btn {
        padding: 9px 13px;
        font-size: 13px;
    }

    .container {
        width: 92%;
        margin: 22px auto;
    }

    .welcome-section {
        padding: 28px 23px;
    }

    .welcome-content h1 {
        font-size: 22px;
    }

    .welcome-art {
        display: none;
    }

    .cards {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .card {
        min-height: 215px;
    }

    .info-details {
        grid-template-columns: 1fr;
    }

    .section-heading h2 {
        font-size: 21px;
    }
}
</style>
</head>

<body>

<header>

    <div class="logo">
        Online Examination System
    </div>

    <div class="header-right">

        <span class="student-label">
            Welcome, <?php echo htmlspecialchars($student_name); ?>
        </span>

        <a href="logout.php" class="logout-btn">
            Logout ↗
        </a>

    </div>

</header>

<main class="container">

    <!-- Welcome Section -->

    <section class="welcome-section">

        <div class="welcome-content">

            <h1>
                Welcome, <?php echo htmlspecialchars($student_name); ?>! 👋
            </h1>

            <p>
                Your learning journey starts here.<br>
                Attend examinations, track your performance
                and check your results from one place.
            </p>

        </div>

        <svg class="welcome-art" viewBox="0 0 220 190"
             xmlns="http://www.w3.org/2000/svg">

            <circle cx="110" cy="90" r="83" fill="#ffffff"
                    opacity="0.13"/>

            <rect x="48" y="38" width="125" height="105"
                  rx="12" fill="#ffffff"/>

            <rect x="62" y="53" width="97" height="72"
                  rx="6" fill="#eeeafa"/>

            <rect x="77" y="69" width="55" height="7"
                  rx="3" fill="#aaa2ce"/>

            <rect x="77" y="85" width="68" height="6"
                  rx="3" fill="#c9c3e0"/>

            <rect x="77" y="101" width="42" height="6"
                  rx="3" fill="#c9c3e0"/>

            <circle cx="153" cy="117" r="18" fill="#8179b4"/>

            <path d="M145 117 L151 123 L162 111"
                  fill="none" stroke="white"
                  stroke-width="4" stroke-linecap="round"
                  stroke-linejoin="round"/>

            <path d="M87 145 H135 L148 158 H74 Z"
                  fill="#d9d3ee"/>

            <circle cx="36" cy="58" r="6" fill="#ffffff"
                    opacity="0.6"/>

            <circle cx="187" cy="43" r="8" fill="#ffffff"
                    opacity="0.6"/>

        </svg>

    </section>

    <!-- Dashboard Options -->

    <section class="section-heading">

        <h2>Your Student Dashboard</h2>

        <p>Choose an option to continue.</p>

    </section>

    <section class="cards">

        <!-- Available Exams -->

        <div class="card">

            <div class="card-icon exam-icon">📝</div>

            <h3>Available Exams</h3>

            <p>
                View available examinations and start your
                online test whenever you are ready.
            </p>

            <a href="exams.php" class="card-link">
                Explore Exams →
            </a>

        </div>

        <!-- My Results -->

        <div class="card">

            <div class="card-icon result-icon">📊</div>

            <h3>My Results</h3>

            <p>
                Check your examination scores and review
                your previous exam performance.
            </p>

            <a href="results.php" class="card-link">
                View Results →
            </a>

        </div>

        <!-- My Profile -->

        <div class="card">

            <div class="card-icon profile-icon">👤</div>

            <h3>My Profile</h3>

            <p>
                View your registered student information
                and account details.
            </p>

            <a href="profile.php" class="card-link">
                View Profile →
            </a>

        </div>

    </section>

    <!-- Student Information -->

    <section class="info-section">

        <h3>👤 Student Information</h3>

        <div class="info-details">

            <div class="info-item">

                <small>Student Name</small>

                <strong>
                    <?php echo htmlspecialchars($student_name); ?>
                </strong>

            </div>

            <div class="info-item">

                <small>Registered Email</small>

                <strong>
                    <?php echo htmlspecialchars($student_email); ?>
                </strong>

            </div>

        </div>

    </section>

</main>

<footer>
    © 2026 Online Examination System. All Rights Reserved.
</footer>

</body>
</html>
