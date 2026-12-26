
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

$query = "
    SELECT
        results.id,
        results.score,
        results.total_questions,
        results.submitted_at,
        students.name AS student_name,
        students.email AS student_email,
        exams.title AS exam_title
    FROM results
    INNER JOIN students ON results.student_id = students.id
    INNER JOIN exams ON results.exam_id = exams.id
    ORDER BY results.id DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Unable to fetch examination results.");
}

$total_results = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Examination Results | Online Examination System</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #faf9fc, #eef3fa);
            min-height: 100vh;
            color: #444;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            color: #55506f;
            margin: 0 0 8px;
        }

        .subtitle {
            color: #777;
            margin: 0;
        }

        .back-btn {
            display: inline-block;
            padding: 11px 20px;
            background: #7770a8;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .back-btn:hover {
            background: #625b91;
        }

        .summary {
            background: white;
            padding: 22px;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(80,80,120,.08);
            max-width: 260px;
            margin-bottom: 25px;
        }

        .summary p {
            margin: 0;
            color: #777;
        }

        .summary h2 {
            color: #7770a8;
            font-size: 32px;
            margin: 8px 0 0;
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(80,80,120,.10);
            overflow-x: auto;
        }

        .table-card h2 {
            color: #55506f;
            margin: 0 0 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #7770a8;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        tbody tr:hover td {
            background: #f8f7fc;
        }

        .score {
            color: #625b91;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            background: #eeebf8;
            color: #625b91;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        @media (max-width: 600px) {
            body {
                padding: 18px;
            }

            .table-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Examination Results</h1>
            <p class="subtitle">
                View examination scores and student performance.
            </p>
        </div>

        <a href="dashboard.php" class="back-btn">
            Back to Dashboard
        </a>
    </div>

    <div class="summary">
        <p>Total Exam Submissions</p>
        <h2><?php echo $total_results; ?></h2>
    </div>

    <div class="table-card">

        <h2>All Student Results</h2>

        <table>
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Student Name</th>
                    <th>Email</th>
                    <th>Exam Name</th>
                    <th>Score</th>
                    <th>Percentage</th>
                    <th>Submitted At</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($total_results > 0): ?>

                <?php
                $sr_no = 1;

                while ($row = mysqli_fetch_assoc($result)):

                    $score = (int)$row['score'];
                    $total = (int)$row['total_questions'];

                    $percentage = $total > 0
                        ? round(($score / $total) * 100, 2)
                        : 0;
                ?>

                    <tr>
                        <td><?php echo $sr_no++; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['student_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['student_email']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['exam_title']); ?>
                        </td>

                        <td class="score">
                            <?php echo $score . " / " . $total; ?>
                        </td>

                        <td>
                            <?php echo $percentage . "%"; ?>
                        </td>

                        <td>
                            <?php
                            echo !empty($row['submitted_at'])
                                ? htmlspecialchars($row['submitted_at'])
                                : "Not Available";
                            ?>
                        </td>

                        <td>
                            <span class="status">Completed</span>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" class="empty">
                        No examination results available yet.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
