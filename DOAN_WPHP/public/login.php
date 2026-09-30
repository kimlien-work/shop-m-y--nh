<?php include("inc/top.php"); ?>

<div class="row justify-content-center mt-5 mb-5">
    <div class="col-md-5">
        <div class="card shadow-sm border-info">
            <div class="card-header bg-info text-white text-center">
                <h4 class="mb-0"><i class="bi bi-box-arrow-in-right"></i> Đăng nhập Khách hàng</h4>
            </div>
            <div class="card-body p-4">
                <?php if(isset($thongbao)): ?>
                    <div class="alert alert-danger p-2 text-center"><?php echo $thongbao; ?></div>
                <?php endif; ?>
                <?php if(isset($thongbaotot)): ?>
                    <div class="alert alert-success p-2 text-center"><?php echo $thongbaotot; ?></div>
                <?php endif; ?>

                <form method="post" action="index.php">
                    <input type="hidden" name="action" value="xulydangnhap">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tài khoản (Email / SĐT / Tên ĐN)</label>
                        <input class="form-control" type="text" name="txttendangnhap" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mật khẩu</label>
                        <input class="form-control" type="password" name="txtmatkhau" required>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-info text-white fw-bold">Đăng nhập</button>
                    </div>
                    <div class="text-center mt-3">
                        <span>Chưa có tài khoản? </span>
                        <a href="index.php?action=dangky" class="text-info fw-bold">Đăng ký ngay</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>