
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/database.php";

$students_query = mysqli_query(
    $conn,
    "SELECT id, name, email FROM students ORDER BY id DESC"
);

if (!$students_query) {
    die("Unable to fetch student details.");
}

$total_students = mysqli_num_rows($students_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students | Online Examination System</title>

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
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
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
            margin-bottom: 25px;
            max-width: 260px;
        }

        .summary h2 {
            color: #7770a8;
            font-size: 32px;
            margin: 8px 0 0;
        }

        .summary p {
            margin: 0;
            color: #777;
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
            min-width: 550px;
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

        tr:hover td {
            background: #f8f7fc;
        }

        .student-id {
            color: #625b91;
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

            .header {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Registered Students</h1>
            <p class="subtitle">View all students registered in the system.</p>
        </div>

        <a href="dashboard.php" class="back-btn">
            Back to Dashboard
        </a>
    </div>

    <div class="summary">
        <p>Total Registered Students</p>
        <h2><?php echo $total_students; ?></h2>
    </div>

    <div class="table-card">

        <h2>Student Details</h2>

        <table>
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Email Address</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($total_students > 0): ?>

                <?php
                $sr_no = 1;

                while ($student = mysqli_fetch_assoc($students_query)):
                ?>

                    <tr>
                        <td><?php echo $sr_no++; ?></td>

                        <td class="student-id">
                            <?php echo htmlspecialchars($student['id']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($student['name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($student['email']); ?>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="4" class="empty">
                        No students registered yet.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
