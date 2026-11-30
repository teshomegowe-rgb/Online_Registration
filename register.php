<?php
session_start();
require_once "database.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = trim($_POST["student_id"] ?? "");
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (
        $student_id === "" ||
        $full_name === "" ||
        $email === "" ||
        $department === "" ||
        $password === "" ||
        $confirm_password === ""
    ) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } else {
        try {
            // Check for duplicate student ID or email
            $stmt = $pdo->prepare("
                SELECT id FROM students
                WHERE student_id = ? OR email = ?
            ");
            $stmt->execute([$student_id, $email]);

            if ($stmt->fetch()) {
                $error = "Student ID or email already exists.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("
                    INSERT INTO students
                    (student_id, full_name, email, department, password)
                    VALUES (?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $student_id,
                    $full_name,
                    $email,
                    $department,
                    $hashedPassword
                ]);

                $success = "Registration successful! You can now log in.";

                $student_id = "";
                $full_name = "";
                $email = "";
                $department = "";
            }
        } catch (PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            $error = "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Registration | Course Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-card {
            border: none;
            border-radius: 16px;
        }
    </style>
</head>

<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="card register-card shadow-lg">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-primary">Student Registration</h2>
                        <p class="text-muted">
                            Create your account to register for courses
                        </p>
                    </div>

                    <?php if ($error !== ""): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success !== ""): ?>
                        <div class="alert alert-success">
                            <?= htmlspecialchars($success) ?>
                            <div class="mt-2">
                                <a href="student/login.php" class="alert-link">
                                    Login here
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Student ID</label>
                            <input type="text" name="student_id"
                                   class="form-control"
                                   value="<?= htmlspecialchars($student_id ?? "") ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name"
                                   class="form-control"
                                   value="<?= htmlspecialchars($full_name ?? "") ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email"
                                   class="form-control"
                                   value="<?= htmlspecialchars($email ?? "") ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Department</label>
                            <input type="text" name="department"
                                   class="form-control"
                                   value="<?= htmlspecialchars($department ?? "") ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password"
                                   class="form-control"
                                   minlength="8"
                                   required>
                            <div class="form-text">
                                Password must be at least 8 characters.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password"
                                   class="form-control"
                                   minlength="8"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            Register
                        </button>

                    </form>

                    <div class="text-center mt-4">
                        <p class="mb-2">
                            Already have an account?
                            <a href="student/login.php" class="text-decoration-none">
                                Login here
                            </a>
                        </p>

                        <a href="index.html" class="text-decoration-none">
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
