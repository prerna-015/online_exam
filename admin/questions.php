
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

$message = "";
$error = "";

// Update total questions and duration automatically
function updateExamDetails($conn, $exam_id) {

    $count_stmt = mysqli_prepare(
        $conn,
        "SELECT COUNT(*) AS total FROM questions WHERE exam_id = ?"
    );

    mysqli_stmt_bind_param($count_stmt, "i", $exam_id);
    mysqli_stmt_execute($count_stmt);

    $count_result = mysqli_stmt_get_result($count_stmt);
    $count_data = mysqli_fetch_assoc($count_result);

    $total_questions = (int)$count_data['total'];

    mysqli_stmt_close($count_stmt);

    // 1 question = 1 minute
    $duration = $total_questions;

    $update_stmt = mysqli_prepare(
        $conn,
        "UPDATE exams
         SET total_questions = ?, duration = ?
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $update_stmt,
        "iii",
        $total_questions,
        $duration,
        $exam_id
    );

    mysqli_stmt_execute($update_stmt);
    mysqli_stmt_close($update_stmt);
}

// Synchronize all exam details
$all_exams = mysqli_query($conn, "SELECT id FROM exams");

if ($all_exams) {
    while ($exam_row = mysqli_fetch_assoc($all_exams)) {
        updateExamDetails($conn, (int)$exam_row['id']);
    }
}

// Add question
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_question'])) {

    $exam_id = filter_input(INPUT_POST, 'exam_id', FILTER_VALIDATE_INT);
    $question_text = trim($_POST['question_text'] ?? '');
    $option_a = trim($_POST['option_a'] ?? '');
    $option_b = trim($_POST['option_b'] ?? '');
    $option_c = trim($_POST['option_c'] ?? '');
    $option_d = trim($_POST['option_d'] ?? '');
    $correct_answer = strtoupper(trim($_POST['correct_answer'] ?? ''));

    if (
        !$exam_id || $exam_id <= 0 ||
        $question_text === '' ||
        $option_a === '' ||
        $option_b === '' ||
        $option_c === '' ||
        $option_d === '' ||
        !in_array($correct_answer, ['A', 'B', 'C', 'D'], true)
    ) {

        $error = "Please fill all fields correctly.";

    } else {

        $check_stmt = mysqli_prepare(
            $conn,
            "SELECT id FROM exams WHERE id = ?"
        );

        mysqli_stmt_bind_param($check_stmt, "i", $exam_id);
        mysqli_stmt_execute($check_stmt);

        $check_result = mysqli_stmt_get_result($check_stmt);

        if (!$check_result || mysqli_num_rows($check_result) !== 1) {

            $error = "Selected exam does not exist.";

        } else {

            $insert_stmt = mysqli_prepare(
                $conn,
                "INSERT INTO questions
                (exam_id, question, option_a, option_b, option_c, option_d, correct_answer)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $insert_stmt,
                "issssss",
                $exam_id,
                $question_text,
                $option_a,
                $option_b,
                $option_c,
                $option_d,
                $correct_answer
            );

            if (mysqli_stmt_execute($insert_stmt)) {

                updateExamDetails($conn, $exam_id);

                $message = "Question added successfully.";

            } else {

                $error = "Unable to add question.";
            }

            mysqli_stmt_close($insert_stmt);
        }

        mysqli_stmt_close($check_stmt);
    }
}

// Delete question
if (isset($_GET['delete'])) {

    $delete_id = filter_input(INPUT_GET, 'delete', FILTER_VALIDATE_INT);
    $exam_id = filter_input(INPUT_GET, 'exam_id', FILTER_VALIDATE_INT);

    if ($delete_id && $delete_id > 0 && $exam_id && $exam_id > 0) {

        $delete_stmt = mysqli_prepare(
            $conn,
            "DELETE FROM questions WHERE id = ? AND exam_id = ?"
        );

        mysqli_stmt_bind_param(
            $delete_stmt,
            "ii",
            $delete_id,
            $exam_id
        );

        if (mysqli_stmt_execute($delete_stmt)) {

            if (mysqli_stmt_affected_rows($delete_stmt) > 0) {

                updateExamDetails($conn, $exam_id);
                $message = "Question deleted successfully.";

            } else {

                $error = "Question not found.";
            }

        } else {

            $error = "Unable to delete question.";
        }

        mysqli_stmt_close($delete_stmt);

    } else {

        $error = "Invalid question details.";
    }
}

