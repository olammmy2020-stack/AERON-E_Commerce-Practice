<?php
    @session_start();
    include ('function/config.php');
?>
<link href="<?= base ?>style.css" rel="stylesheet">
<link href="<?= base ?>css/bootstrap.min.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/2cba9e187a.js" crossorigin="anonymous"></script>
<header>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">

        <a class="navbar-brand" href="index.php">
            <img src="<?= base ?>img/Logo.png"  width="200" height="75">
        </a>
        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto gap-lg-3">

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Shop
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= base ?>product.php#products">BEST SELLER</a></li>
                        <li><a class="dropdown-item" href="<?= base ?>product.php#product">All style</a></li>
                        <li><a class="dropdown-item" href="<?= base ?>product.php?cate_id=1#product">Life Style</a></li>
                        <li><a class="dropdown-item" href="<?= base ?>product.php?cate_id=2#product">Sport</a></li>
                        <li><a class="dropdown-item" href="<?= base ?>product.php?cate_id=3#product">Training</a></li>
                        <li><a class="dropdown-item" href="<?= base ?>product.php?cate_id=4#product">Running</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= base ?>index.php#contact">Contact</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= base ?>index.php#about">About us</a>
                </li>

                <?php if(!isset($_SESSION['user_id'])){?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base ?>login.php"><i class="fa-solid fa-right-to-bracket"></i> Sign-in</a>
                    </li>
                <?php }else{ ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= $_SESSION['user_name'] ?>
                            <i class="fa-solid fa-user"></i>
                        </a>
                    <ul class="dropdown-menu text-center">
                        <li><a class="dropdown-item" href="<?= base ?>profile.php">Profile</a></li>
                        <li><a class="dropdown-item" href="<?= base ?>logout.php"><i class="fa-solid fa-right-from-bracket"></i> Log-out</a></li>
                    </ul>
                </li>
                <?php 
                } 
                    if(isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1){    
                ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Admin tools
                            <i class="fa-solid fa-wrench"></i>
                        </a>
                    <ul class="dropdown-menu text-start">
                        <li><a class="dropdown-item" href="<?= base ?>admin/dashboard.php">Dashboard <i class="fa-solid fa-chart-column"></i></a></li>
                        <li><a class="dropdown-item" href="<?= base ?>admin/manage_user.php">Manage Users <i class="fa-solid fa-users"></i></a></li>
                        <li><a class="dropdown-item" href="<?= base ?>admin/manage_order.php">Manage Orders <i class="fa-solid fa-shop"></i></a></li>
                        <li><a class="dropdown-item" href="<?= base ?>admin/manage_product.php">Manage Products <i class="fa-brands fa-product-hunt"></i></a></li>
                    </ul>
                </li>
                <?php } ?>
                <?php 
                    include('function/database.php');

                    if(isset($_SESSION['user_id'])){
                        @$user_id = $_SESSION['user_id'];
                    }

                    @$sql = "SELECT COUNT(*) as total FROM cart_tb WHERE user_id ='$user_id'";
                    $query = $conn->query($sql);
                    $row = $query -> fetch_assoc();
                ?>
                <li class="nav-item">
                    <a href="<?= base ?>cart.php" class="nav-link position-relative">
                        <i class="fa-solid fa-bag-shopping fs-4"></i>
                        <span class="badge text-light bg-danger translate-middle rounded-pill position-absolute"><?= $row['total'] ?></span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
</header>
<script src="<?= base ?>js/bootstrap.bundle.js"></script>