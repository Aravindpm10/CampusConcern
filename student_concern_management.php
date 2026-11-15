<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

include "db.php";

$message = '';
$messageType = '';

$resolveConcernId = isset($_POST['resolve_concern_id']) ? trim($_POST['resolve_concern_id']) : '';
$resolveStatus = isset($_POST['resolve_status']) ? trim($_POST['resolve_status']) : '';
$resolveRemarks = isset($_POST['resolve_remarks']) ? trim($_POST['resolve_remarks']) : '';

$deleteConcernId = isset($_POST['delete_concern_id']) ? trim($_POST['delete_concern_id']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'resolve') {
        if ($resolveConcernId === '') {
            $message = 'Please select a pending concern ID to resolve.';
            $messageType = 'error';
        } elseif (!in_array($resolveStatus, ['Resolved', 'Invalid'], true)) {
            $message = 'Please select a valid status for this concern.';
            $messageType = 'error';
        } else {
            $checkStmt = $conn->prepare("SELECT ConcernId, Status FROM Students_Concern WHERE ConcernId = ?");
            $checkStmt->bind_param("i", $resolveConcernId);
            $checkStmt->execute();
            $result = $checkStmt->get_result();
            $checkStmt->close();

            if ($result->num_rows === 0) {
                $message = 'The selected concern was not found.';
                $messageType = 'error';
            } else {
                $concern = $result->fetch_assoc();
                if ($concern['Status'] !== 'Pending') {
                    $message = 'Only pending concerns can be resolved.';
                    $messageType = 'error';
                } else {
                    $updateStmt = $conn->prepare("UPDATE Students_Concern SET Status = ?, Remarks = ? WHERE ConcernId = ? AND Status = 'Pending'");
                    $updateStmt->bind_param("ssi", $resolveStatus, $resolveRemarks, $resolveConcernId);
                    if ($updateStmt->execute() && $updateStmt->affected_rows > 0) {
                        $message = 'Concern updated successfully.';
                        $messageType = 'success';
                        $resolveConcernId = '';
                        $resolveStatus = '';
                        $resolveRemarks = '';
                    } else {
                        $message = 'Unable to update the concern. Please try again.';
                        $messageType = 'error';
                    }
                    $updateStmt->close();
                }
            }
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delete_old') {
        if ($deleteConcernId === '') {
            $message = 'Please select a concern ID to delete.';
            $messageType = 'error';
        } else {
            $deleteStmt = $conn->prepare("DELETE FROM Students_Concern WHERE ConcernId = ?");
            $deleteStmt->bind_param("i", $deleteConcernId);

            if ($deleteStmt->execute() && $deleteStmt->affected_rows > 0) {
                $message = 'Concern deleted successfully.';
                $messageType = 'success';
                $deleteConcernId = '';
            } else {
                $message = 'Concern was not found or could not be deleted.';
                $messageType = 'error';
            }
            $deleteStmt->close();
        }
    }
}

$pendingConcerns = [];
$pendingResult = $conn->query("SELECT ConcernId, StudentId, DepartmentId, Concern, Status, Remarks FROM Students_Concern WHERE Status = 'Pending' ORDER BY ConcernId");
if ($pendingResult) {
    while ($row = $pendingResult->fetch_assoc()) {
        $pendingConcerns[] = $row;
    }
}

$allConcerns = [];
$allResult = $conn->query("SELECT ConcernId, StudentId, DepartmentId, Concern, Status, Remarks FROM Students_Concern ORDER BY ConcernId");
if ($allResult) {
    while ($row = $allResult->fetch_assoc()) {
        $allConcerns[] = $row;
    }
}

$selectedPendingConcern = null;
if ($resolveConcernId !== '') {
    foreach ($pendingConcerns as $concern) {
        if ((string)$concern['ConcernId'] === (string)$resolveConcernId) {
            $selectedPendingConcern = $concern;
            break;
        }
    }
}

