<?php
    @session_start();
    unset($_SESSION['payment']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <link href="img/icon.png" type="image/png" rel="icon">
</head>
<body>
    <?php 
        include('nav.php');
        include('function/database.php');

        $sqls = "SELECT * FROM product_tb,cate_tb WHERE product_tb.cate_id = cate_tb.cate_id LIMIT 4";
        $querys = $conn->query($sqls);
    ?>
<!-- BEST SALE -->
<section id="products" class="bg-body-secondary py-5">
    <div class="container">
    <h2 class="section-title text-center text-dark mb-5">
        BEST SELLERS
    </h2>

    <div class="row g-4">
        <?php while($rows = $querys -> fetch_assoc()){?>
        <div class="col-12 col-md-3">
            <div class="card product-card border-0 shadow-sm">
                <img src="function/upload/<?= $rows['product_img'] ?>"
                     class="card-img-top img-fluid"
                     alt="AERON RUN 01">

                <div class="card-body">
                    <h6><?= $rows['product_name'] ?></h6>
                    <p class="text-muted"><?= $rows['cate'] ?></p>
                    <h5>฿<?= number_format($rows['product_price']) ?></h5>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
    </div>
</section>

<!-- Product -->
<section id="product">
 <div class="container mb-5 mt-3">
 <?php 
    date_default_timezone_set("Asia/Bangkok");

    $publish = "UPDATE product_tb SET status_id = 6 WHERE schedule_at <= NOW() AND status_id = 5";
    mysqli_query($conn, $publish);

    if(isset($_REQUEST['cate_id'])){
        $cate_id = $_REQUEST['cate_id'];
        $sql = "SELECT * FROM product_tb,cate_tb WHERE product_tb.cate_id = cate_tb.cate_id AND product_tb.cate_id = '$cate_id' AND product_tb.status_id = 6";
        $query = $conn->query($sql);
    }else{
        $sql = "SELECT * FROM product_tb,cate_tb WHERE product_tb.cate_id = cate_tb.cate_id AND product_tb.status_id = 6";
        $query = $conn->query($sql);
    }
 ?>
 <!-- Categories -->
        <nav class="navbar navbar-expand-lg navbar-dark rounded mb-2">
            <div class="container">
                <button class="navbar-toggler" data-bs-target="#category" data-bs-toggle="collapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="category">
                    <nav class="nav flex-column">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a href="product.php#product" class="nav-link">All</a>
                            </li>
                            <li class="nav-item">
                                <a href="?cate_id=1#product" class="nav-link">Life style</a>
                            </li>
                            <li class="nav-item">
                                <a href="?cate_id=2#product" class="nav-link">Sport</a>
                            </li>
                            <li class="nav-item">
                                <a href="?cate_id=3#product" class="nav-link">Training</a>
                            </li>
                            <li class="nav-item">
                                <a href="?cate_id=4#product" class="nav-link">Running</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </nav>
        <!-- product  -->
         <?php 
         if(isset($_SESSION['delete'])){
            echo'
                <div class="container">
                    <div class="alert alert-danger alert-dismissible fw-semibold" role="alert" id="myAlert">
                        Delete product successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            ';
            unset($_SESSION['delete']);
         }
         ?>
    <div class="row">
        <?php
            if(isset($_SESSION['success'])){
                echo '
                    <div class="container mt-3">
                        <div class="alert alert-success alert-dismissible fade show fw-semibold" role="alert" id="myAlert">
                            <i class="bi bi-check-circle-fill"></i>
                            '.$_SESSION['success'].'
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                    ';
                unset($_SESSION['success']);
                }

                if(isset($_SESSION['error'])){
                    echo '
                        <div class="container mt-3">
                            <div class="alert alert-danger alert-dismissible fade show fw-semibold" role="alert" id="myAlert">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                '.$_SESSION['error'].'
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    ';
                unset($_SESSION['error']);
                }

            if(isset($_SESSION['successed'])){
                echo'
                    <div class="container">
                        <div class="alert alert-success alert-dismissible fw-semibold" role="alert" id="myAlert">
                            Product updated!
                            <button class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                ';
                unset($_SESSION['successed']);
                }

            if(isset($_SESSION['errored'])){
                    echo'
                        <div class="container">
                            <div class="alert alert-danger alert-dismissible fw-semibold" role="alert" id="myAlert">
                                Failed to updated!
                                <button class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    ';
                unset($_SESSION['errored']);
                }

            while($row = $query -> fetch_assoc()){
        ?>
        <div class="col-12 col-md-3 mb-2">
            <div class="card product-card shadow-sm rounded">
                <img src="function/upload/<?= $row['product_img'] ?>" class="card-img-top img-fluid">
                <div class="card-body">
                    <h5 class="fw-bold"><?= $row['product_name'] ?></h5>
                    <p1 class="text-muted"><?= $row['cate'] ?></p1>
                    <h5>฿<?= number_format($row['product_price']) ?></h5>
                    <div class="text-center">
                        <a href="view_product.php?id=<?= $row['product_id'] ?>" class="btn border border-dark text-dark fw-semibold">
                            View Product
                        </a>
                        <a href="function/add_to_cart.php?id=<?= $row['product_id'] ?>" class="btn btn-info fw-semibold text-white">
                            Add to cart <i class="fa-brands fa-opencart"></i>
                        </a>
                    </div>
                    <?php if(isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1){ ?>
                        <div class="text-center">
                            <a href="edit_product.php?id=<?= $row['product_id'] ?>" class="btn btn-primary mt-2"><i class="fa-solid fa-gear"></i></a>
                            <a href="function/delete_product.php?id=<?= $row['product_id'] ?>" class="btn btn-danger mt-2"><i class="fa-regular fa-trash-can"></i></a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
    <?php if(isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1){ ?>
    <div class="text-center">
            <a href="insert_product.php" class="btn btn-success mb-2"><i class="fa-solid fa-plus"></i> Insert</a>
    </div>
    <?php } ?>
</div>
</section>
<?php include('footer.php')?>
<script>
    setTimeout(() => {
        document.getElementById("myAlert").remove();
    }, 3000);
</script>
</body>
</html>