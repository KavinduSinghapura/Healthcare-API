<?PHP
include 'includes/header.php';
if (isset($_SESSION["admin"])) {
    if ($_SESSION["admin"]["admin_role_id"] == 1) {
?>

        <?php include 'includes/sidebar.php'; ?>

        <h3>Admin Role Management</h3>

        <table class="table table-bordered mt-4">
            <thead class="table-danger">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>City</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="d-none">Action</th>
                </tr>
            </thead>
            <tbody id="tableData1">

            </tbody>
        </table>
        <nav>
            <ul class="pagination justify-content-center" id="pagination2">
            </ul>
        </nav>
        <form class="mt-4">

            <div class="mb-3">
                <label>Name</label>
                <input type="text" class="form-control" id="name">
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" id="email">
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" class="form-control" id="password">
            </div>
            <div class="mb-3">
                <label>City</label>
                <select class="form-control" id="citySelector1">

                </select>
            </div>
            <div class="mb-3">
                <label>Role</label>
                <select class="form-control" id="roleSelector1">

                </select>
            </div>

        </form>

        <button class="btn btn-primary" onclick="registerAdmin();">Save Data</button>

        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div id="myToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">

                <div class="toast-header">
                    <strong class="me-auto">Notification</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                </div>

                <div class="toast-body" id="toast-body">

                </div>

            </div>
        </div>

        <?php include 'includes/footer.php'; ?>

        <script>
            loadAdminRoalAndCity();
            loadAdminData(1);
        </script>
    <?PHP
    } else {
    ?>
        <script>
            window.location = "index.php";
        </script>
<?PHP
    }
}

?>