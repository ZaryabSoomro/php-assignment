<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Product - Admin Panel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f4f4;
        }
        .search-container{
            max-width:900px;
            margin:50px auto;
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0px 3px 12px rgba(0,0,0,0.1);
        }
        img{
            width:80px;
            height:80px;
            border-radius:8px;
            object-fit:cover;
        }
        table{
            width:100%;
        }
        th{
            background:#0d6efd;
            color:white;
            padding:12px;
        }
        td{
            padding:12px;
            vertical-align:middle;
        }
        .action-btn a{
            margin-right:10px;
            text-decoration:none;
            font-weight:500;
        }
        .btn-search{
            width:100%;
        }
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
        table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        th {
            background: #1f2937;
            color: white;
            padding: 15px;
            font-size: 17px;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            font-size: 15px;
        }
        tr:hover td {
            background: #f1f1f1;
        }
        img{
            width: 60px;
            height: 60px;
            border-radius: 5px;
            object-fit: cover;
        }
        .action-btn a{
            margin-right: 10px;
            text-decoration: none;
            font-weight: bold;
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
        <button class="btn btn-light fw-bold"><a href="insert.php">Insert Data</a></button>
        <button class="btn btn-warning fw-bold"><a href="show.php">Show Data</a></button>
        <button class="btn btn-info fw-bold">Search Data</button>
    </div>


<div class="content-area">
    <h2 class="text-center mb-4">Search Product</h2>

    <form action="" method="post" class="mb-4">
        <div class="input-group">
            <input type="search" name="search" placeholder="Search product by name" class="form-control" required>
            <button class="btn btn-primary" name="btn">Search</button>
        </div>
    </form>

    <?php
        include("conn.php");
        if(isset($_POST['btn'])){
            $search = $_POST['search'];
            $select = "SELECT * FROM info WHERE name LIKE '%$search%'";
            $final = mysqli_query($conn,$select);

            if(mysqli_num_rows($final) > 0){
    ?>

    <table class="table table-bordered table-striped">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($final)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td>Rs <?php echo $row['price']; ?></td>
            <td><img src="image/<?php echo $row['image']; ?>" alt="img"></td>
            <td class="action-btn">
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="text-primary">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>" class="text-danger">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <?php
            } else {
                echo "<div class='alert alert-danger text-center'>No Product Found!</div>";
            }
        }
    ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
