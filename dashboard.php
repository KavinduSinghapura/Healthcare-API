<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<h3 class="mb-4">Dashboard Overview</h3>

<div class="row">

    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <h5>Total Users</h5>
                <h3>10</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5>Total Hospitals</h5>
                <h3>25</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5>Ambulances</h5>
                <h3>18</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5>Emergency Requests</h5>
                <h3>03</h3>
            </div>
        </div>
    </div>

</div>
<div class="container-fluid p-sm-2 p-md-3 p-lg-5 mt-4" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px; border-radius: 20px;">
    <h3>Today Drivers</h3>

    <table class="table table-bordered mt-4">
        <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Vehicle No</th>
                <th>Driver Name</th>
                <th>Driver Mobile</th>
                <th>Status</th>
                <th class="d-none">Action</th>
            </tr>
        </thead>
        <tbody id="tableData">

        </tbody>
    </table>
    <nav>
        <ul class="pagination justify-content-center" id="pagination2">
        </ul>
    </nav>

    <h3 class="mt-5">Ambulance Registration</h3>

    <form class="mt-4 mb-5">

        <div class="mb-3">
            <label>Choose Ambulance</label>
            <select class="form-control" id="ambulancesSelector">
            </select>
        </div>

        <div class="mb-3">
            <label>Choose Driver</label>
            <select class="form-control" id="driversSelector">
            </select>
        </div>


    </form>
    <button class="btn btn-primary" onclick="SaveTodayDrivers();">Save Data</button>

</div>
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
    loadChooser();
    loadTodayDriversData(1);
</script>