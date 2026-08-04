<?php include("inc/top.php"); ?>

<div class="container mt-4 mb-5">
    <h3 class="text-info fw-bold mb-4"><i class="bi bi-bag-check"></i> Đơn hàng của tôi</h3>
    
    <?php if(!$donhang || count($donhang) == 0): ?>
        <div class="alert alert-light text-center py-5 border shadow-sm">
            <i class="bi bi-box-seam fs-1 d-block mb-3 text-muted"></i>
            <h4>Bạn chưa có đơn hàng nào!</h4>
            <a href="index.php" class="btn btn-info text-white mt-3">Mua sắm ngay</a>
        </div>
    <?php else: ?>
        <div class="table-responsive shadow-sm">
            <table class="table table-hover align-middle border">
                <thead class="table-info">
                    <tr class="text-center">
                        <th>Mã ĐH</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Ghi chú</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($donhang as $d): ?>
                    <tr class="text-center">
                        <td class="fw-bold">#<?= $d["id"] ?></td>
                        <td><?= date("d/m/Y H:i", strtotime($d["ngay"])) ?></td>
                        <td class="text-danger fw-bold"><?= number_format($d["tongtien"]) ?>đ</td>
                        <td class="text-muted small"><?= $d["ghichu"] ?></td>
                        <td>
                            <a href="index.php?action=orderdetail&id=<?= $d['id'] ?>" class="btn btn-outline-info btn-sm">
                                <i class="bi bi-eye"></i> Xem chi tiết
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include("inc/bottom.php"); ?>