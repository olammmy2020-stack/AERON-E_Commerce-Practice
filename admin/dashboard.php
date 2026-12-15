
<?php @session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <style>
        .sidebar {
            width: 250px;
            min-height: 100vh;
            height: 100vh;
            position: sticky;
            top: 0;
        }

        .admin-content {
            min-width: 0;
        }
    </style>

</head>
<body>

<?php 
    include('../function/database.php');

    $sql_sale = "SELECT SUM(order_price) as total_price FROM order_tb";
    $query_sale = $conn->query($sql_sale);
    $sale = $query_sale -> fetch_assoc();
    
    $total_price = $sale['total_price'];

    $sql_order = "SELECT COUNT(*) as total_order FROM order_tb";
    $query_order = $conn->query($sql_order);
    $order = $query_order -> fetch_assoc();

    $total_order= $order['total_order'];

    $sql_user = "SELECT COUNT(*) as total_user FROM user_tb";
    $query_user = $conn->query($sql_user);
    $user = $query_user -> fetch_assoc();

    $total_user = $user['total_user'];

    $sql_nofi = "SELECT COUNT(*) as total_nofi FROM nofi_tb";
    $query_nofi = $conn->query($sql_nofi);
    $nofi = $query_nofi -> fetch_assoc();

    $total_nofi= $nofi['total_nofi'];
?>

    <div class="d-flex min-vh-100">

        <?php include('admin_nav.php'); ?>

        <div class="admin-content flex-grow-1">

            <?php include('moblie_nav.php'); ?>

            <main class="container-fluid p-4">

                <div class="container">
                    <div class="row g-2">

                        <div class="col-md-3 col-6">
                            <div class="card border-0 shadow p-2 dashboard">
                                Total Sales
                                <span class="fs-1 text-white"><?= number_format($total_price) ?></span>
                                <span class="text-secondary fs-5 fw-normal"><i class="fa-solid fa-baht-sign"></i></span>
                            </div>
                        </div>

                        <div class="col-md-3 col-6">
                            <div class="card border-0 shadow p-2 dashboard">
                                Total Orders
                                <span class="fs-1 text-white"><?= number_format($total_order) ?></span>
                                <span class="text-secondary fs-5 fw-normal"><i class="fa-brands fa-product-hunt"></i></span>
                            </div>
                        </div>

                        <div class="col-md-3 col-6">
                            <div class="card border-0 shadow p-2 dashboard">
                                Total Users
                                <span class="fs-1 text-white"><?= number_format($total_user) ?></span>
                                <span class="text-secondary fs-5 fw-normal"><i class="fa-solid fa-circle-user"></i></span>
                            </div>
                        </div>

                        <div class="col-md-3 col-6">
                            <div class="card border-0 shadow p-2 dashboard">
                                New Nofications
                                <span class="fs-1 text-white"><?= number_format($total_nofi) ?></span>
                                <span class="text-secondary fs-5 fw-normal text-danger"><i class="fa-solid fa-bell"></i></span>
                            </div>
                        </div>

                    </div>
                </div>

            </main>

        </div>

    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>

</body>
</html>
