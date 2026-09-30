<?php include("inc/top.php"); ?>

<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-info fw-bold m-0"><i class="bi bi-receipt"></i> Chi tiết đơn hàng #<?= $donhang['id'] ?></h3>
        <a href="index.php?action=myorders" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Quay lại lịch sử</a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light fw-bold">Thông tin nhận hàng</div>
                <div class="card-body">
                    <p class="mb-1"><strong>Người nhận:</strong> <?= $_SESSION['khachhang']['ten'] ?></p>
                    <p class="mb-1"><strong>SĐT:</strong> <?= $_SESSION['khachhang']['dien_thoai'] ?></p>
                    <p class="mb-1"><strong>Địa chỉ:</strong> <?= $donhang['diachi'] ?></p>
                    <p class="mb-0 text-muted small"><strong>Ghi chú:</strong> <?= $donhang['ghichu'] ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-center">Giá</th>
                                <th class="text-center">SL</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($chitiet as $ct): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center p-2">
                                        <img src="../<?= $ct['hinhanh'] ?>" width="60" class="img-thumbnail me-3">
                                        <span class="small fw-bold"><?= $ct['tenmathang'] ?></span>
                                    </div>
                                </td>
                                <td class="text-center"><?= number_format($ct['dongia']) ?>đ</td>
                                <td class="text-center"><?= $ct['soluong'] ?></td>
                                <td class="text-end text-primary fw-bold pe-3"><?= number_format($ct['thanhtien']) ?>đ</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end fw-bold fs-5 py-3">TỔNG CỘNG:</td>
                                <td class="text-end text-danger fw-bold fs-5 pe-3 py-3"><?= number_format($donhang['tongtien']) ?>đ</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>