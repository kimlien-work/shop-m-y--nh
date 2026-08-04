<?php include("inc/top.php"); ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-info">
                <div class="card-header bg-info text-white text-center">
                    <h4 class="mb-0"><i class="bi bi-shield-lock"></i> Đổi mật khẩu</h4>
                </div>
                <div class="card-body p-4">
                    <?php if(isset($thongbao)): ?>
                        <div class="alert alert-danger p-2 text-center"><i class="bi bi-exclamation-triangle"></i> <?= $thongbao ?></div>
                    <?php endif; ?>
                    
                    <?php if(isset($thongbaotot)): ?>
                        <div class="alert alert-success p-2 text-center"><i class="bi bi-check-circle-fill"></i> <?= $thongbaotot ?></div>
                    <?php endif; ?>

                    <form method="post" action="index.php">
                        <input type="hidden" name="action" value="xulydoimatkhau">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mật khẩu hiện tại <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-key"></i></span>
                                <input type="password" class="form-control" name="txtmatkhaucu" placeholder="Nhập mật khẩu đang dùng" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Mật khẩu mới <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" name="txtmatkhaumoi" placeholder="Nhập mật khẩu mới" minlength="6" required>
                            </div>
                            <div class="form-text">Mật khẩu nên có ít nhất 6 ký tự.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Xác nhận mật khẩu mới <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" name="txtxacnhanmatkhau" placeholder="Nhập lại mật khẩu mới" minlength="6" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center border-top pt-3">
                            <a href="index.php?action=profile" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Về hồ sơ</a>
                            <button type="submit" class="btn btn-info text-white fw-bold px-4">ĐỔI MẬT KHẨU</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>