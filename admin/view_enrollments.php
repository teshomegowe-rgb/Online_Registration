
<?php
session_start();
require_once "../database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("
    SELECT 
        enrollments.id,
        students.student_id,
        students.full_name,
        students.email,
        students.department,
        courses.course_name,
        courses.course_code,
        enrollments.enrollment_date
    FROM enrollments
    JOIN students ON enrollments.student_id = students.id
    JOIN courses ON enrollments.course_id = courses.id
    ORDER BY enrollments.enrollment_date DESC
");

$enrollments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>View Enrollments | Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            Course Registration Admin
        </a>

        <div>
            <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">
                Dashboard
            </a>
            <a href="logout.php" class="btn btn-danger btn-sm">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h2 class="fw-bold">Course Enrollments</h2>
            <p class="text-muted mb-0">View students enrolled in courses.</p>
        </div>

        <a href="dashboard.php" class="btn btn-secondary">
            Back to Dashboard
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-bold">Enrollment Records</h5>
                <span class="badge bg-primary fs-6">
                    Total: <?= count($enrollments) ?>
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Course</th>
                            <th>Course Code</th>
                            <th>Enrollment Date</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (count($enrollments) > 0): ?>
                        <?php foreach ($enrollments as $index => $enrollment): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= htmlspecialchars($enrollment["student_id"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($enrollment["full_name"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($enrollment["email"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($enrollment["department"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($enrollment["course_name"]) ?>
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        <?= htmlspecialchars($enrollment["course_code"]) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($enrollment["enrollment_date"]) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                No enrollments found.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
