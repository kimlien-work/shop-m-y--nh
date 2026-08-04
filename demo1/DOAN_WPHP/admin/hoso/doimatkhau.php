<?php include("../inc/top.php"); ?>

<h3 class="text-primary fw-bold mb-4">Đổi Mật Khẩu</h3>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body p-4">
                <?php if(isset($thongbaotot)): ?>
                    <div class="alert alert-success border-0 shadow-sm"><i class="align-middle me-1" data-feather="check-circle"></i> <?= $thongbaotot ?></div>
                <?php endif; ?>
                <?php if(isset($thongbaoloi)): ?>
                    <div class="alert alert-danger border-0 shadow-sm"><i class="align-middle me-1" data-feather="alert-circle"></i> <?= $thongbaoloi ?></div>
                <?php endif; ?>

                <form method="post" action="index.php">
                    <input type="hidden" name="action" value="xulydoimatkhau">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mật khẩu hiện tại</label>
                        <input type="password" class="form-control" name="txtmatkhaucu" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mật khẩu mới</label>
                        <input type="password" class="form-control" name="txtmatkhaumoi" minlength="6" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Xác nhận mật khẩu mới</label>
                        <input type="password" class="form-control" name="txtxacnhanmatkhau" minlength="6" required>
                    </div>
                    
                    <button type="submit" class="btn btn-warning fw-bold text-dark"><i class="align-middle me-1" data-feather="key"></i> Đổi Mật Khẩu</button>
                    <a href="index.php" class="btn btn-outline-secondary ms-2">Về hồ sơ</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>