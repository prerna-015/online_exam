
<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: exams.php");
    exit();
}

$student_id = (int)$_SESSION['student_id'];
$exam_id = filter_input(INPUT_POST, 'exam_id', FILTER_VALIDATE_INT);

if (!$exam_id || $exam_id <= 0) {
    header("Location: exams.php");
    exit();
}

// Get exam details
$exam_stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM exams WHERE id = ?"
);

mysqli_stmt_bind_param($exam_stmt, "i", $exam_id);
mysqli_stmt_execute($exam_stmt);

$exam_result = mysqli_stmt_get_result($exam_stmt);

if (!$exam_result || mysqli_num_rows($exam_result) !== 1) {
    die("Exam not found.");
}

$exam = mysqli_fetch_assoc($exam_result);

mysqli_stmt_close($exam_stmt);

// Check the existing exam timer
// Timer logic is kept unchanged
$timer_key = "exam_start_" . $student_id . "_" . $exam_id;

if (!isset($_SESSION[$timer_key])) {
    die("Exam session not found. Please open the exam again.");
}

$duration_seconds = max(1, (int)$exam['duration']) * 60;
$start_time = (int)$_SESSION[$timer_key];

// Allow 10 seconds for final form submission
if (time() > $start_time + $duration_seconds + 10) {
    unset($_SESSION[$timer_key]);
    die("The exam time has expired. Please return to the dashboard.");
}

// Get questions and calculate score
$question_stmt = mysqli_prepare(
    $conn,
    "SELECT id, correct_answer
     FROM questions
     WHERE exam_id = ?
     ORDER BY id ASC"
);

mysqli_stmt_bind_param($question_stmt, "i", $exam_id);
mysqli_stmt_execute($question_stmt);

$question_result = mysqli_stmt_get_result($question_stmt);

$total_questions = mysqli_num_rows($question_result);
$score = 0;

$answers = isset($_POST['answer']) && is_array($_POST['answer'])
    ? $_POST['answer']
    : [];

while ($question = mysqli_fetch_assoc($question_result)) {

    $question_id = (int)$question['id'];

    $correct_answer = strtoupper(
        trim($question['correct_answer'])
    );

    if (
        isset($answers[$question_id]) &&
        is_string($answers[$question_id])
    ) {
        $student_answer = strtoupper(
            trim($answers[$question_id])
        );

        if (
            in_array($student_answer, ['A', 'B', 'C', 'D'], true) &&
            $student_answer === $correct_answer
        ) {
            $score++;
        }
    }
}

mysqli_stmt_close($question_stmt);

// Calculate percentage
$percentage = $total_questions > 0
    ? round(($score / $total_questions) * 100, 2)
    : 0;

// Save result in database
$insert_stmt = mysqli_prepare(
    $conn,
    "INSERT INTO results
     (student_id, exam_id, score, total_questions)
     VALUES (?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $insert_stmt,
    "iiii",
    $student_id,
    $exam_id,
    $score,
    $total_questions
);

if (!mysqli_stmt_execute($insert_stmt)) {
    die("Unable to save the exam result. Please contact the administrator.");
}

mysqli_stmt_close($insert_stmt);

// Clear timer after successful submission
// This also prevents the same timer session from saving another result
unset($_SESSION[$timer_key]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Exam Result</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #faf9fc, #eef3fa);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #444;
            padding: 20px;
        }

        .result-box {
            width: 500px;
            max-width: 100%;
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(80, 80, 120, .12);
        }

        h1 {
            color: #55506f;
            margin-bottom: 15px;
        }

        .exam-title {
            color: #666;
            font-size: 17px;
            margin-bottom: 25px;
        }

        h2 {
            color: #7770a8;
            font-size: 40px;
            margin: 20px 0;
        }

        .score-label {
            font-size: 17px;
            color: #555;
        }

        .percentage {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #f1eff8;
            color: #625b91;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
        }

        .button {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 22px;
            background: #7770a8;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: .3s;
        }

        .button:hover {
            background: #625b91;
        }

        @media (max-width: 500px) {
            .result-box {
                padding: 28px 20px;
            }

            h2 {
                font-size: 34px;
            }
        }
    </style>
</head>

<body>

    <div class="result-box">

        <h1>Exam Completed!</h1>

        <p class="exam-title">
            <?php echo htmlspecialchars($exam['title'], ENT_QUOTES, 'UTF-8'); ?>
        </p>

        <h2>
            <?php echo $score . " / " . $total_questions; ?>
        </h2>

        <p class="score-label">Your Score</p>

        <div class="percentage">
            <?php echo $percentage; ?>%
        </div>

        <br>

        <a href="dashboard.php" class="button">
            Back to Dashboard
        </a>

    </div>

</body>
</html>
