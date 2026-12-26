
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

$message = "";
$error = "";

// Delete exam
if (isset($_GET['delete'])) {

    $delete_id = filter_input(INPUT_GET, 'delete', FILTER_VALIDATE_INT);

    if ($delete_id && $delete_id > 0) {

        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM exams WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $delete_id);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Exam deleted successfully.";
        } else {
            $error = "Unable to delete exam.";
        }

        mysqli_stmt_close($stmt);
    }

    header("Location: exams.php");
    exit();
}

// Add or update exam
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $edit_id = filter_input(INPUT_POST, 'edit_id', FILTER_VALIDATE_INT);

    if ($title === "") {

        $error = "Please enter the exam title.";

    } else {

        if ($edit_id && $edit_id > 0) {

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE exams SET title = ?, description = ? WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssi",
                $title,
                $description,
                $edit_id
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Exam updated successfully.";
            } else {
                $error = "Unable to update exam.";
            }

        } else {

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO exams (title, description, total_questions, duration)
                 VALUES (?, ?, 0, 0)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ss",
                $title,
                $description
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Exam added successfully.";
            } else {
                $error = "Unable to add exam.";
            }
        }

        mysqli_stmt_close($stmt);
    }
}

// Get exam details for editing
$edit_exam = null;

if (isset($_GET['edit'])) {

    $edit_id = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);

    if ($edit_id && $edit_id > 0) {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT * FROM exams WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $edit_id);
        mysqli_stmt_execute($stmt);

        $edit_result = mysqli_stmt_get_result($stmt);

        if ($edit_result && mysqli_num_rows($edit_result) === 1) {
            $edit_exam = mysqli_fetch_assoc($edit_result);
        }

        mysqli_stmt_close($stmt);
    }
}

// Get all exams
$exam_result = mysqli_query(
    $conn,
    "SELECT * FROM exams ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Exams - Online Examination System</title>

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

        .form-card,
        .table-card {
            background: white;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(80, 80, 120, .08);
            margin-bottom: 28px;
        }

        .card-title {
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
        textarea:focus {
            border-color: #7770a8;
            box-shadow: 0 0 0 3px rgba(119, 112, 168, .10);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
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

        .cancel-button {
            display: inline-block;
            margin-left: 10px;
            padding: 13px 20px;
            background: #eeeef3;
            color: #55506f;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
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

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
        }

        th {
            background: #f1eff8;
            color: #625b91;
            text-align: left;
            padding: 15px;
            font-size: 14px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .action {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            margin: 3px;
        }

        .edit {
            background: #f1eff8;
            color: #625b91;
        }

        .delete {
            background: #fff0f0;
            color: #c0392b;
        }

        .questions {
            background: #eaf5ed;
            color: #39804c;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 30px;
        }

        @media (max-width: 600px) {

            body {
                padding: 22px 12px;
            }

            .form-card,
            .table-card {
                padding: 20px 15px;
            }

            h1 {
                font-size: 25px;
            }

        }

    </style>

</head>

<body>

<div class="container">

    <div class="header">

        <div>
            <h1>Manage Exams</h1>
            <p class="subtitle">
                Create, update and manage examinations.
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

    <div class="form-card">

        <h2 class="card-title">
            <?php echo $edit_exam ? "Update Examination" : "Add New Examination"; ?>
        </h2>

        <form method="POST" action="">

            <input
                type="hidden"
                name="edit_id"
                value="<?php echo $edit_exam ? (int)$edit_exam['id'] : ''; ?>"
            >

            <label for="title">Exam Title</label>

            <input
                type="text"
                id="title"
                name="title"
                placeholder="Enter exam title"
                value="<?php
                    echo htmlspecialchars(
                        $edit_exam['title'] ?? ($_POST['title'] ?? ''),
                        ENT_QUOTES,
                        'UTF-8'
                    );
                ?>"
                required
            >

            <label for="description">Exam Description</label>

            <textarea
                id="description"
                name="description"
                placeholder="Enter exam description"
            ><?php
                echo htmlspecialchars(
                    $edit_exam['description'] ?? ($_POST['description'] ?? ''),
                    ENT_QUOTES,
                    'UTF-8'
                );
            ?></textarea>

            <button type="submit" class="submit-button">
                <?php echo $edit_exam ? "Update Exam" : "Add Exam"; ?>
            </button>

            <?php if ($edit_exam) { ?>

                <a href="exams.php" class="cancel-button">
                    Cancel
                </a>

            <?php } ?>

        </form>

    </div>

    <div class="table-card">

        <h2 class="card-title">Existing Examinations</h2>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>
                        <th>Sr. No.</th>
                        <th>Exam Title</th>
                        <th>Description</th>
                        <th>Total Questions</th>
                        <th>Duration</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                <?php if ($exam_result && mysqli_num_rows($exam_result) > 0) { ?>

                    <?php
                    $sr_no = 1;

                    while ($exam = mysqli_fetch_assoc($exam_result)) {
                    ?>

                        <tr>

                            <td><?php echo $sr_no++; ?></td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $exam['title'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $exam['description'] ?? '',
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>
                            </td>

                            <td>
                                <?php echo (int)$exam['total_questions']; ?>
                            </td>

                            <td>
                                <?php echo (int)$exam['duration']; ?> Minutes
                            </td>

                            <td>

                                <a
                                    href="exams.php?edit=<?php echo (int)$exam['id']; ?>"
                                    class="action edit"
                                >
                                    Edit
                                </a>

                                <a
                                    href="questions.php?exam_id=<?php echo (int)$exam['id']; ?>"
                                    class="action questions"
                                >
                                    Questions
                                </a>

                                <a
                                    href="exams.php?delete=<?php echo (int)$exam['id']; ?>"
                                    class="action delete"
                                    onclick="return confirm('Are you sure you want to delete this exam?');"
                                >
                                    Delete
                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="6" class="empty">
                            No examinations available.
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>
