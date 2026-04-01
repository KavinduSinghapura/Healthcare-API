<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="container-fluid p-sm-2 p-md-3 p-lg-5" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px; border-radius: 20px;">
    <h3>Ambulance Management</h3>

    <table class="table table-bordered mt-4">
        <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Vehicle No</th>
                <th class="d-none">Action</th>
            </tr>
        </thead>
        <tbody id="tableData">

        </tbody>
    </table>
    <nav>
        <ul class="pagination justify-content-center" id="pagination1">
        </ul>
    </nav>

    <h3 class="mt-5">Ambulance Registration</h3>

    <form class="mt-4 mb-5">

        <div class="mb-3">
            <label>Vehicle No</label>
            <input type="text" class="form-control" id="v-no">
        </div>
        <div class="mb-3">
            <label>Choose Location</label>
            <select class="form-control" id="districtSelector1">
            </select>
        </div>

    </form>
    <button class="btn btn-primary" onclick="SaveAmbulance();">Save Data</button>
</div>

<div class="container-fluid p-sm-2 p-md-3 p-lg-5 mt-5" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px; border-radius: 20px;">
    <h3 class="mt-5">Driver Management</h3>

    <table class="table table-bordered mt-4">
        <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Mobile</th>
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
    <h3 class="mt-5">Driver Registration</h3>

    <form class="mt-4">

        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" class="form-control" id="name">
        </div>

        <div class="mb-3">
            <label>Mobile Number</label>
            <input type="text" class="form-control" id="phone">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" class="form-control" id="password">
        </div>
        <div class="mb-3">
            <label>Choose Location</label>
            <select class="form-control" id="districtSelector2">
            </select>
        </div>
    </form>
    <button class="btn btn-primary" onclick="SaveDriver();">Save Data</button>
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
    loadAmbulanceData(1);
    loadDriverData(1);
    loadCities();
</script>