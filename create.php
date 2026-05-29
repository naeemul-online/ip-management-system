<?php
require_once "auth.php";
require_auth();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ipAddress = $_POST["ip_address"];
    $department = $_POST["department"];
    $status = $_POST["status"];

    $sql = "INSERT INTO ip_addresses (ip_address, department, status) VALUES (?, ?, ?)";
    $stmt = sqlsrv_query($conn, $sql, [$ipAddress, $department, $status]);

    if (!$stmt) {
        die(print_r(sqlsrv_errors(), true));
    }
    flash("success", "IP record created successfully.");
header("Location: index.php");
exit;

flash("danger", "Failed to create IP record.");
header("Location: create.php");
exit;

    header("Location: index.php");
    exit;
}




require_once "includes/header.php";
?>





<div class="page-card">
    <h2 class="page-title mb-4">Add New IP</h2>



    <form method="POST" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">IP Address</label>
            <input name="ip_address" class="form-control" placeholder="192.168.1.10" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Department</label>
            <input name="department" class="form-control" placeholder="IT Department" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="ACTIVE">ACTIVE</option>
                <option value="INACTIVE">INACTIVE</option>
            </select>
        </div>

        <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once "includes/footer.php"; ?>