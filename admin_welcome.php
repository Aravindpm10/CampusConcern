<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Welcome</title>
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
            margin-bottom: 28px;
            gap: 20px;
        }
        h1 {
            margin: 0;
            font-size: clamp(2rem, 3vw, 2.7rem);
            color: #0f172a;
        }
        .logout-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            font-weight: 600;
            box-shadow: 0 10px 22px rgba(239, 68, 68, 0.22);
        }
        .panel {
            background: rgba(255,255,255,0.96);
            border-radius: 22px;
            border: 1px solid #dbe8f5;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            padding: 28px;
        }
        .button-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
        }
        .admin-button {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 90px;
            border: none;
            border-radius: 18px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            text-decoration: none;
            font-size: 1.03rem;
            font-weight: 700;
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.20);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .admin-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 28px rgba(37, 99, 235, 0.22);
        }
    </style>
    <link rel="stylesheet" href="assets/campus-theme.css">
</head>
<body>
    <div class="page-shell">
        <div class="top-bar">
            <h1>Welcome <?php echo htmlspecialchars($admin_id); ?></h1>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="panel">
            <div class="button-grid">
                <a href="student_management.php" class="admin-button">Students</a>
                <a href="staff_management.php" class="admin-button">Staff</a>
                <a href="department_management.php" class="admin-button">Departments</a>
                <a href="student_concern_management.php" class="admin-button">Students Concern</a>
                <a href="staff_concern_management.php" class="admin-button">Staff Concern</a>
            </div>
        </div>
    </div>
</body>
</html>
