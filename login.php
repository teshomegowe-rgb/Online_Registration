<?php
session_start();
require_once __DIR__ . "/database.php";

// If already logged in, go to dashboard
if (isset($_SESSION["student_id"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_number = trim($_POST["student_id"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($student_number) || empty($password)) {
        $error = "Please enter your Student ID and password.";
    } else {
        try {
            $stmt = $pdo->prepare(
                "SELECT id, student_id, full_name, password
                 FROM students
                 WHERE student_id = ?"
            );

            $stmt->execute([$student_number]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($student && password_verify($password, $student["password"])) {
                // Store student information in session
                $_SESSION["student_id"] = $student["id"];
                $_SESSION["student_number"] = $student["student_id"];
                $_SESSION["student_name"] = $student["full_name"];

                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid Student ID or password.";
            }
        } catch (PDOException $e) {
            $error = "A database error occurred. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="../index.html">
            Online Course Registration
        </a>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h2 class="text-center mb-4">Student Login</h2>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="login.php">

                        <div class="mb-3">
                            <label for="student_id" class="form-label">
                                Student ID
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="student_id"
                                   name="student_id"
                                   required
                                   value="<?= htmlspecialchars($_POST["student_id"] ?? "") ?>">
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Password
                            </label>

                            <input type="password"
                                   class="form-control"
                                   id="password"
                                   name="password"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                    <div class="text-center mt-3">
                        <p>
                            Don't have an account?
                            <a href="../register.php">Register here</a>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>