<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

include "db.php";

$message = '';
$messageType = '';
$selectedStaffId = isset($_POST['staff_id']) ? trim($_POST['staff_id']) : '';
$staffPassword = isset($_POST['password']) ? $_POST['password'] : '';
$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($selectedStaffId === '') {
        $message = 'Please enter a Staff ID.';
        $messageType = 'error';
    } elseif ($action !== 'delete' && $staffPassword === '') {
        $message = 'Please enter a password.';
        $messageType = 'error';
    } elseif ($action === 'add') {
        $checkStmt = $conn->prepare("SELECT StaffId FROM Staff WHERE StaffId = ?");
        $checkStmt->bind_param("s", $selectedStaffId);
        $checkStmt->execute();
        $existingStaff = $checkStmt->get_result();
        $checkStmt->close();

        if ($existingStaff->num_rows > 0) {
            $message = 'A staff member with this Staff ID already exists.';
            $messageType = 'error';
        } else {
            $stmt = $conn->prepare("INSERT INTO Staff (StaffId, Password) VALUES (?, ?)");
            if ($stmt) {
                $stmt->bind_param("ss", $selectedStaffId, $staffPassword);
                $stmt->execute();
                $message = 'Staff member added successfully.';
                $messageType = 'success';
                $stmt->close();
            }
        }
    } elseif ($action === 'update') {
        $stmt = $conn->prepare("UPDATE Staff SET Password = ? WHERE StaffId = ?");
        if ($stmt) {
            $stmt->bind_param("ss", $staffPassword, $selectedStaffId);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                $message = 'Staff member updated successfully.';
                $messageType = 'success';
            } else {
                $message = 'No staff member was updated.';
                $messageType = 'error';
            }
            $stmt->close();
        }
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM Staff WHERE StaffId = ?");
        if ($stmt) {
            $stmt->bind_param("s", $selectedStaffId);
            if ($stmt->execute() && $stmt->affected_rows > 0) {
                $message = 'Staff member deleted successfully.';
                $messageType = 'success';
                $selectedStaffId = '';
                $staffPassword = '';
            } else {
                $message = 'Staff member was not found or could not be deleted.';
                $messageType = 'error';
            }
            $stmt->close();
        }
    }
}

$staffMembers = [];
$result = $conn->query("SELECT StaffId, Password FROM Staff ORDER BY StaffId");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $staffMembers[] = $row;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Staff</title>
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
            max-width: 820px;
            margin: 0 auto;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 16px;
        }
        h1 {
            margin: 0;
            font-size: clamp(1.8rem, 2vw, 2.5rem);
            color: #0f172a;
        }
        .back-btn, .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 12px;
            padding: 11px 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .back-btn {
            background: #e2e8f0;
            color: #0f172a;
        }
        .panel {
            background: rgba(255,255,255,0.96);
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
        .success { color:#18592b; background:#e0f8e9; border:1px solid #9dd2aa; }
        .error { color:#861d1d; background:#fdecea; border:1px solid #f1a8a2; }
        form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .form-row {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        label {
            min-width: 130px;
            font-weight: 600;
            color: #334155;
        }
        input {
            flex: 1 1 260px;
            min-width: 250px;
            padding: 11px 12px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: #fff;
            font-size: 1rem;
        }
        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }
        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 4px;
        }
        .action-btn {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            box-shadow: 0 10px 20px rgba(37,99,235,0.20);
        }
        .action-btn[value="delete"] {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            box-shadow: 0 10px 20px rgba(239,68,68,0.22);
        }
    </style>
    <link rel="stylesheet" href="assets/campus-theme.css">
</head>
<body>
    <div class="page-shell">
        <div class="top-bar">
            <h1>Manage Staff</h1>
            <a href="admin_welcome.php" class="back-btn">Back</a>
        </div>

        <div class="panel">
            <?php if ($message): ?>
                <div class="message <?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="post" autocomplete="off" onsubmit="return confirmDelete(event);">
                <div class="form-row">
                    <label for="staff_id">Staff ID</label>
                    <input list="staff_ids" type="text" id="staff_id" name="staff_id" value="<?php echo htmlspecialchars($selectedStaffId); ?>" autocomplete="off" required>
                    <datalist id="staff_ids">
                        <?php foreach ($staffMembers as $staff): ?>
                            <option value="<?php echo htmlspecialchars($staff['StaffId']); ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>

                <div class="form-row">
                    <label for="password">Password</label>
                    <input type="text" id="password" name="password" value="<?php echo htmlspecialchars($staffPassword); ?>">
                </div>

                <div class="buttons">
                    <button type="submit" class="action-btn" name="action" value="add">Add</button>
                    <button type="submit" class="action-btn" name="action" value="update">Update</button>
                    <button type="submit" class="action-btn" name="action" value="delete">Delete</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const staffMembers = <?php echo json_encode($staffMembers); ?>;
        const staffIdInput = document.getElementById('staff_id');
        const passwordInput = document.getElementById('password');

        staffIdInput.addEventListener('input', function () {
            const staff = staffMembers.find(item => item.StaffId === this.value);
            if (staff) {
                passwordInput.value = staff.Password;
            }
        });

        function confirmDelete(event) {
            if (event.submitter && event.submitter.value === 'delete') {
                return window.confirm('Are you sure you want to delete this staff member?');
            }
            return true;
        }
    </script>

</body>
</html>
