
<?php
session_start();
require_once "../database.php";

if (isset($_SESSION["student_id"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_number = trim($_POST["student_id"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($student_number === "" || $password === "") {
        $error = "Please enter your student ID and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
        $stmt->execute([$student_number]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($student && password_verify($password, $student["password"])) {
            $_SESSION["student_id"] = $student["id"];
            $_SESSION["student_number"] = $student["student_id"];
            $_SESSION["student_name"] = $student["full_name"];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid student ID or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Login | Course Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            max-width: 450px;
            width: 100%;
            border: none;
            border-radius: 16px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card login-card shadow-lg">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-primary">Student Login</h2>
                        <p class="text-muted">Online Course Registration System</p>
                    </div>

                    <?php if ($error !== ""): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Student ID</label>
                            <input type="text" name="student_id"
                                   class="form-control form-control-lg"
                                   placeholder="Enter your student ID"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password"
                                   class="form-control form-control-lg"
                                   placeholder="Enter your password"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            Login
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <p class="mb-2">
                            Don't have an account?
                            <a href="../register.php" class="text-decoration-none">
                                Register here
                            </a>
                        </p>

                        <a href="../index.html" class="text-decoration-none">
                            Back to Home
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
