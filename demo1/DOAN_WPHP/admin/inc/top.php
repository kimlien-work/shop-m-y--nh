<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	
	<link rel="preconnect" href="https://fonts.gstatic.com">

	<title>Trang quản trị - ABC Shop</title>

	<link href="../inc/css/app.css" rel="stylesheet">
	<script src="../inc/js/app.js"></script>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
	<script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
</head>

<body>
	<div class="wrapper">
		<nav id="sidebar" class="sidebar js-sidebar">
			<div class="sidebar-content js-simplebar">
				<a class="sidebar-brand" href="">
          <span class="bi bi-camera-fill"> Camera Shop</span>
        </a>

				<ul class="sidebar-nav">
					<li class="sidebar-header text-info">
						HỆ THỐNG
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="">
						<i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Bảng điều khiển</span>
						</a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="../qlnhanvien/index.php">
						<i class="align-middle" data-feather="user-check"></i> <span class="align-middle">Quản lý nhân viên</span>
						</a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="../qlkhachhang/index.php">
						<i class="align-middle" data-feather="users"></i> <span class="align-middle">Quản lý khách hàng</span>
						</a>
					</li>

					<li class="sidebar-header text-info">
						DANH MỤC
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="../qldanhmuc/index.php">
							<i class="align-middle" data-feather="grid"></i> <span class="align-middle">Quản lý danh mục</span>
						</a>
					</li>
					<li class="sidebar-item">
						<a class="sidebar-link" href="../qlmathang/index.php">
							<i class="align-middle" data-feather="package"></i> <span class="align-middle">Quản lý hàng hóa</span>
						</a>
					</li>
					<li class="sidebar-item">
						<a class="sidebar-link" href="../tintuc/index.php">
							<i class="align-middle" data-feather="book"></i> <span class="align-middle">Quản lý bài viết</span>
						</a>
					</li>

					<li class="sidebar-header text-info">
						KINH DOANH
					</li>
					
					<li class="sidebar-item">
						<a class="sidebar-link" href="">
						<i class="align-middle" data-feather="users"></i> <span class="align-middle">Quản lý khách hàng</span>
						</a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="../qldonhang/index.php">
							<i class="align-middle" data-feather="truck"></i> <span class="align-middle">Quản lý đơn hàng</span>
						</a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="../qldoanhthu/index.php">
							<i class="align-middle" data-feather="bar-chart-2"></i> <span class="align-middle">Quản lý doanh thu</span>
						</a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="">
						<i class="align-middle" data-feather="shopping-bag"></i> <span class="align-middle">Chương trình khuyến mãi</span>
						</a>
					</li>

					
					
					<li class="sidebar-header text-info">
						CẤU HÌNH WEBSITE
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="">
						<i class="align-middle" data-feather="layout"></i> <span class="align-middle">Thông tin</span>
						</a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="">
						<i class="align-middle" data-feather="image"></i> <span class="align-middle">Hình ảnh</span>
						</a>
					</li>
				</ul>
			</div>
		</nav>

		<div class="main">
			<nav class="navbar navbar-expand navbar-light navbar-bg">
				<a class="sidebar-toggle js-sidebar-toggle">
          <i class="hamburger align-self-center"></i>
        </a>

				<div class="navbar-collapse collapse">
					<ul class="navbar-nav navbar-align">
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
								<i class="align-middle" data-feather="settings"></i>
							</a>

							<a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
								<img src="../../images/users/<?php echo $_SESSION['nguoidung']['hinhanh'] ?? 'user.png'; ?>" class="avatar img-fluid rounded me-1" alt="Avatar" /> 
								<span class="text-dark"><?php echo $_SESSION["nguoidung"]["ten"]; ?></span>
							</a>
							<div class="dropdown-menu dropdown-menu-end">
								<a class="dropdown-item" href="../hoso/index.php"><i class="align-middle me-1" data-feather="user"></i> Hồ sơ cá nhân</a>								
								<a class="dropdown-item" href="../hoso/index.php?action=doimatkhau"><i class="align-middle me-1" data-feather="key"></i> Đổi mật khẩu</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="../index.php?action=dangxuat"><i class="align-middle me-1" data-feather="log-out"></i> Đăng xuất</a>
							</div>
						</li>
					</ul>
				</div>
			</nav>

			<main class="content">
				<div class="container-fluid p-0">