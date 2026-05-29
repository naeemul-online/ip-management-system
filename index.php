<?php
require_once "auth.php";
require_auth();
require_once "db.php";
require_once "includes/header.php";

$limit = 5;

$page = isset($_GET["page"]) ? (int) $_GET["page"] : 1;

if ($page < 1) {
    $page = 1;
}

$search = trim($_GET["search"] ?? "");
$status = trim($_GET["status"] ?? "");

$whereConditions = [];
$whereParams = [];

if ($search !== "") {
    $whereConditions[] = "(ip_address LIKE ? OR department LIKE ?)";
    $whereParams[] = "%{$search}%";
    $whereParams[] = "%{$search}%";
}

if ($status !== "") {
    $whereConditions[] = "status = ?";
    $whereParams[] = $status;
}

$whereSql = "";

if (!empty($whereConditions)) {
    $whereSql = "WHERE " . implode(" AND ", $whereConditions);
}

$countSql = "
    SELECT COUNT(*) AS total
    FROM ip_addresses
    $whereSql
";

$countStmt = sqlsrv_query($conn, $countSql, $whereParams);

if (!$countStmt) {
    die(print_r(sqlsrv_errors(), true));
}

$countRow = sqlsrv_fetch_array($countStmt, SQLSRV_FETCH_ASSOC);

$totalRecords = (int) $countRow["total"];
$totalPages = (int) ceil($totalRecords / $limit);

if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $limit;

$sql = "
    SELECT *
    FROM ip_addresses
    $whereSql
    ORDER BY id DESC
    OFFSET ? ROWS
    FETCH NEXT ? ROWS ONLY
";

$params = array_merge($whereParams, [$offset, $limit]);

$stmt = sqlsrv_query($conn, $sql, $params);

if (!$stmt) {
    die(print_r(sqlsrv_errors(), true));
}

$queryString = http_build_query([
    "search" => $search,
    "status" => $status
]);
?>

<div class="page-card">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="page-title mb-1">IP Address List</h2>
            <p class="text-muted mb-0">
                Manage office IP records and department assignments.
            </p>
        </div>

        <a href="create.php" class="btn btn-primary">
            + Add New IP
        </a>
    </div>

    <form method="GET" class="row g-3 mb-4">
        <div class="col-12 col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Search IP or Department..."
                value="<?= htmlspecialchars($search) ?>">
        </div>

        <div class="col-12 col-md-3">
            <select name="status" class="form-select">
                <option value="">All Status</option>

                <option value="ACTIVE" <?= $status === "ACTIVE" ? "selected" : "" ?>>
                    ACTIVE
                </option>

                <option value="INACTIVE" <?= $status === "INACTIVE" ? "selected" : "" ?>>
                    INACTIVE
                </option>
            </select>
        </div>

        <div class="col-6 col-md-2">
            <button type="submit" class="btn btn-primary w-100">
                Search
            </button>
        </div>

        <div class="col-6 col-md-2">
            <a href="index.php" class="btn btn-outline-secondary w-100">
                Reset
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>IP Address</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($totalRecords === 0): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        No IP records found.
                    </td>
                </tr>
                <?php endif; ?>

                <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) : ?>
                <tr>
                    <td><?= $row["id"] ?></td>

                    <td class="fw-semibold">
                        <?= htmlspecialchars($row["ip_address"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row["department"]) ?>
                    </td>

                    <td>
                        <?php if ($row["status"] === "ACTIVE") : ?>
                        <span class="badge badge-active">ACTIVE</span>
                        <?php else : ?>
                        <span class="badge badge-inactive">INACTIVE</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?= $row["created_at"]->format("Y-m-d H:i") ?>
                    </td>

                    <td class="text-end">
                        <a href="edit.php?id=<?= $row["id"] ?>" class="btn btn-sm btn-outline-primary">
                            Edit
                        </a>

                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                            data-bs-target="#deleteModal" data-id="<?= $row["id"] ?>"
                            data-ip="<?= htmlspecialchars($row["ip_address"]) ?>">
                            Delete
                        </button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-3">
        <small class="text-muted">
            Showing
            <?= $totalRecords > 0 ? $offset + 1 : 0 ?>
            -
            <?= min($offset + $limit, $totalRecords) ?>
            of
            <?= $totalRecords ?>
            records
        </small>

        <?php if ($totalPages > 1): ?>
        <nav>
            <ul class="pagination mb-0 flex-wrap justify-content-center">
                <li class="page-item <?= $page <= 1 ? "disabled" : "" ?>">
                    <a class="page-link" href="?<?= $queryString ?>&page=<?= $page - 1 ?>">
                        Previous
                    </a>
                </li>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $page === $i ? "active" : "" ?>">
                    <a class="page-link" href="?<?= $queryString ?>&page=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>

                <li class="page-item <?= $page >= $totalPages ? "disabled" : "" ?>">
                    <a class="page-link" href="?<?= $queryString ?>&page=<?= $page + 1 ?>">
                        Next
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Confirm Delete
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <p class="mb-1">
                    Are you sure you want to delete this IP record?
                </p>

                <strong id="deleteIp"></strong>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>

                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">
                    Delete
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const deleteModal = document.getElementById("deleteModal");

    if (!deleteModal) {
        return;
    }

    deleteModal.addEventListener("show.bs.modal", function(event) {
        const button = event.relatedTarget;

        const id = button.getAttribute("data-id");
        const ip = button.getAttribute("data-ip");

        document.getElementById("deleteIp").textContent = ip;
        document.getElementById("confirmDeleteBtn").href = "delete.php?id=" + id;
    });
});
</script>

<?php require_once "includes/footer.php"; ?>