<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

include "db.php";

$successMessage = '';
$errorMessage = '';
$selectedDepartment = '';
$enteredConcern = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedDepartment = isset($_POST['department']) ? $_POST['department'] : '';
    $enteredConcern = isset($_POST['concern']) ? trim($_POST['concern']) : '';

    if (empty($selectedDepartment) || empty($enteredConcern)) {
        $errorMessage = 'Please select a department and enter your concern.';
    } else {
        $stmt = $conn->prepare("INSERT INTO Students_Concern (StudentId, DepartmentId, Concern, Status, Remarks) VALUES (?, ?, ?, 'Pending', '')");

        if ($stmt) {
            $stmt->bind_param("sis", $student_id, $selectedDepartment, $enteredConcern);
            if ($stmt->execute()) {
                $successMessage = 'Your concern has been submitted.';
                $selectedDepartment = '';
                $enteredConcern = '';
            } else {
                $errorMessage = 'Could not submit your concern. Please try again.';
            }
            $stmt->close();
        } else {
            $errorMessage = 'Database error: could not prepare statement.';
        }
    }
}

$departments = [];
$sql = "SELECT DepartmentId, DepartmentName FROM Departments ORDER BY DepartmentId";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $departments[] = $row;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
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
            max-width: 760px;
            margin: 0 auto;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            gap: 16px;
        }
        h1 {
            margin: 0;
            font-size: clamp(2rem, 3vw, 2.7rem);
            color: #0f172a;
        }
        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .history-button, .logout-button, button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 12px;
            padding: 11px 16px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        .history-button {
            background: #e2e8f0;
            color: #0f172a;
        }
        .logout-button {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            box-shadow: 0 10px 22px rgba(239, 68, 68, 0.22);
        }
        .panel {
            background: rgba(255,255,255,0.97);
            border: 1px solid #dfeaf6;
            border-radius: 22px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            padding: 28px;
        }
        .message {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 12px;
            font-weight: 500;
        }
        .success {
            background-color: #e0f8e9;
            color: #18592b;
            border: 1px solid #9dd2aa;
        }
        .error {
            background-color: #fdecea;
            color: #861d1d;
            border: 1px solid #f1a8a2;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        label {
            display: inline-block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #334155;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: #fff;
            font-size: 1rem;
        }
        textarea {
            min-height: 130px;
            resize: vertical;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }
        .submit-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        button {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            box-shadow: 0 10px 20px rgba(37,99,235,0.20);
        }
        button[type="reset"] {
            background: #e2e8f0;
            color: #0f172a;
            box-shadow: none;
        }
    </style>
    <link rel="stylesheet" href="assets/campus-theme.css">
</head>

<body>
    <div class="page-shell">
        <div class="top-bar">
            <h1>Welcome <?php echo htmlspecialchars($student_id); ?></h1>
            <div class="actions">
                <a class="history-button" href="student_history.php">Concern History</a>
                <a class="logout-button" href="logout.php">Logout</a>
            </div>
        </div>

        <div class="panel">
            <?php if ($successMessage): ?>
                <div class="message success"><?php echo htmlspecialchars($successMessage); ?></div>
            <?php elseif ($errorMessage): ?>
                <div class="message error"><?php echo htmlspecialchars($errorMessage); ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div>
                    <label for="student_id">ID</label>
                    <input type="text" id="student_id" name="student_id" value="<?php echo htmlspecialchars($student_id); ?>" readonly />
                </div>

                <div>
                    <label for="department">Department Name</label>
                    <select id="department" name="department">
                        <option value="">Select Department</option>
                        <?php foreach ($departments as $department): ?>
                            <option value="<?php echo htmlspecialchars($department['DepartmentId']); ?>" <?php echo ($department['DepartmentId'] == $selectedDepartment) ? 'selected' : ''; ?>><?php echo htmlspecialchars($department['DepartmentName']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="concern">Concern</label>
                    <textarea id="concern" name="concern" rows="8"><?php echo htmlspecialchars($enteredConcern); ?></textarea>
                </div>

                <div class="submit-row">
                    <button type="submit">Submit</button>
                    <button type="reset">Reset</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>