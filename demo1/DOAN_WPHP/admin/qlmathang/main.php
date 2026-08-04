<?php include("../inc/top.php"); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-primary fw-bold">Quản lý Hàng Hóa</h3>
    <a href="index.php?action=them" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Thêm sản phẩm mới</a>
</div>

<div class="card shadow mb-4 border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary text-center text-nowrap">
                    <tr>
                        <th width="5%">ID</th>
                        <th width="10%">Hình ảnh</th>
                        <th width="25%">Tên mặt hàng</th>
                        <th width="15%">Giá bán</th>
                        <th width="10%">Tồn kho</th>
                        <th width="10%">Lượt xem</th>
                        <th width="10%">Lượt mua</th>
                        <th width="15%">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($mathang as $m): ?>
                    <tr>
                        <td class="text-center fw-bold"><?= $m["id"] ?></td>
                        
                        <td class="text-center">
                            <img src="../../<?= $m["hinhanh"] ?>" style="width: 60px; height: 60px; object-fit: contain;" class="img-thumbnail border-0" alt="<?= $m["tenmathang"] ?>">
                        </td>
                        
                        <td class="fw-bold text-primary">
                            <?= $m["tenmathang"] ?>
                        </td>
                        
                        <td class="text-center text-danger fw-bold">
                            <?= number_format($m["giaban"]) ?>đ
                        </td>
                        
                        <td class="text-center">
                            <?php if($m["soluongton"] > 0): ?>
                                <span class="badge bg-success shadow-sm"><?= $m["soluongton"] ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary shadow-sm">Hết hàng</span>
                            <?php endif; ?>
                        </td>

                        <td class="text-center">
                            <span class="text-info fw-bold"><i class="bi bi-eye"></i> <?= $m["luotxem"] ?? 0 ?></span>
                        </td>
                        <td class="text-center">
                            <span class="text-success fw-bold"><i class="bi bi-cart-check"></i> <?= $m["luotmua"] ?? 0 ?></span>
                        </td>
                        
                        <td class="text-center text-nowrap">
                            <a href="index.php?action=sua&id=<?= $m["id"] ?>" class="btn btn-warning btn-sm text-dark">
                                Sửa
                            </a>
                            <a href="index.php?action=xoa&id=<?= $m["id"] ?>" class="btn btn-danger btn-sm text-white" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này? Mọi dữ liệu liên quan có thể bị ảnh hưởng.');">
                                Xóa
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>