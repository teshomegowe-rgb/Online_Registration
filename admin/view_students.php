
<?php
session_start();
require_once "../database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$search = trim($_GET["search"] ?? "");

if ($search !== "") {
    $stmt = $pdo->prepare(
        "SELECT id, student_id, full_name, email, department, created_at
         FROM students
         WHERE student_id LIKE ?
            OR full_name LIKE ?
            OR email LIKE ?
            OR department LIKE ?
         ORDER BY id DESC"
    );

    $term = "%" . $search . "%";
    $stmt->execute([$term, $term, $term, $term]);
} else {
    $stmt = $pdo->query(
        "SELECT id, student_id, full_name, email, department, created_at
         FROM students ORDER BY id DESC"
    );
}

$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Students</title>

    <!-- Bootstrap -->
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

        .table th {
            white-space: nowrap;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            Course Registration Admin
        </a>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">
            Dashboard
        </a>
    </div>
</nav>

<div class="container main-container">

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                <h2 class="mb-2">Manage Students</h2>
                <span class="badge bg-primary fs-6">
                    <?= count($students) ?> Students
                </span>
            </div>

            <?php if (isset($_SESSION["student_message"])): ?>
                <div class="alert alert-info alert-dismissible fade show">
                    <?= htmlspecialchars($_SESSION["student_message"]) ?>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION["student_message"]); ?>
            <?php endif; ?>

            <!-- Search -->
            <form method="GET" action="view_students.php" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-9">
                        <input type="text" name="search"
                               class="form-control"
                               placeholder="Search by name, ID, email or department"
                               value="<?= htmlspecialchars($search) ?>">
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            Search
                        </button>

                        <a href="view_students.php"
                           class="btn btn-secondary w-100">
                            Clear
                        </a>
                    </div>
                </div>
            </form>

            <!-- Students table -->
            <?php if (!empty($students)): ?>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Student ID</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Registered At</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?= htmlspecialchars((string)$student["id"]) ?></td>
                                    <td><?= htmlspecialchars($student["student_id"]) ?></td>
                                    <td><?= htmlspecialchars($student["full_name"]) ?></td>
                                    <td><?= htmlspecialchars($student["email"]) ?></td>
                                    <td><?= htmlspecialchars($student["department"]) ?></td>
                                    <td><?= htmlspecialchars($student["created_at"] ?? "N/A") ?></td>

                                    <td>
                                        <form method="POST"
                                              action="delete_student.php"
                                              onsubmit="return confirm('Are you sure you want to delete this student?');">

                                            <input type="hidden"
                                                   name="student_id"
                                                   value="<?= (int)$student["id"] ?>">

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <div class="alert alert-warning">
                    No students found.
                </div>

            <?php endif; ?>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
