
<?php
session_start();
require_once "../database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$course_id = (int)($_GET["id"] ?? 0);

if ($course_id <= 0) {
    header("Location: manage_courses.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if (!$course) {
    header("Location: manage_courses.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $course_name = trim($_POST["course_name"] ?? "");
    $course_code = trim($_POST["course_code"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($course_name === "" || $course_code === "") {
        $error = "Course name and course code are required.";
    } else {
        try {
            $update = $pdo->prepare(
                "UPDATE courses
                 SET course_name = ?, course_code = ?, description = ?
                 WHERE id = ?"
            );

            $update->execute([
                $course_name,
                $course_code,
                $description,
                $course_id
            ]);

            $_SESSION["course_message"] = "Course updated successfully.";
            $_SESSION["course_message_type"] = "success";

            header("Location: manage_courses.php");
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "Unable to update course. The course code may already exist.";
        }
    }

    $course["course_name"] = $course_name;
    $course["course_code"] = $course_code;
    $course["description"] = $description;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Course</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .main-container {
            margin-top: 50px;
            max-width: 800px;
        }

        .card {
            border: none;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            Course Registration Admin
        </a>
        <a href="manage_courses.php" class="btn btn-outline-light btn-sm">
            Back to Courses
        </a>
    </div>
</nav>

<div class="container main-container">

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h2 class="mb-4">Edit Course</h2>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label for="course_name" class="form-label">
                        Course Name
                    </label>
                    <input type="text" name="course_name" id="course_name"
                           class="form-control"
                           value="<?= htmlspecialchars($course["course_name"]) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label for="course_code" class="form-label">
                        Course Code
                    </label>
                    <input type="text" name="course_code" id="course_code"
                           class="form-control"
                           value="<?= htmlspecialchars($course["course_code"]) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">
                        Description
                    </label>
                    <textarea name="description" id="description"
                              class="form-control" rows="4"><?= htmlspecialchars($course["description"] ?? "") ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Save Changes
                    </button>

                    <a href="manage_courses.php" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
