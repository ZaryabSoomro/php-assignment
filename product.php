<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
        integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="imgs/favicon.png" type="image/x-icon">
    <title>Product</title>
</head>
<body">

    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid mt-2 mb-2">
            <a class="navbar-brand ms-lg-5 text-center" id="logo" href="index.html">Fine Oak</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars" style="color: #b88e58;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto  me-5">
                    <li class="nav-item me-3">
                        <a class="nav-link" href="index.html">Home</a>
                    </li>
                    <li class="nav-item me-3">
                        <a class="nav-link" href="index.html">About</a>
                    </li>
                    <li class="nav-item me-3">
                        <a class="nav-link" href="index.html">Services</a>
                    </li>
                    <li class="nav-item me-3">
                        <a class="nav-link" href="gallery.html">Gallery</a>
                    </li>
                    <li class="nav-item me-3">
                        <a class="nav-link" href="#" style="color: #b88e58;">Products</a>
                    </li>
                    <li class="nav-item me-3">
                        <a class="btn btn-outline-warning" href="admin.php">Log In</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- BANNER IMAGE -->
    
    <div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="imgs/car1.webp" class="d-block w-100" alt="...">
                <div class="carousel-caption d-none d-md-block">
                    <h1>Our Products</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Product cards -->

        <?php
include("conn.php");

$fetch = "SELECT * FROM info";
$result = mysqli_query($conn, $fetch);

while($row = mysqli_fetch_assoc($result)){
?>

     <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card">
          <img src="image/<?php echo $row['image']; ?>" alt="img">
          <div class="card-body text-center">
            <h5 class="card-title"><?php echo $row['name']; ?></h5>
            <p class="card-text text-success fw-bold"><?php echo $row['price']; ?></p>
            <a href="#" class="btn btn-primary">Buy Now</a>
          </div>
        </div>
      </div>
    </div>
  </div>


<?php } ?>


    <!-- FOOTER -->

     <div class="container-fluid mt-5 py-5" style="background-color: #88C8DC;" id="footer">
        <div class="row mt-3">
            <div class="col text-center">
                <i class="fa-brands fa-twitter" style="font-size: x-large;"></i>
                <i class="fa-brands fa-square-facebook" style="font-size: x-large;"></i>
                <i class="fa-brands fa-github-alt" style="font-size: x-large;"></i>
                <i class="fa-brands fa-linkedin-in" style="font-size: x-large;"></i>
                <i class="fa-brands fa-youtube" style="font-size: x-large;"></i>
            </div>
        </div>
        <p class="text-center mt-3">© 2025 <a href="https://zaryab-soomro.web.app/"
                style="text-decoration: none; color: maroon;">Zaryab</a>. All Rights Reserved. <br> Designed & Developed
            with by Zaryab Soomro</p>
    </div>
</body>
</html>