<?php
session_start();
require_once "../database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_course"])) {
    $course_name = trim($_POST["course_name"] ?? "");
    $course_code = trim($_POST["course_code"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($course_name === "" || $course_code === "") {
        $_SESSION["course_message"] = "Course name and code are required.";
        $_SESSION["course_message_type"] = "warning";
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO courses (course_name, course_code, description)
                 VALUES (?, ?, ?)"
            );
            $stmt->execute([$course_name, $course_code, $description]);

            $_SESSION["course_message"] = "Course added successfully.";
            $_SESSION["course_message_type"] = "success";
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION["course_message"] = "Unable to add course. The course code may already exist.";
            $_SESSION["course_message_type"] = "danger";
        }
    }

    header("Location: manage_courses.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM courses ORDER BY id DESC");
$courses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Courses</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .main-container {
            margin-top: 40px;
            margin-bottom: 40px;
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
        <a class="navbar-brand" href="dashboard.php">Course Registration Admin</a>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
    </div>
</nav>

<div class="container main-container">

    <h1 class="mb-4">Manage Courses</h1>

    <?php if (isset($_SESSION["course_message"])): ?>
        <div class="alert alert-<?= htmlspecialchars($_SESSION["course_message_type"] ?? "info") ?> alert-dismissible fade show">
            <?= htmlspecialchars($_SESSION["course_message"]) ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
        <?php
        unset($_SESSION["course_message"]);
        unset($_SESSION["course_message_type"]);
        ?>
    <?php endif; ?>

    <!-- Add Course Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">

            <h4 class="mb-3">Add New Course</h4>

            <form method="POST" action="manage_courses.php">

                <div class="mb-3">
                    <label class="form-label" for="course_name">Course Name</label>
                    <input type="text" name="course_name" id="course_name"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="course_code">Course Code</label>
                    <input type="text" name="course_code" id="course_code"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="description">Description</label>
                    <textarea name="description" id="description"
                              class="form-control" rows="3"></textarea>
                </div>

                <button type="submit" name="add_course"
                        class="btn btn-primary">
                    Add Course
                </button>

            </form>

        </div>
    </div>

    <!-- Course List -->
    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h4 class="mb-3">Available Courses (<?= count($courses) ?>)</h4>

            <?php if (!empty($courses)): ?>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Course Name</th>
                                <th>Course Code</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td><?= htmlspecialchars((string)$course["id"]) ?></td>
                                    <td><?= htmlspecialchars($course["course_name"]) ?></td>
                                    <td><?= htmlspecialchars($course["course_code"]) ?></td>
                                    <td><?= htmlspecialchars($course["description"] ?? "") ?></td>

                                    <td>
                                        <div class="d-flex gap-2 flex-wrap">

                                            <a href="edit_course.php?id=<?= (int)$course["id"] ?>"
                                               class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                  action="delete_course.php"
                                                  onsubmit="return confirm('Are you sure you want to delete this course?');">

                                                <input type="hidden" name="course_id"
                                                       value="<?= (int)$course["id"] ?>">

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

            <?php else: ?>
                <div class="alert alert-info">
                    No courses have been added yet.
                </div>
            <?php endif; ?>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
