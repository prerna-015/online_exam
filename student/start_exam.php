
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

$exam_id = filter_input(INPUT_GET, 'exam_id', FILTER_VALIDATE_INT);

if (!$exam_id || $exam_id <= 0) {
    header("Location: exams.php");
    exit();
}

// Fetch Exam Details
$sql = "SELECT * FROM exams WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $exam_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$exam = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$exam) {
    header("Location: exams.php");
    exit();
}

// Fetch Questions
$sql = "SELECT * FROM questions WHERE exam_id = ? ORDER BY id ASC";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $exam_id);
mysqli_stmt_execute($stmt);

$question_result = mysqli_stmt_get_result($stmt);

$questions = [];

while ($row = mysqli_fetch_assoc($question_result)) {
    $questions[] = $row;
}

mysqli_stmt_close($stmt);

$exam_title = htmlspecialchars($exam['title']);
$total_questions = count($questions);

// Timer Calculation
// Duration is stored in minutes.
// 1 Question = 1 Minute.
$duration_seconds = max(1, (int)$exam['duration']) * 60;

$timer_key = "exam_start_" . $student_id . "_" . $exam_id;

// Start timer only once for this attempt
if (!isset($_SESSION[$timer_key])) {
    $_SESSION[$timer_key] = time();
}

// Calculate remaining time using server time
$start_time = (int) $_SESSION[$timer_key];

$elapsed_seconds = time() - $start_time;

$remaining_seconds = max(
    0,
    $duration_seconds - $elapsed_seconds
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Start Exam | Online Examination System</title>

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
    background: rgba(255,255,255,0.96);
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
    max-width: 1000px;
    margin: 35px auto;
    padding: 0 20px;
}

.exam-heading {
    text-align: center;
    margin-bottom: 28px;
}

.exam-heading h1 {
    color: #55506f;
    font-size: 29px;
    margin-bottom: 10px;
}

.exam-heading p {
    color: #777;
    font-size: 15px;
}

.exam-info {
    background: white;
    border-radius: 16px;
    padding: 22px 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    box-shadow: 0 7px 25px rgba(70,60,100,0.07);
    margin-bottom: 25px;
}

.exam-details h2 {
    color: #625b91;
    font-size: 20px;
    margin-bottom: 8px;
}

.exam-details p {
    color: #777;
    font-size: 14px;
}

.timer-box {
    background: #f0eef8;
    padding: 13px 22px;
    border-radius: 12px;
    text-align: center;
    min-width: 145px;
}

.timer-label {
    color: #777;
    font-size: 12px;
    margin-bottom: 6px;
    font-weight: bold;
}

#timer {
    color: #625b91;
    font-size: 27px;
    font-weight: bold;
    letter-spacing: 2px;
}

.timer-warning {
    background: #fff0ed;
}

.timer-warning #timer {
    color: #d64b43;
}

.progress-info {
    display: flex;
    justify-content: space-between;
    color: #777;
    font-size: 13px;
    margin-bottom: 10px;
}

.question-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 7px 25px rgba(70,60,100,0.06);
    border: 1px solid #f0edf6;
}

.question-title {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    margin-bottom: 20px;
}

.question-number {
    background: #7770a8;
    color: white;
    min-width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: bold;
    font-size: 14px;
}

.question-text {
    color: #444;
    font-size: 16px;
    line-height: 1.6;
    font-weight: bold;
    padding-top: 6px;
}

.options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 13px;
    margin-left: 47px;
}

.option {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 13px 15px;
    border: 1px solid #e8e4f1;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.2s;
    color: #555;
    font-size: 14px;
    line-height: 1.4;
}

.option:hover {
    background: #f7f5fc;
    border-color: #aaa3cc;
}

.option input {
    accent-color: #7770a8;
    width: 16px;
    height: 16px;
    cursor: pointer;
    flex-shrink: 0;
}

.option:has(input:checked) {
    background: #f0eef8;
    border-color: #7770a8;
    color: #625b91;
    font-weight: bold;
}

.submit-section {
    background: white;
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 7px 25px rgba(70,60,100,0.06);
    margin-top: 25px;
}

.submit-section p {
    color: #777;
    font-size: 14px;
    margin-bottom: 18px;
    line-height: 1.5;
}

.submit-btn {
    border: none;
    background: #7770a8;
    color: white;
    padding: 14px 35px;
    border-radius: 9px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.submit-btn:hover {
    background: #625b91;
    transform: translateY(-2px);
}

.empty-state {
    background: white;
    border-radius: 16px;
    text-align: center;
    padding: 50px 20px;
    box-shadow: 0 7px 25px rgba(70,60,100,0.07);
}

.empty-state h2 {
    color: #625b91;
    margin-bottom: 12px;
}

.empty-state p {
    color: #777;
    margin-bottom: 22px;
}

.back-btn {
    display: inline-block;
    text-decoration: none;
    background: #7770a8;
    color: white;
    padding: 12px 22px;
    border-radius: 9px;
    font-weight: bold;
}

.back-btn:hover {
    background: #625b91;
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
        font-size: 16px;
    }

    .nav-link {
        padding: 9px 12px;
        font-size: 12px;
    }

    .container {
        margin: 25px auto;
    }

    .exam-heading h1 {
        font-size: 24px;
    }

    .exam-info {
        padding: 20px;
    }

    .timer-box {
        width: 100%;
    }

    .options {
        grid-template-columns: 1fr;
        margin-left: 0;
    }

    .question-card {
        padding: 19px 15px;
    }

    .question-text {
        font-size: 14px;
    }

    .submit-btn {
        width: 100%;
    }

}

