<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Insert Product - Admin Panel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }
        .sidebar {
            width: 260px;
            height: 100vh;
            background: #1f2937;
            color: white;
            padding: 20px;
            position: fixed;
        }
        .sidebar h2 {
            font-size: 26px;
            margin-bottom: 30px;
            text-align: center;
            font-weight: bold;
        }
        .sidebar .btn {
            width: 100%;
            margin-bottom: 15px;
            padding: 12px;
            font-size: 17px;
            border-radius: 10px;
        }
        .content-area {
            margin-left: 280px;
            padding: 30px;
        }
        .form-container{
            max-width:600px;
            margin:0 auto;
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }
                a{
            text-decoration: none;
            color: black;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Furniture Admin</h2>

        <button class="btn btn-success fw-bold"><a href="admin.php">Home</a></button>
        <button class="btn btn-light fw-bold">Insert Data</button>
        <button class="btn btn-warning fw-bold"><a href="show.php">Show Data</a></button>
        <button class="btn btn-info fw-bold"><a href="search.php">Search Data</a></button>
    </div>

    <!-- CONTENT AREA -->
    <div class="content-area">

        <?php
        include("conn.php");
        if(isset($_POST['btn'])){

            $name = $_POST['name'];
            $price = $_POST['price'];
            
            $img_name = $_FILES['image']['name'];
            $tmp = $_FILES['image']['tmp_name'];
            $upload = 'image/' . $img_name;
            move_uploaded_file($tmp, $upload);

            $insert = "INSERT INTO info (name, price, image) VALUES ('$name','$price','$img_name')";
            $final = mysqli_query($conn, $insert);

            if($final){
                echo "<div class='alert alert-success'>DATA INSERTED</div>";
            }else{
                echo "<div class='alert alert-danger'>DATA INSERTION FAILED</div>";
            }
        }
        ?>

        <div class="form-container mt-4">
            <h2 class="text-center mb-4">Insert Product</h2>

            <form action="" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter product name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Price</label>
                    <input type="text" name="price" class="form-control" placeholder="Enter price" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Image</label>
                    <input type="file" name="image" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100" name="btn">Insert Product</button>
            </form>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>