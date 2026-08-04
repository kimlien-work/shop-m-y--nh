<?php include("../inc/top.php"); ?>

<div class="d-flex justify-content-between align-items-center mb-4 mt-3">
    <h3 class="text-info"><i class="bi bi-info-circle"></i> Chi tiết mặt hàng</h3>
    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Trở về danh sách</a>
</div>

<div class="card shadow-sm mb-5">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><?php echo $m["tenmathang"]; ?></h5>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-5 text-center mb-4 mb-md-0">
                <img src="../../<?php echo $m["hinhanh"]; ?>" class="img-fluid img-thumbnail rounded shadow-sm" alt="<?php echo $m["tenmathang"]; ?>">
            </div>

            <div class="col-md-7">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th style="width: 35%;">Giá gốc:</th>
                            <td><span class="text-muted text-decoration-line-through"><?php echo number_format($m["giagoc"]); ?>đ</span></td>
                        </tr>
                        <tr>
                            <th>Giá bán:</th>
                            <td><span class="text-danger fw-bold fs-5"><?php echo number_format($m["giaban"]); ?>đ</span></td>
                        </tr>
                        <tr>
                            <th>Số lượng tồn kho:</th>
                            <td>
                                <?php if($m["soluongton"] > 0): ?>
                                    <span class="badge bg-success"><?php echo $m["soluongton"]; ?> sản phẩm</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Hết hàng</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Lượt xem:</th>
                            <td><?php echo $m["luotxem"]; ?> <i class="bi bi-eye text-muted"></i></td>
                        </tr>
                        <tr>
                            <th>Lượt mua:</th>
                            <td><?php echo $m["luotmua"]; ?> <i class="bi bi-cart-check text-muted"></i></td>
                        </tr>
                        <tr>
                            <th>Mô tả:</th>
                            <td class="text-justify border rounded p-3 bg-light"><?php echo $m["mota"]; ?></td>
                        </tr>
                    </tbody>
                </table>

                <div class="mt-4 border-top pt-4">
                    <a class="btn btn-warning me-2" href="index.php?action=sua&id=<?php echo $m["id"]; ?>">
                        <i class="bi bi-pencil-square"></i> Sửa thông tin
                    </a>
                    
                    <a class="btn btn-danger" href="index.php?action=xoa&id=<?php echo $m["id"]; ?>" onclick="return confirm('CẢNH BÁO: Bạn có chắc chắn muốn xóa mặt hàng này không? Hành động này không thể hoàn tác!');">
                        <i class="bi bi-trash"></i> Xóa mặt hàng
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>