$selectedDeleteConcern = null;
if ($deleteConcernId !== '') {
    foreach ($allConcerns as $concern) {
        if ((string)$concern['ConcernId'] === (string)$deleteConcernId) {
            $selectedDeleteConcern = $concern;
            break;
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Student Concerns</title>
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
            max-width: 980px;
            margin: 0 auto;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 16px;
        }
        h1, h2 {
            margin: 0;
            color: #0f172a;
        }
        h1 {
            font-size: clamp(1.8rem, 2vw, 2.5rem);
        }
        h2 {
            font-size: 1.35rem;
            margin-bottom: 18px;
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
            margin-bottom: 28px;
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
            align-items: flex-start;
            gap: 14px;
            flex-wrap: wrap;
        }
        label {
            min-width: 130px;
            font-weight: 600;
            color: #334155;
            padding-top: 10px;
        }
        input, select, textarea {
            flex: 1 1 350px;
            min-width: 250px;
            padding: 11px 12px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: #fff;
            font-size: 1rem;
        }
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }
        .action-btn {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            box-shadow: 0 10px 20px rgba(37,99,235,0.20);
        }
        .danger {
            background: linear-gradient(135deg, #ef4444, #dc2626) !important;
            box-shadow: 0 10px 20px rgba(239,68,68,0.22) !important;
        }
    </style>
    <link rel="stylesheet" href="assets/campus-theme.css">
</head>
<body>
    <div class="page-shell">
        <div class="top-bar">
            <h1>Manage Student Concerns</h1>
            <a href="admin_welcome.php" class="back-btn">Back</a>
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="panel">
            <h2>Resolve Pending Concerns</h2>

            <form method="post" autocomplete="off">
                <div class="form-row">
                    <label for="resolve_concern_id">Concern ID</label>
                    <select id="resolve_concern_id" name="resolve_concern_id" required>
                        <option value="">Select Pending Concern</option>
                        <?php foreach ($pendingConcerns as $concern): ?>
                            <option value="<?php echo htmlspecialchars($concern['ConcernId']); ?>" <?php echo ($resolveConcernId !== '' && (string)$concern['ConcernId'] === (string)$resolveConcernId) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($concern['ConcernId']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <label for="resolve_student_id">Student ID</label>
                    <input type="text" id="resolve_student_id" name="resolve_student_id" readonly>
                </div>

                <div class="form-row">
                    <label for="resolve_department_id">Department ID</label>
                    <input type="text" id="resolve_department_id" name="resolve_department_id" readonly>
                </div>

                <div class="form-row">
                    <label for="resolve_concern">Concern</label>
                    <textarea id="resolve_concern" name="resolve_concern" readonly></textarea>
                </div>

                <div class="form-row">
                    <label for="resolve_status">Status</label>
                    <select id="resolve_status" name="resolve_status">
                        <option value="">Select Status</option>
                        <option value="Resolved" <?php echo $resolveStatus === 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                        <option value="Invalid" <?php echo $resolveStatus === 'Invalid' ? 'selected' : ''; ?>>Invalid</option>
                    </select>
                </div>

                <div class="form-row">
                    <label for="resolve_remarks">Remarks</label>
                    <textarea id="resolve_remarks" name="resolve_remarks"><?php echo htmlspecialchars($resolveRemarks); ?></textarea>
                </div>

                <button type="submit" class="action-btn" name="action" value="resolve">Resolve</button>
            </form>
        </div>

        <div class="panel">
            <h2>Delete Older Concerns</h2>

            <form method="post" autocomplete="off" onsubmit="return confirmDelete(event);">
                <div class="form-row">
                    <label for="delete_concern_id">Concern ID</label>
                    <select id="delete_concern_id" name="delete_concern_id">
                        <option value="">Select Concern</option>
                        <?php foreach ($allConcerns as $concern): ?>
                            <option value="<?php echo htmlspecialchars($concern['ConcernId']); ?>" <?php echo ($deleteConcernId !== '' && (string)$concern['ConcernId'] === (string)$deleteConcernId) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($concern['ConcernId']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <label for="delete_student_id">Student ID</label>
                    <input type="text" id="delete_student_id" readonly>
                </div>

                <div class="form-row">
                    <label for="delete_department_id">Department ID</label>
                    <input type="text" id="delete_department_id" readonly>
                </div>

                <div class="form-row">
                    <label for="delete_concern">Concern</label>
                    <textarea id="delete_concern" readonly></textarea>
                </div>

                <div class="form-row">
                    <label for="delete_status">Status</label>
                    <input type="text" id="delete_status" readonly>
                </div>

                <div class="form-row">
                    <label for="delete_remarks">Remarks</label>
                    <textarea id="delete_remarks" readonly></textarea>
                </div>

                <button type="submit" class="action-btn danger" name="action" value="delete_old">Delete</button>
            </form>
        </div>
    </div>

    <script>
        const pendingConcerns = <?php echo json_encode($pendingConcerns); ?>;
        const allConcerns = <?php echo json_encode($allConcerns); ?>;

        const resolveConcernIdInput = document.getElementById('resolve_concern_id');
        const resolveStudentIdInput = document.getElementById('resolve_student_id');
        const resolveDepartmentIdInput = document.getElementById('resolve_department_id');
        const resolveConcernTextarea = document.getElementById('resolve_concern');
        const resolveStatusInput = document.getElementById('resolve_status');
        const resolveRemarksTextarea = document.getElementById('resolve_remarks');

        const deleteConcernIdInput = document.getElementById('delete_concern_id');
        const deleteStudentIdInput = document.getElementById('delete_student_id');
        const deleteDepartmentIdInput = document.getElementById('delete_department_id');
        const deleteConcernTextarea = document.getElementById('delete_concern');
        const deleteStatusInput = document.getElementById('delete_status');
        const deleteRemarksTextarea = document.getElementById('delete_remarks');

        function clearResolveFields() {
            resolveStudentIdInput.value = '';
            resolveDepartmentIdInput.value = '';
            resolveConcernTextarea.value = '';
            resolveStatusInput.value = '';
            resolveRemarksTextarea.value = '';
        }

        function clearDeleteFields() {
            deleteStudentIdInput.value = '';
            deleteDepartmentIdInput.value = '';
            deleteConcernTextarea.value = '';
            deleteStatusInput.value = '';
            deleteRemarksTextarea.value = '';
        }

        function populateResolveFields(selectedId) {
            const concern = pendingConcerns.find(item => String(item.ConcernId) === String(selectedId));
            if (!concern) {
                clearResolveFields();
                return;
            }
            resolveStudentIdInput.value = concern.StudentId;
            resolveDepartmentIdInput.value = concern.DepartmentId;
            resolveConcernTextarea.value = concern.Concern;
            resolveStatusInput.value = '';
            resolveRemarksTextarea.value = concern.Remarks || '';
        }

        function populateDeleteFields(selectedId) {
            const concern = allConcerns.find(item => String(item.ConcernId) === String(selectedId));
            if (!concern) {
                clearDeleteFields();
                return;
            }
            deleteStudentIdInput.value = concern.StudentId;
            deleteDepartmentIdInput.value = concern.DepartmentId;
            deleteConcernTextarea.value = concern.Concern;
            deleteStatusInput.value = concern.Status;
            deleteRemarksTextarea.value = concern.Remarks || '';
        }

        if (resolveConcernIdInput) {
            resolveConcernIdInput.addEventListener('change', function () {
                populateResolveFields(this.value);
            });

            if (resolveConcernIdInput.value) {
                populateResolveFields(resolveConcernIdInput.value);
            } else {
                clearResolveFields();
            }
        }

        if (deleteConcernIdInput) {
            deleteConcernIdInput.addEventListener('change', function () {
                populateDeleteFields(this.value);
            });

            if (deleteConcernIdInput.value) {
                populateDeleteFields(deleteConcernIdInput.value);
            } else {
                clearDeleteFields();
            }
        }

        function confirmDelete(event) {
            if (event.submitter && event.submitter.value === 'delete_old') {
                return window.confirm('Are you sure you want to delete this student concern?');
            }
            return true;
        }
    </script>

</body>
</html>
