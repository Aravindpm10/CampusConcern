<?php
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Campus Concern Management System</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #eef6ff 0%, #e7f5f1 100%);
            color: #1f2937;
        }
        .container {
            width: min(100%, 480px);
            padding: 24px;
        }
        .card {
            background: rgba(255,255,255,0.96);
            border: 1px solid #dfeaf6;
            border-radius: 22px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.10);
            padding: 32px 28px;
        }
        h1 {
            margin: 0 0 6px;
            font-size: 2rem;
            color: #0f172a;
            text-align: center;
        }
        h2 {
            margin: 0 0 20px;
            color: #475569;
            text-align: center;
            font-weight: 600;
        }
        .alert {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 12px;
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
            font-size: 0.95rem;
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
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            font-size: 1rem;
            background: #fff;
        }
        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        button {
            margin-top: 8px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            font-size: 1rem;
            font-weight: 600;
            padding: 12px 16px;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.25);
        }
        button:hover {
            transform: translateY(-1px);
        }
    </style>
    <link rel="stylesheet" href="assets/campus-theme.css">
</head>

<body>
    <div class="container">
        <div class="card">
            <h1>Campus Concern</h1>
            <h2>Management System</h2>

            <?php
            if ($error == "invalid") {
                echo "<div class='alert'>Invalid User ID or Password.</div>";
            }
            ?>

            <form action="login.php" method="POST">
                <div class="field">
                    <label>User ID:</label>
                    <input type="text" name="user_id" required>
                </div>

                <div class="field">
                    <label>Password:</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</body>
</html>