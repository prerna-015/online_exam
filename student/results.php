
<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

$student_id = (int)$_SESSION['student_id'];

// Fetch student results
$stmt = mysqli_prepare(
    $conn,
    "SELECT results.id,
            results.score,
            results.total_questions,
            results.submitted_at,
            exams.title
     FROM results
     INNER JOIN exams ON results.exam_id = exams.id
     WHERE results.student_id = ?
     ORDER BY results.id DESC"
);

mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$results = [];
$total_exams = 0;
$total_score = 0;
$total_questions = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $results[] = $row;

    $total_exams++;
    $total_score += (int)$row['score'];
    $total_questions += (int)$row['total_questions'];
}

mysqli_stmt_close($stmt);

$overall_percentage = $total_questions > 0
    ? round(($total_score / $total_questions) * 100, 2)
    : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Results - Online Examination System</title>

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
            max-width: 1100px;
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
            margin: 0 0 8px;
            font-size: 30px;
        }

        .subtitle {
            color: #777;
            margin: 0;
            font-size: 15px;
        }

        .back-button {
            display: inline-block;
            background: #7770a8;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 9px;
            transition: .3s;
        }

        .back-button:hover {
            background: #625b91;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(80, 80, 120, .08);
        }

        .summary-card p {
            color: #777;
            margin: 0 0 12px;
            font-size: 15px;
        }

        .summary-card h2 {
            color: #7770a8;
            font-size: 30px;
            margin: 0;
        }

        .results-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 6px 20px rgba(80, 80, 120, .08);
            overflow: hidden;
        }

        .results-card h2 {
            color: #55506f;
            margin: 0 0 22px;
            font-size: 22px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #f1eff8;
            color: #625b91;
            padding: 15px;
            text-align: left;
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

        .percentage {
            color: #625b91;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            background: #eaf5ed;
            color: #39804c;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 40px 15px;
            color: #777;
            line-height: 1.7;
        }

        @media (max-width: 750px) {
            .summary {
                grid-template-columns: 1fr;
            }

            .header {
                align-items: flex-start;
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
            <h1>My Examination Results</h1>
            <p class="subtitle">
                View your completed examination results and performance.
            </p>
        </div>

        <a href="dashboard.php" class="back-button">
            Back to Dashboard
        </a>

    </div>

    <div class="summary">

        <div class="summary-card">
            <p>Total Exams Completed</p>
            <h2><?php echo $total_exams; ?></h2>
        </div>

        <div class="summary-card">
            <p>Total Marks Obtained</p>
            <h2>
                <?php echo $total_score . " / " . $total_questions; ?>
            </h2>
        </div>

        <div class="summary-card">
            <p>Overall Percentage</p>
            <h2><?php echo $overall_percentage; ?>%</h2>
        </div>

    </div>

    <div class="results-card">

        <h2>Examination History</h2>

        <?php if (count($results) > 0) { ?>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Exam Name</th>
                            <th>Score</th>
                            <th>Percentage</th>
                            <th>Submitted Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $sr_no = 1;

                    foreach ($results as $row) {

                        $score = (int)$row['score'];
                        $total = (int)$row['total_questions'];

                        $percentage = $total > 0
                            ? round(($score / $total) * 100, 2)
                            : 0;
                    ?>

                        <tr>

                            <td><?php echo $sr_no++; ?></td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $row['title'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>
                            </td>

                            <td>
                                <?php echo $score . " / " . $total; ?>
                            </td>

                            <td class="percentage">
                                <?php echo $percentage; ?>%
                            </td>

                            <td>
                                <?php
                                echo !empty($row['submitted_at'])
                                    ? date(
                                        "d-m-Y h:i A",
                                        strtotime($row['submitted_at'])
                                    )
                                    : "-";
                                ?>
                            </td>

                            <td>
                                <span class="status">Completed</span>
                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        <?php } else { ?>

            <div class="empty">
                <h3>No Results Available</h3>
                <p>
                    You have not completed any examination yet.
                    Your results will appear here after completing an exam.
                </p>
            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>
