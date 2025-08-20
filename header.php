 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Freehand&family=Siemreap&display=swap" rel="stylesheet">
    <style>
        body, h1, h2, h3, h4, h5, h6, .khmer-font {
             font-family: "Siemreap", sans-serif;
        }
        .siemreap-regular {
        font-family: "Siemreap", sans-serif;
        font-weight: 400;
        font-style: normal;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
        <a class="navbar-brand khmer-font" href="index.php">Management App</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item"><a class="nav-link khmer-font" href="/Books/index.php">Books</a></li>
                <li class="nav-item"><a class="nav-link khmer-font" href="/Author/index.php">Author</a></li>
                <li class="nav-item"><a class="nav-link khmer-font" href="/Customer/index.php">Customer</a></li>
                <li class="nav-item"><a class="nav-link khmer-font" href="/Order/index.php">Order</a></li>
                <li class="nav-item"><a class="nav-link khmer-font" href="/OrderDE/index.php">Sale Reports</a></li>
            </ul>
            <form class="form-inline my-2 my-lg-0">
                <button class="btn btn-outline-success my-2 my-sm-0" type="submit">DASHBOARD</button>
            </form>
        </div>
    </nav>
     <div class="container mt-4">
    </div>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html>