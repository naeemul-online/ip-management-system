<?php
require_once __DIR__ . "/../auth.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IP Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid px-3 px-md-4">
        <a class="navbar-brand fw-bold" href="index.php">IP Management</a>

        <?php if (isset($_SESSION["username"])) : ?>
            <div class="d-flex align-items-center gap-2 text-white">
                <span class="d-none d-sm-inline">
                    <?= htmlspecialchars($_SESSION["username"]) ?>
                </span>
                <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
            </div>
        <?php endif; ?>
    </div>
</nav>

<main class="container-fluid container-md py-4">

<?php $flash = get_flash(); ?>

<?php if ($flash): ?>
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div
            id="appToast"
            class="toast align-items-center text-bg-<?= htmlspecialchars($flash["type"]) ?> border-0"
            role="alert"
            aria-live="assertive"
            aria-atomic="true"
        >
            <div class="d-flex">
                <div class="toast-body">
                    <?= htmlspecialchars($flash["message"]) ?>
                </div>
                <button
                    type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"
                    aria-label="Close"
                ></button>
            </div>
        </div>
    </div>
<?php endif; ?>