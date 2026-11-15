<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

include "db.php";

$concerns = [];
$stmt = $conn->prepare("SELECT sc.Concern, d.DepartmentName, sc.Status, sc.Remarks FROM Students_Concern sc JOIN Departments d ON sc.DepartmentId = d.DepartmentId WHERE sc.StudentId = ? ORDER BY sc.ConcernId DESC");
if ($stmt) {
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $concerns[] = $row;
    }
    $stmt->close();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Concern History</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f3f8ff 0%, #eefbf5 100%);
            color: #1f2937;
            padding: 32px 20px;
        }
        .page-shell {
            max-width: 1100px;
            margin: 0 auto;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 16px;
        }
        h2 {
            margin: 0;
            font-size: clamp(1.7rem, 2vw, 2.3rem);
            color: #0f172a;
        }
        .panel {
            background: rgba(255,255,255,0.96);
            border: 1px solid #dfeaf6;
            border-radius: 22px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            padding: 28px;
        }
        .back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 12px;
            background: #e2e8f0;
            color: #0f172a;
            text-decoration: none;
            padding: 11px 16px;
            font-weight: 600;
        }
        .empty {
            padding: 18px 20px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            color: #475569;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 14px;
        }
        th, td {
            border: 1px solid #e2e8f0;
            padding: 12px 14px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #f8fafc;
            color: #334155;
        }
        tbody tr:nth-child(even) {
            background: #f8fafc;
        }
    </style>
    <link rel="stylesheet" href="assets/campus-theme.css">
</head>
<body>
    <div class="page-shell">
        <div class="top-bar">
            <h2>Concern History for <?php echo htmlspecialchars($student_id); ?></h2>
            <a href="welcome.php" class="back-btn">Back</a>
        </div>

        <div class="panel">
            <?php if (count($concerns) === 0): ?>
                <p class="empty">No concerns submitted yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Concern</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($concerns as $c): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($c['Concern']); ?></td>
                                <td><?php echo htmlspecialchars($c['DepartmentName']); ?></td>
                                <td><?php echo htmlspecialchars($c['Status']); ?></td>
                                <td><?php echo htmlspecialchars($c['Remarks']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>