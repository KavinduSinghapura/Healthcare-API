<?PHP
session_start();
if (isset($_SESSION["admin"])) {
?>

  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healthcare Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
  </head>

  <body style="font-family: Quicksand;">

    <nav class="navbar navbar-dark bg-danger px-3">
      <span class="navbar-brand fw-bold">🚑 Healthcare Admin Panel</span>
      <span class="text-white">Administrator</span>
    </nav>

    <div class="d-flex">
    <?PHP
  } else {
    ?>
      <script>
        window.location = "index.php";
      </script>
    <?PHP
  }

    ?>