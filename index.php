<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Healthcare Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
    <style>
        body {
            height: 100vh;
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        .login-container {
            height: 100vh;
        }

        .left-panel {
            background: linear-gradient(135deg, #0d6efd, #00c6ff);
        }

        .login-card {
            width: 380px;
            padding: 40px;
            background: white;
            border-radius: 10px;
        }

        .login-card h3 {
            font-weight: bold;
        }

        .form-control {
            height: 45px;
        }

        .btn {
            height: 45px;
            font-size: 16px;
        }

        @media(max-width:768px) {

            .login-card {
                width: 90%;
            }

        }
    </style>

</head>

<body>

    <div class="container-fluid login-container">

        <div class="row h-100">

            <!-- Left Side -->

            <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center left-panel">

                <div class="text-center text-white">

                    <h1 class="display-4 fw-bold">Healthcare Admin</h1>

                    <p class="lead">Emergency Healthcare Management System</p>

                </div>

            </div>

            <!-- Right Side -->

            <div class="col-lg-6 d-flex align-items-center justify-content-center" style="font-family: Quicksand;">

                <div class="login-card shadow">

                    <h3 class="text-center mb-4">Admin Login</h3>

                    <form>

                        <div class="mb-3">

                            <label class="form-label">Admin Email</label>

                            <input type="email" class="form-control" placeholder="Enter admin email" id="email">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Password</label>

                            <input type="password" class="form-control" placeholder="Enter password" id="password">

                        </div>

                    </form>

                    <div class="d-grid">

                            <button class="btn btn-primary" onclick="adminLogin();">Login</button>

                        </div>

                </div>

            </div>

        </div>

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
<script src="assets/js/script.js"></script>
</body>

</html>