// Get selected exam
$selected_exam_id = filter_input(
    INPUT_GET,
    'exam_id',
    FILTER_VALIDATE_INT
);

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_question'])) {
    $selected_exam_id = $exam_id ?? $selected_exam_id;
}

if (!$selected_exam_id || $selected_exam_id <= 0) {
    $selected_exam_id = 0;
}

// Get all exams
$exams_result = mysqli_query(
    $conn,
    "SELECT * FROM exams ORDER BY id DESC"
);

// Get selected exam details
$selected_exam = null;

if ($selected_exam_id > 0) {

    $selected_stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM exams WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $selected_stmt,
        "i",
        $selected_exam_id
    );

    mysqli_stmt_execute($selected_stmt);

    $selected_result = mysqli_stmt_get_result($selected_stmt);

    if ($selected_result && mysqli_num_rows($selected_result) === 1) {
        $selected_exam = mysqli_fetch_assoc($selected_result);
    }

    mysqli_stmt_close($selected_stmt);
}

// Get questions of selected exam
$questions = null;

if ($selected_exam) {

    $question_list_stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM questions WHERE exam_id = ? ORDER BY id ASC"
    );

    mysqli_stmt_bind_param(
        $question_list_stmt,
        "i",
        $selected_exam_id
    );

    mysqli_stmt_execute($question_list_stmt);

    $questions = mysqli_stmt_get_result($question_list_stmt);
    mysqli_stmt_close($question_list_stmt);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Questions - Online Examination System</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #faf9fc, #eef3fa);
            min-height: 100vh;
            padding: 35px 20px;
            color: #444;
        }

        .container {
            max-width: 1150px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        h1 {
            color: #55506f;
            font-size: 30px;
            margin: 0 0 8px;
        }

        .subtitle {
            color: #888;
            margin: 0;
            font-size: 14px;
        }

        .back-button {
            background: #7770a8;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            transition: .3s;
        }

        .back-button:hover {
            background: #625b91;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(80, 80, 120, .08);
            margin-bottom: 28px;
        }

        .card h2 {
            color: #55506f;
            font-size: 21px;
            margin: 0 0 22px;
        }

        label {
            display: block;
            color: #55506f;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            font-family: Arial, sans-serif;
            outline: none;
            margin-bottom: 20px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #7770a8;
            box-shadow: 0 0 0 3px rgba(119, 112, 168, .10);
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 20px;
        }

        .submit-button {
            border: none;
            background: #7770a8;
            color: white;
            padding: 13px 24px;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            transition: .3s;
        }

        .submit-button:hover {
            background: #625b91;
        }

        .message {
            background: #eaf5ed;
            color: #39804c;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .error {
            background: #fff0f0;
            color: #c0392b;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .exam-info {
            background: #f1eff8;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 22px;
            color: #625b91;
            line-height: 1.8;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th {
            background: #f1eff8;
            color: #625b91;
            text-align: left;
            padding: 14px;
            font-size: 14px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            line-height: 1.5;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .delete-button {
            display: inline-block;
            background: #fff0f0;
            color: #c0392b;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 6px;
            font-size: 13px;
        }

        .correct-answer {
            color: #39804c;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #888;
        }

        @media (max-width: 650px) {

            body {
                padding: 22px 12px;
            }

            .card {
                padding: 20px 15px;
            }

            h1 {
                font-size: 25px;
            }

            .options-grid {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>

<body>

<div class="container">

    <div class="header">

        <div>
            <h1>Manage Questions</h1>
            <p class="subtitle">
                Add and manage MCQ questions for your examinations.
            </p>
        </div>

        <a href="dashboard.php" class="back-button">
            Back to Dashboard
        </a>

    </div>

    <?php if (!empty($message)) { ?>

        <div class="message">
            <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
        </div>

    <?php } ?>

    <?php if (!empty($error)) { ?>

        <div class="error">
            <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
        </div>

    <?php } ?>

    <div class="card">

        <h2>Select Examination</h2>

        <form method="GET" action="questions.php">

            <label for="exam_id">Choose Exam</label>

            <select
                name="exam_id"
                id="exam_id"
                onchange="this.form.submit()"
                required
            >

                <option value="">-- Select Examination --</option>

                <?php if ($exams_result) { ?>

                    <?php while ($exam_row = mysqli_fetch_assoc($exams_result)) { ?>

                        <option
                            value="<?php echo (int)$exam_row['id']; ?>"
                            <?php
                            echo $selected_exam_id === (int)$exam_row['id']
                                ? 'selected'
                                : '';
                            ?>
                        >
                            <?php
                            echo htmlspecialchars(
                                $exam_row['title'],
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>
                        </option>

                    <?php } ?>

                <?php } ?>

            </select>

        </form>

    </div>

    <?php if ($selected_exam) { ?>

        <div class="card">

            <h2>Add New Question</h2>

            <div class="exam-info">

                <strong>Selected Exam:</strong>
                <?php
                echo htmlspecialchars(
                    $selected_exam['title'],
                    ENT_QUOTES,
                    'UTF-8'
                );
                ?>

                <br>

                <strong>Total Questions:</strong>
                <?php echo (int)$selected_exam['total_questions']; ?>

                <br>

                <strong>Exam Duration:</strong>
                <?php echo (int)$selected_exam['duration']; ?> Minutes

                <br>

                <small>1 Question = 1 Minute</small>

            </div>

            <form method="POST" action="questions.php">

                <input
                    type="hidden"
                    name="exam_id"
                    value="<?php echo (int)$selected_exam_id; ?>"
                >

                <label for="question_text">Question</label>

                <textarea
                    id="question_text"
                    name="question_text"
                    placeholder="Enter your question"
                    required
                ></textarea>

                <div class="options-grid">

                    <div>
                        <label for="option_a">Option A</label>
                        <input
                            type="text"
                            id="option_a"
                            name="option_a"
                            placeholder="Enter option A"
                            required
                        >
                    </div>

                    <div>
                        <label for="option_b">Option B</label>
                        <input
                            type="text"
                            id="option_b"
                            name="option_b"
                            placeholder="Enter option B"
                            required
                        >
                    </div>

                    <div>
                        <label for="option_c">Option C</label>
                        <input
                            type="text"
                            id="option_c"
                            name="option_c"
                            placeholder="Enter option C"
                            required
                        >
                    </div>

                    <div>
                        <label for="option_d">Option D</label>
                        <input
                            type="text"
                            id="option_d"
                            name="option_d"
                            placeholder="Enter option D"
                            required
                        >
                    </div>

                </div>

                <label for="correct_answer">Correct Answer</label>

                <select
                    id="correct_answer"
                    name="correct_answer"
                    required
                >
                    <option value="">-- Select Correct Answer --</option>
                    <option value="A">Option A</option>
                    <option value="B">Option B</option>
                    <option value="C">Option C</option>
                    <option value="D">Option D</option>
                </select>

                <button
                    type="submit"
                    name="add_question"
                    class="submit-button"
                >
                    Add Question
                </button>

            </form>

        </div>

        <div class="card">

            <h2>Existing Questions</h2>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Q. No.</th>
                            <th>Question</th>
                            <th>Option A</th>
                            <th>Option B</th>
                            <th>Option C</th>
                            <th>Option D</th>
                            <th>Correct Answer</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($questions && mysqli_num_rows($questions) > 0) { ?>

                        <?php
                        $question_number = 1;

                        while ($question = mysqli_fetch_assoc($questions)) {
                        ?>

                            <tr>

                                <td><?php echo $question_number++; ?></td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $question['question'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($question['option_a'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($question['option_b'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($question['option_c'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($question['option_d'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td class="correct-answer">
                                    <?php echo htmlspecialchars($question['correct_answer'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>

                                    <a
                                        href="questions.php?exam_id=<?php echo (int)$selected_exam_id; ?>&delete=<?php echo (int)$question['id']; ?>"
                                        class="delete-button"
                                        onclick="return confirm('Are you sure you want to delete this question?');"
                                    >
                                        Delete
                                    </a>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="8" class="empty">
                                No questions added for this examination yet.
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    <?php } ?>

</div>

</body>
</html>
