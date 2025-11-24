<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Furniture Store Admin Panel</title>

    <!-- Bootstrap CDN -->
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
        .sidebar .btn:hover {
            opacity: 0.9;
        }
        .content-area {
            margin-left: 280px;
            padding: 30px;
        }
        .topbar {
            background: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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

        <button class="btn btn-light fw-bold"><a href="insert.php">Insert Data</a></button>
        <button class="btn btn-warning fw-bold"><a href="show.php">Show Data</a></button>
        <button class="btn btn-info fw-bold">Search Data</button>
    </div>

    <!-- Content Area -->
    <div class="content-area">

        <div class="topbar d-flex justify-content-between align-items-center">
            <h3 class="m-0">Dashboard Overview</h3>
            <a href="product.php"><button class="btn btn-dark">Logout</button></a>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card p-4 card-custom">
                    <h4>Total Products</h4>
                    <p class="text-secondary">120 Items</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 card-custom">
                    <h4>Low Stock Items</h4>
                    <p class="text-secondary">14 Items</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 card-custom">
                    <h4>Pending Orders</h4>
                    <p class="text-secondary">7 Orders</p>
                </div>
            </div>

        </div>

        <div class="mt-5">
            <div class="card card-custom p-4">
                <h4 class="mb-3">Recent Activity</h4>
                <ul>
                    <li>New sofa set added</li>
                    <li>Dining table inventory updated</li>
                    <li>Customer placed an order</li>
                </ul>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