</style>

</head>

<body>

<nav class="navbar">

    <div class="logo">
        Online Examination System
    </div>

    <a href="exams.php" class="nav-link">
        ← Back to Exams
    </a>

</nav>

<div class="container">

    <div class="exam-heading">

        <h1>Online Examination</h1>

        <p>
            Read each question carefully and select the correct answer.
        </p>

    </div>

    <?php if ($total_questions > 0) { ?>

        <div class="exam-info">

            <div class="exam-details">

                <h2><?php echo $exam_title; ?></h2>

                <p>
                    Total Questions: <?php echo $total_questions; ?>

                    &nbsp; | &nbsp;

                    Duration: <?php echo (int)$exam['duration']; ?> Minutes
                </p>

            </div>

            <div class="timer-box" id="timerBox">

                <div class="timer-label">
                    TIME REMAINING
                </div>

                <div id="timer">00:00</div>

            </div>

        </div>

        <div class="progress-info">

            <span>Examination Questions</span>

            <span>
                <?php echo $total_questions; ?> Questions
            </span>

        </div>

        <form method="POST" action="submit_exam.php" id="examForm">

            <input type="hidden"
                   name="exam_id"
                   value="<?php echo $exam_id; ?>">

            <?php
            $number = 1;

            foreach ($questions as $question) {

                $question_id = (int)$question['id'];

                $question_text = htmlspecialchars(
                    $question['question']
                );
            ?>

                <div class="question-card">

                    <div class="question-title">

                        <div class="question-number">
                            <?php echo $number; ?>
                        </div>

                        <div class="question-text">
                            <?php echo $question_text; ?>
                        </div>

                    </div>

                    <div class="options">

                        <label class="option">

                            <input type="radio"
                                   name="answer[<?php echo $question_id; ?>]"
                                   value="A"
                                   required>

                            <span>
                                A. <?php echo htmlspecialchars($question['option_a']); ?>
                            </span>

                        </label>

                        <label class="option">

                            <input type="radio"
                                   name="answer[<?php echo $question_id; ?>]"
                                   value="B">

                            <span>
                                B. <?php echo htmlspecialchars($question['option_b']); ?>
                            </span>

                        </label>

                        <label class="option">

                            <input type="radio"
                                   name="answer[<?php echo $question_id; ?>]"
                                   value="C">

                            <span>
                                C. <?php echo htmlspecialchars($question['option_c']); ?>
                            </span>

                        </label>

                        <label class="option">

                            <input type="radio"
                                   name="answer[<?php echo $question_id; ?>]"
                                   value="D">

                            <span>
                                D. <?php echo htmlspecialchars($question['option_d']); ?>
                            </span>

                        </label>

                    </div>

                </div>

            <?php
                $number++;
            }
            ?>

            <div class="submit-section">

                <p>
                    Check your selected answers before submitting
                    your examination.
                </p>

                <button type="submit" class="submit-btn">
                    Submit Examination →
                </button>

            </div>

        </form>

    <?php } else { ?>

        <div class="empty-state">

            <h2>No Questions Available</h2>

            <p>
                Questions have not been added to this examination yet.
                Please contact the administrator.
            </p>

            <a href="exams.php" class="back-btn">
                ← Back to Exams
            </a>

        </div>

    <?php } ?>

</div>

<footer>
    © 2026 Online Examination System. All Rights Reserved.
</footer>

<?php if ($total_questions > 0) { ?>

<script>

// Get remaining time from PHP
const initialRemainingSeconds =
    <?php echo (int)$remaining_seconds; ?>;

// Calculate the actual deadline
const deadline = Date.now() + (initialRemainingSeconds * 1000);

const timerDisplay = document.getElementById("timer");
const timerBox = document.getElementById("timerBox");
const examForm = document.getElementById("examForm");

let submitted = false;
let timerInterval = null;

function updateTimer() {

    // Calculate remaining time using real clock
    const millisecondsLeft = deadline - Date.now();

    const remainingSeconds = Math.max(
        0,
        Math.ceil(millisecondsLeft / 1000)
    );

    const minutes = Math.floor(remainingSeconds / 60);
    const seconds = remainingSeconds % 60;

    timerDisplay.textContent =
        String(minutes).padStart(2, "0") + ":" +
        String(seconds).padStart(2, "0");

    // Warning in the last minute
    if (remainingSeconds <= 60) {
        timerBox.classList.add("timer-warning");
    }

    // Auto submit when time is over
    if (remainingSeconds <= 0) {

        if (!submitted) {

            submitted = true;

            if (timerInterval !== null) {
                clearInterval(timerInterval);
            }

            examForm.submit();
        }

        return;
    }
}

// Show initial time
updateTimer();

// Start timer only when time is available
if (!submitted) {

    timerInterval = setInterval(function() {
        updateTimer();
    }, 200);

}

// Stop timer after manual submission
examForm.addEventListener("submit", function() {

    submitted = true;

    if (timerInterval !== null) {
        clearInterval(timerInterval);
    }

});

</script>

<?php } ?>

</body>
</html>
