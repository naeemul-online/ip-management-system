<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    Confirm Delete
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <p>
                    Are you sure you want to delete:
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

</main>

<script>
document.addEventListener("DOMContentLoaded", () => {

    const deleteModal =
        document.getElementById("deleteModal");

    if (!deleteModal) return;

    deleteModal.addEventListener(
        "show.bs.modal",
        function(event) {

            const button =
                event.relatedTarget;

            const id =
                button.getAttribute("data-id");

            const ip =
                button.getAttribute("data-ip");

            document.getElementById(
                "deleteIp"
            ).textContent = ip;

            document.getElementById(
                "confirmDeleteBtn"
            ).href = `delete.php?id=${id}`;
        }
    );
});
</script>

<script src="assets/js/bootstrap.bundle.min.js"></script>

<script>
const toastEl = document.getElementById("appToast");

if (toastEl) {
    const toast = new bootstrap.Toast(toastEl, {
        delay: 3000
    });

    toast.show();
}
</script>

</body>

</html>