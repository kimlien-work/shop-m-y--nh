<?php include("inc/top.php"); ?>

<div class="row justify-content-center mt-5 mb-5">
    <div class="col-md-6">
        <div class="card shadow-sm border-success">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0"><i class="bi bi-person-plus"></i> Đăng ký Tài khoản</h4>
            </div>
            <div class="card-body p-4">
                <?php if(isset($thongbao)): ?>
                    <div class="alert alert-danger p-2 text-center"><?php echo $thongbao; ?></div>
                <?php endif; ?>

                <form method="post" action="index.php">
                    <input type="hidden" name="action" value="xulydangky">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Họ và tên</label>
                            <input class="form-control" type="text" name="txtten" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tên đăng nhập</label>
                            <input class="form-control" type="text" name="txttendangnhap" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Số điện thoại</label>
                        <input class="form-control" type="text" name="txtdienthoai" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Địa chỉ Email</label>
                        <input class="form-control" type="email" name="txtemail" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mật khẩu</label>
                        <input class="form-control" type="password" name="txtmatkhau" minlength="6" required>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success fw-bold">Đăng ký</button>
                    </div>
                    <div class="text-center mt-3">
                        <span>Đã có tài khoản? </span>
                        <a href="index.php?action=dangnhap" class="text-success fw-bold">Đăng nhập</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>