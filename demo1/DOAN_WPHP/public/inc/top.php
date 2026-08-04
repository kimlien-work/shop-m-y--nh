<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Camera Shop - Chuyên Máy Ảnh Chính Hãng</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    </head>
    <body id="top">
        <nav class="navbar navbar-expand-lg navbar-dark bg-info shadow-sm"> 
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand fw-bold" href="index.php">
                    <i class="bi bi-camera-fill"></i> Camera Shop
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"><span class="navbar-toggler-icon"></span></button>
                
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                        <li class="nav-item"><a class="nav-link active" href="index.php">Trang chính</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?action=tintuc">Tin tức</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Danh mục sản phẩm</a>
                            <ul class="dropdown-menu border-0 shadow">                                
                                <?php foreach ($danhmuc as $d): ?>
                                    <li><a class="dropdown-item py-2" href="index.php?action=group&id=<?php echo $d["id"]; ?>"><?php echo $d["tendanhmuc"]; ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    </ul>
                    <div class="d-flex gap-2 align-items-center"> 
                        <?php if(isset($_SESSION["khachhang"])): ?>
                            <div class="dropdown">
                                <a class="btn btn-outline-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle"></i> Xin chào, <?php echo $_SESSION["khachhang"]["ten"]; ?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end shadow">
                                    <li><a class="dropdown-item py-2" href="index.php?action=profile"><i class="bi bi-person"></i> Hồ sơ cá nhân</a></li>
                                    <li><a class="dropdown-item py-2" href="index.php?action=myorders"><i class="bi bi-bag-check"></i> Đơn hàng của tôi</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger py-2" href="index.php?action=dangxuat"><i class="bi bi-box-arrow-right"></i> Đăng xuất</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a href="index.php?action=dangnhap" class="btn btn-outline-light"><i class="bi bi-person"></i> Đăng nhập</a>
                            <a href="index.php?action=dangky" class="btn btn-light text-info fw-bold">Đăng ký</a>
                        <?php endif; ?>

                        <?php 
                            $dem_giohang = 0;
                            if(isset($_SESSION["giohang"])) {
                                foreach($_SESSION["giohang"] as $sl) $dem_giohang += $sl;
                            }
                        ?>
                        <a href="index.php?action=xemgio" class="btn btn-outline-light position-relative ms-2">
                            <i class="bi bi-cart3"></i> Giỏ hàng 
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?php echo $dem_giohang; ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
        <section class="py-5 bg-light"> 
            <div class="container px-4 px-lg-5 mt-1">