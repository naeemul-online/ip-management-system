<?php
require_once "auth.php";
require_auth();
require_once "db.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    flash("danger", "Invalid IP record.");
    header("Location: index.php");
    exit;
}

$sql = "DELETE FROM ip_addresses WHERE id = ?";
$stmt = sqlsrv_query($conn, $sql, [$id]);

if (!$stmt) {
    flash("danger", "Failed to delete IP record.");
    header("Location: index.php");
    exit;
}

flash("success", "IP record deleted successfully.");

header("Location: index.php");
exit;
