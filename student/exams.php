
<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

$sql = "SELECT * FROM exams ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Available Exams | Online Examination System</title>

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
}

.logo {
    color: #625b91;
    font-size: 23px;
    font-weight: 750;
}

.back-btn {
    text-decoration: none;
    background: #7770a8;
    color: white;
    padding: 10px 19px;
    border-radius: 9px;
    font-weight: 600;
    transition: 0.3s;
}

.back-btn:hover {
    background: #625b91;
    transform: translateY(-2px);
}

/* Main Container */

.container {
    width: 90%;
    max-width: 1200px;
    margin: 35px auto;
}

/* Hero Section */

.hero {
    background: linear-gradient(120deg, #7770a8, #625b91);
    padding: 38px 42px;
    border-radius: 22px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    box-shadow: 0 10px 30px rgba(98,91,145,0.18);
}

.hero-content h1 {
    font-size: 30px;
    margin-bottom: 12px;
}

.hero-content p {
    color: #f0eef9;
    line-height: 1.7;
    font-size: 15px;
    max-width: 550px;
}

.hero-art {
    width: 180px;
    min-width: 150px;
}

/* Heading */

.section-heading {
    margin: 38px 0 23px;
}

.section-heading h2 {
    color: #625b91;
    font-size: 25px;
    margin-bottom: 8px;
}

.section-heading p {
    color: #88849a;
    font-size: 14px;
}

/* Exam Grid */

.exam-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 23px;
}

.exam-card {
    background: white;
    border: 1px solid #eeecf5;
    border-radius: 18px;
    padding: 27px;
    box-shadow: 0 7px 25px rgba(65,55,100,0.07);
    transition: 0.3s;
    display: flex;
    flex-direction: column;
}

.exam-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 13px 30px rgba(65,55,100,0.12);
}

.exam-icon {
    width: 58px;
    height: 58px;
    border-radius: 15px;
    background: #eeeafa;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 29px;
    margin-bottom: 20px;
}

.exam-card h3 {
    color: #55506f;
    font-size: 19px;
    line-height: 1.5;
    margin-bottom: 18px;
    min-height: 55px;
}

/* Exam Details */

.exam-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 22px;
}

.detail-box {
    background: #faf9fc;
    padding: 13px 10px;
    border-radius: 10px;
    text-align: center;
}

.detail-box span {
    display: block;
    color: #88849a;
    font-size: 12px;
    margin-bottom: 6px;
}

.detail-box strong {
    color: #625b91;
    font-size: 17px;
}

/* Start Button */

.start-btn {
    display: block;
    width: 100%;
    margin-top: auto;
    padding: 13px;
    background: linear-gradient(135deg, #8179b4, #625b91);
    color: white;
    text-decoration: none;
    text-align: center;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 650;
    transition: 0.3s;
}

.start-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(98,91,145,0.25);
}

/* Empty State */

.empty-box {
    background: white;
    border: 1px solid #eeecf5;
    border-radius: 18px;
    padding: 55px 25px;
    text-align: center;
    box-shadow: 0 7px 25px rgba(65,55,100,0.06);
}

.empty-icon {
    font-size: 55px;
    margin-bottom: 18px;
}

.empty-box h3 {
    color: #625b91;
    font-size: 22px;
    margin-bottom: 10px;
}

.empty-box p {
    color: #88849a;
    font-size: 14px;
    line-height: 1.6;
}

/* Footer */

footer {
    text-align: center;
    padding: 25px 15px;
    color: #88849a;
    font-size: 13px;
}

/* Responsive */

@media(max-width: 900px) {
    .exam-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px) {

    header {
        padding: 15px 5%;
        gap: 10px;
    }

    .logo {
        font-size: 17px;
    }

    .back-btn {
        padding: 9px 12px;
        font-size: 13px;
    }

    .container {
        width: 92%;
        margin: 22px auto;
    }

    .hero {
        padding: 28px 23px;
    }

    .hero-content h1 {
        font-size: 23px;
    }

    .hero-art {
        display: none;
    }

    .exam-grid {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .exam-card {
        padding: 23px;
    }

    .section-heading h2 {
        font-size: 22px;
    }
}

</style>

</head>

<body>

<header>

    <div class="logo">
        Online Examination System
    </div>

    <a href="dashboard.php" class="back-btn">
        ← Back to Dashboard
    </a>

</header>

<main class="container">

    <!-- Hero Section -->

    <section class="hero">

        <div class="hero-content">

            <h1>Available Examinations 📝</h1>

            <p>
                Explore your available examinations.
                Check the exam duration and total questions,
                then click Start Exam when you are ready.
            </p>

        </div>

        <svg class="hero-art" viewBox="0 0 220 190"
             xmlns="http://www.w3.org/2000/svg">

            <circle cx="110" cy="90" r="83"
                    fill="#ffffff" opacity="0.13"/>

            <rect x="48" y="30" width="125" height="125"
                  rx="13" fill="#ffffff"/>

            <rect x="65" y="48" width="91" height="90"
                  rx="7" fill="#eeeafa"/>

            <rect x="82" y="65" width="57" height="7"
                  rx="3" fill="#aaa2ce"/>

            <path d="M82 91 L88 97 L100 84"
                  fill="none" stroke="#7770a8"
                  stroke-width="4" stroke-linecap="round"
                  stroke-linejoin="round"/>

            <rect x="107" y="89" width="32" height="6"
                  rx="3" fill="#c9c3e0"/>

            <path d="M82 112 L88 118 L100 105"
                  fill="none" stroke="#7770a8"
                  stroke-width="4" stroke-linecap="round"
                  stroke-linejoin="round"/>

            <rect x="107" y="110" width="32" height="6"
                  rx="3" fill="#c9c3e0"/>

            <circle cx="180" cy="135" r="18"
                    fill="#aaa2ce"/>

            <path d="M172 135 L178 141 L189 128"
                  fill="none" stroke="white"
                  stroke-width="4" stroke-linecap="round"
                  stroke-linejoin="round"/>

        </svg>

    </section>

    <!-- Exams Heading -->

    <section class="section-heading">

        <h2>Choose Your Examination</h2>

        <p>
            Select an examination to view its details and begin your test.
        </p>

    </section>

    <!-- Exam Cards -->

    <section class="exam-grid">

        <?php if ($result && mysqli_num_rows($result) > 0) { ?>

            <?php while ($exam = mysqli_fetch_assoc($result)) { ?>

                <div class="exam-card">

                    <div class="exam-icon">📚</div>

                    <h3>
                        <?php echo htmlspecialchars($exam['title']); ?>
                    </h3>

                    <div class="exam-details">

                        <div class="detail-box">

                            <span>Duration</span>

                            <strong>
                                <?php echo (int)$exam['duration']; ?>
                                min
                            </strong>

                        </div>

                        <div class="detail-box">

                            <span>Total Questions</span>

                            <strong>
                                <?php echo (int)$exam['total_questions']; ?>
                            </strong>

                        </div>

                    </div>

                    <a
                        href="start_exam.php?exam_id=<?php echo (int)$exam['id']; ?>"
                        class="start-btn"
                    >
                        Start Exam →
                    </a>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="empty-box">

                <div class="empty-icon">📭</div>

                <h3>No Exams Available</h3>

                <p>
                    There are currently no examinations available.
                    Please check again later.
                </p>

            </div>

        <?php } ?>

    </section>

</main>

<footer>
    © 2026 Online Examination System. All Rights Reserved.
</footer>

</body>
</html>
