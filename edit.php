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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ipAddress = trim($_POST["ip_address"]);
    $department = trim($_POST["department"]);
    $status = $_POST["status"];

    $sql = "UPDATE ip_addresses
            SET ip_address = ?, department = ?, status = ?
            WHERE id = ?";

    $stmt = sqlsrv_query($conn, $sql, [$ipAddress, $department, $status, $id]);

    if (!$stmt) {
        flash("danger", "Failed to update IP record.");
        header("Location: index.php");
        exit;
    }

    flash("success", "IP record updated successfully.");

    header("Location: index.php");
    exit;
}

$sql = "SELECT * FROM ip_addresses WHERE id = ?";
$stmt = sqlsrv_query($conn, $sql, [$id]);

if (!$stmt) {
    flash("danger", "Failed to load IP record.");
    header("Location: index.php");
    exit;
}

$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if (!$row) {
    flash("warning", "IP record not found.");
    header("Location: index.php");
    exit;
}

require_once "includes/header.php";
?>

<div class="page-card">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h2 class="page-title mb-1">Edit IP Record</h2>
            <p class="text-muted mb-0">Update assigned department and status.</p>
        </div>

        <a href="index.php" class="btn btn-outline-secondary">
            Back
        </a>
    </div>

    <form method="POST" class="row g-3">
        <div class="col-12 col-md-6">
            <label class="form-label">IP Address</label>
            <input name="ip_address" class="form-control" value="<?= htmlspecialchars($row["ip_address"]) ?>" required>
        </div>

        <div class="col-12 col-md-6">
            <label class="form-label">Department</label>
            <input name="department" class="form-control" value="<?= htmlspecialchars($row["department"]) ?>" required>
        </div>

        <div class="col-12 col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="ACTIVE" <?= $row["status"] === "ACTIVE" ? "selected" : "" ?>>
                    ACTIVE
                </option>
                <option value="INACTIVE" <?= $row["status"] === "INACTIVE" ? "selected" : "" ?>>
                    INACTIVE
                </option>
            </select>
        </div>

        <div class="col-12 d-flex flex-column flex-sm-row gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                Update IP
            </button>

            <a href="index.php" class="btn btn-light border">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php require_once "includes/footer.php"; ?>