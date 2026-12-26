
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

// Get total students
$student_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM students"
);
$total_students = mysqli_fetch_assoc($student_result)['total'];

// Get total exams
$exam_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM exams"
);
$total_exams = mysqli_fetch_assoc($exam_result)['total'];

// Get total questions
$question_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM questions"
);
$total_questions = mysqli_fetch_assoc($question_result)['total'];

$admin_name = $_SESSION['admin_name'] ?? 'Administrator';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - Online Examination System</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #faf9fc, #eef3fa);
            min-height: 100vh;
            color: #444;
        }

        .navbar {
            background: white;
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 15px rgba(80, 80, 120, .07);
            gap: 15px;
            flex-wrap: wrap;
        }

        .brand {
            color: #55506f;
            font-size: 21px;
            font-weight: bold;
        }

        .logout {
            background: #7770a8;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            transition: .3s;
        }

        .logout:hover {
            background: #625b91;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 40px 20px;
        }

        .welcome {
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(80, 80, 120, .08);
            margin-bottom: 30px;
        }

        .welcome h1 {
            color: #55506f;
            margin: 0 0 12px;
            font-size: 29px;
        }

        .welcome p {
            color: #777;
            margin: 0;
            line-height: 1.6;
        }

        .section-title {
            color: #55506f;
            font-size: 22px;
            margin-bottom: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(80, 80, 120, .07);
            border-left: 5px solid #7770a8;
        }

        .stat-card .icon {
            font-size: 27px;
            margin-bottom: 15px;
        }

        .stat-card p {
            color: #777;
            margin: 0 0 10px;
            font-size: 15px;
        }

        .stat-card h2 {
            color: #625b91;
            margin: 0;
            font-size: 30px;
        }

        .management-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .management-card {
            background: white;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(80, 80, 120, .07);
            text-decoration: none;
            color: inherit;
            transition: .3s;
            border: 1px solid transparent;
        }

        .management-card:hover {
            transform: translateY(-5px);
            border-color: #d9d5ed;
            box-shadow: 0 10px 25px rgba(80, 80, 120, .12);
        }

        .management-card .icon {
            width: 55px;
            height: 55px;
            background: #f1eff8;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 18px;
        }

        .management-card h3 {
            color: #55506f;
            margin: 0 0 10px;
            font-size: 19px;
        }

        .management-card p {
            color: #888;
            margin: 0;
            line-height: 1.6;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            padding: 25px 15px;
            color: #888;
            font-size: 13px;
        }

        @media (max-width: 750px) {

            .stats {
                grid-template-columns: 1fr;
            }

            .management-grid {
                grid-template-columns: 1fr;
            }

            .welcome h1 {
                font-size: 24px;
            }

            .container {
                padding: 25px 15px;
            }
        }

    </style>

</head>

<body>

    <div class="navbar">

        <div class="brand">
            Online Examination System
        </div>

        <a href="logout.php" class="logout">
            Logout
        </a>

    </div>

    <div class="container">

        <div class="welcome">

            <h1>
                Welcome, <?php echo htmlspecialchars($admin_name, ENT_QUOTES, 'UTF-8'); ?>!
            </h1>

            <p>
                Manage examinations, students, questions and results
                from your administration dashboard.
            </p>

        </div>

        <h2 class="section-title">Dashboard Overview</h2>

        <div class="stats">

            <div class="stat-card">

                <div class="icon">👨‍🎓</div>

                <p>Total Students</p>

                <h2><?php echo (int)$total_students; ?></h2>

            </div>

            <div class="stat-card">

                <div class="icon">📝</div>

                <p>Total Exams</p>

                <h2><?php echo (int)$total_exams; ?></h2>

            </div>

            <div class="stat-card">

                <div class="icon">📚</div>

                <p>Total Questions</p>

                <h2><?php echo (int)$total_questions; ?></h2>

            </div>

        </div>

        <h2 class="section-title">Management</h2>

        <div class="management-grid">

            <a href="exams.php" class="management-card">

                <div class="icon">📋</div>

                <h3>Manage Exams</h3>

                <p>
                    Create, update and manage examinations.
                </p>

            </a>

            <a href="questions.php" class="management-card">

                <div class="icon">❓</div>

                <h3>Manage Questions</h3>

                <p>
                    Add and delete MCQ questions for examinations.
                </p>

            </a>

            <a href="students.php" class="management-card">

                <div class="icon">👥</div>

                <h3>View Students</h3>

                <p>
                    View registered student information.
                </p>

            </a>

            <a href="results.php" class="management-card">

                <div class="icon">📊</div>

                <h3>View Results</h3>

                <p>
                    Check examination scores and student performance.
                </p>

            </a>

        </div>

    </div>

    <div class="footer">
        © <?php echo date("Y"); ?> Online Examination System. All Rights Reserved.
    </div>

</body>

</html>
