<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập - Quản trị hệ thống</title>
    <link href="inc/css/app.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
    <main class="d-flex w-100 h-100" style="min-height: 100vh; align-items: center; background-color: #f8f9fa;">
        <div class="container d-flex flex-column">
            <div class="row vh-100">
                <div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
                    <div class="d-table-cell align-middle">
                        <div class="text-center mt-4">
                            <h1 class="h2">ABC Shop</h1>
                            <p class="lead">Đăng nhập vào trang quản trị hệ thống</p>
                        </div>

                        <div class="card shadow-sm mt-3">
                            <div class="card-body p-4">
                                <?php if(isset($thongbao)): ?>
                                    <div class="alert alert-danger p-2 text-center"><?php echo $thongbao; ?></div>
                                <?php endif; ?>

                                <form method="post" action="index.php">
                                    <input type="hidden" name="action" value="xulydangnhap">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Tên đăng nhập (Email)</label>
                                        <input class="form-control form-control-lg" type="text" name="txttendangnhap" placeholder="Nhập tên đăng nhập" required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Mật khẩu</label>
                                        <input class="form-control form-control-lg" type="password" name="txtmatkhau" placeholder="Nhập mật khẩu" required />
                                    </div>
                                    <div class="d-grid gap-2 mt-4">
                                        <button type="submit" class="btn btn-lg btn-primary">Đăng nhập</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>