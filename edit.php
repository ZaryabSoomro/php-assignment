<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    <?php
        include("conn.php");
        if(isset($_GET['id'])){
            $id = $_GET['id'];
            $select = "SELECT * from info where id = $id";
            $final = mysqli_query($conn,$select);
            $row = mysqli_fetch_assoc($final);
        }
            if($_SERVER['REQUEST_METHOD']=="POST"){
                $name = $_POST['name'];
                $price = $_POST['price'];
                    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
                        $img_name = $_FILES['image']['name'];
                        $tmp = $_FILES['image']['tmp_name'];
                        $upload = 'image/' . $img_name;
                        move_uploaded_file($tmp, $upload);
                    } else {
                        $img_name = $row['image']; // keep old image
                    }

                $update = "UPDATE info set name='$name',price='$price',image='$img_name' where id = $id";
                $data = mysqli_query($conn,$update);
                header("Location:show.php");
                exit();
            }
    ?>
    <div class="container">
<div class="form-container mt-4">
            <h2 class="text-center mb-4">Insert Product</h2>

            <form action="" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $row['name'] ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Price</label>
                    <input type="text" name="price" class="form-control" value="<?php echo $row['price'] ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Image</label>
                    <img src="image/<?php echo $row['image']; ?>" width="100" alt="Current Product Image" class="mb-2"><br>
                    <input type="file" name="image" class="form-control" ?>
                </div>

                <button class="btn btn-primary w-100" name="btn">Insert Product</button>
            </form>
        </div>
        </div>
</body>
</html>