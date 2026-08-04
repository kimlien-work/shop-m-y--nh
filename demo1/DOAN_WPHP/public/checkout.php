<?php include("inc/top.php"); ?>

<div class="container mt-4 mb-5">
    <h3 class="text-info fw-bold mb-4"><i class="bi bi-credit-card"></i> Thanh toán đơn hàng</h3>

    <form method="post" action="index.php">
        <input type="hidden" name="action" value="xulythanhtoan">
        
        <div class="row">
            <div class="col-lg-7 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Thông tin giao hàng</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Họ và tên người nhận</label>
                            <input type="text" class="form-control bg-light" value="<?= $khachhang['ten'] ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Số điện thoại liên hệ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="txtdienthoai" value="<?= $khachhang['dien_thoai'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Địa chỉ giao hàng chi tiết <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="txtdiachi" rows="3" placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố" required><?= $khachhang['dia_chi'] ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Ghi chú đơn hàng (Tùy chọn)</label>
                            <textarea class="form-control" name="txtghichu" rows="2" placeholder="Giao giờ hành chính, gọi trước khi giao..."></textarea>
                        </div>
                        
                        <div class="alert alert-success">
                            <h6 class="fw-bold mb-1"><i class="bi bi-cash-coin"></i> Phương thức thanh toán:</h6>
                            <span>Thanh toán bằng tiền mặt khi nhận hàng (COD).</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card shadow-sm border-0 bg-light">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Tóm tắt đơn hàng</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush mb-3">
                            <?php 
                            $tongtien = 0;
                            foreach($_SESSION["giohang"] as $id => $sl): 
                                $m = $mh->laymathangtheoid($id);
                                $thanhtien = $m["giaban"] * $sl;
                                $tongtien += $thanhtien;
                            ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent border-bottom border-secondary-subtle px-0">
                                    <div>
                                        <h6 class="my-0 text-truncate" style="max-width: 200px;" title="<?= $m['tenmathang'] ?>"><?= $m['tenmathang'] ?></h6>
                                        <small class="text-muted">SL: <?= $sl ?> x <?= number_format($m['giaban']) ?>đ</small>
                                    </div>
                                    <span class="text-dark fw-bold"><?= number_format($thanhtien) ?>đ</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <div class="d-flex justify-content-between align-items-center border-top border-2 pt-3 mb-4">
                            <span class="fs-5 fw-bold">TỔNG CỘNG:</span>
                            <strong class="fs-4 text-danger"><?= number_format($tongtien) ?>đ</strong>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg fw-bold" onclick="return confirm('Xác nhận đặt hàng với thông tin này?')">XÁC NHẬN ĐẶT HÀNG</button>
                            <a href="index.php?action=xemgio" class="btn btn-outline-secondary">Quay lại giỏ hàng</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include("inc/bottom.php"); ?>