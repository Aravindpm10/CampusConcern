<?php

session_start();

include "db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #eef6ff 0%, #eefbf6 100%);
            color: #1f2937;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .container {
            width: min(100%, 560px);
        }
        .card {
            background: rgba(255,255,255,0.98);
            border: 1px solid #dfeaf6;
            border-radius: 22px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.10);
            padding: 28px 26px;
        }
        h1 {
            margin: 0 0 10px;
            font-size: 2rem;
            color: #0f172a;
        }
        h2 {
            margin: 0 0 20px;
            color: #475569;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        label {
            font-weight: 600;
            color: #334155;
        }
        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 1rem;
            background: #fff;
        }
        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }
        button {
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            font-size: 1rem;
            font-weight: 600;
            padding: 12px 16px;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.25);
        }
        .message {
            margin-top: 18px;
            padding: 12px 14px;
            border-radius: 12px;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
    </style>
    <link rel="stylesheet" href="assets/campus-theme.css">
</head>

<body>
    <div class="container">
        <div class="card">
            <h1>Welcome <?php echo htmlspecialchars($student_id); ?></h1>
            <h2>Change Your Password</h2>

            <form method="POST">
                <div class="field">
                    <label>Current Password:</label>
                    <input type="password" name="current_password" required>
                </div>

                <div class="field">
                    <label>New Password:</label>
                    <input type="password" name="new_password" required>
                </div>

                <div class="field">
                    <label>Confirm New Password:</label>
                    <input type="password" name="confirm_password" required>
                </div>

                <button type="submit" name="update_password">Update Password</button>
            </form>
        </div>
    </div>
</body>
</html>

<?php

if (isset($_POST['update_password'])) {

    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check current password
    $sql = "SELECT Password FROM Students WHERE StudentId = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $student_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $student = $result->fetch_assoc();

    if ($current_password != $student['Password']) {

        echo "<p>Current password is incorrect.</p>";

    } elseif ($new_password != $confirm_password) {

        echo "<p>New password and confirm password do not match.</p>";

    } else {

        $sql = "UPDATE Students SET Password = ? WHERE StudentId = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $new_password, $student_id);
        $stmt->execute();

        echo "<p>Password updated successfully.</p>";

        header("refresh:2;url=index.php");
    }
}

?>