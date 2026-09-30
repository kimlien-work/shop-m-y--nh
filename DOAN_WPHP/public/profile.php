<?php include("inc/top.php"); ?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h3 class="text-info fw-bold mb-4"><i class="bi bi-person-lines-fill"></i> Hồ sơ cá nhân</h3>
            
            <?php if(isset($thongbaotot)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill"></i> <?= $thongbaotot ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="post" action="index.php" enctype="multipart/form-data">
                <input type="hidden" name="action" value="xulyprofile">
                <input type="hidden" name="txtid" value="<?= $khachhang['id'] ?>">
                <input type="hidden" name="txthinhcu" value="<?= $khachhang['hinhanh'] ?>">

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="row align-items-center mb-4">
                            <div class="col-md-3 text-center">
                                <img src="../images/users/<?= $khachhang['hinhanh'] ?? 'user.png' ?>" 
                                     class="img-thumbnail rounded-circle shadow-sm" 
                                     style="width: 120px; height: 120px; object-fit: cover;" alt="Avatar">
                                <div class="mt-2">
                                    <label for="filehinhanh" class="btn btn-sm btn-outline-secondary">Đổi ảnh</label>
                                    <input type="file" id="filehinhanh" name="filehinhanh" class="d-none" accept="image/*">
                                </div>
                            </div>
                            <div class="col-md-9">
                                <h4 class="mb-1 text-dark"><?= $khachhang['ten'] ?></h4>
                                <p class="text-muted mb-0">Tên đăng nhập: <strong><?= $khachhang['tendangnhap'] ?></strong></p>
                                <p class="text-warning mb-0"><i class="bi bi-star-fill"></i> Điểm tích lũy: <?= number_format($khachhang['diem_tich_luy']) ?> điểm</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="txtten" value="<?= $khachhang['ten'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="txtdienthoai" value="<?= $khachhang['dien_thoai'] ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Địa chỉ Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="txtemail" value="<?= $khachhang['email'] ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Địa chỉ nhận hàng mặc định</label>
                            <textarea class="form-control" name="txtdiachi" rows="3"><?= $khachhang['dia_chi'] ?></textarea>
                        </div>

                        <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                            <a href="index.php?action=doimatkhau" class="text-decoration-none text-info"><i class="bi bi-key"></i> Bạn muốn đổi mật khẩu?</a>
                            <button type="submit" class="btn btn-info text-white px-5 fw-bold">LƯU THAY ĐỔI</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>