<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
    <link href="../img/icon.png" type="image/png" rel="icon">
</head>
<body>
    <div class="d-flex min-vh-100">
            <?php include('admin_nav.php'); ?>
        <div class="admin-content flex-grow-1">
                <?php include('moblie_nav.php'); ?>
            <main class="container-fluid p-4">
                <h1 class="fw-bolder">CATEGORIES</h1>
                <hr>
                <?php 
                    include ('../function/database.php');

                    $sql = "SELECT * FROM cate_tb";
                    $query = mysqli_query($conn, $sql);
                ?>
                <div class="container-fluid cate-container bg-white p-3 rounded">
                    <div class="row">
                            <?php while($row = mysqli_fetch_assoc($query)){?>
                                <div class="col-md-3">
                                    <div class="card cate-card bg-gradient border-0">
                                        <div class="d-flex justify-content-center mt-3 p-5">
                                            <h1 class="fw-bolder text-uppercase text-info"><?= $row['cate'] ?></h1>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>