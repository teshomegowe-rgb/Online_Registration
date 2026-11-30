<?php
require_once "database.php";

try {
    $stmt = $pdo->query("SELECT 1");
    $result = $stmt->fetch();

    if ($result) {
        $message = "Database connection is working successfully!";
        $status = "success";
    } else {
        $message = "Database connection test failed.";
        $status = "danger";
    }
} catch (PDOException $e) {
    error_log("Database test error: " . $e->getMessage());
    $message = "Database connection failed. Check your database settings.";
    $status = "danger";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Database Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 600px;">
        <div class="card-body p-4 text-center">
            <h2 class="fw-bold mb-3">Database Connection Test</h2>

            <div class="alert alert-<?= $status ?>">
                <?= htmlspecialchars($message) ?>
            </div>

            <a href="index.html" class="btn btn-primary">
                Back to Home
            </a>
        </div>
    </div>
</div>

</body>
</html>
