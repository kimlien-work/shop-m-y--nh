<?php include("inc/top.php"); ?>

<div class="container mt-4 mb-5">
    <h3 class="text-info fw-bold mb-4"><i class="bi bi-cart4"></i> Giỏ hàng của bạn</h3>
    
    <?php if(!isset($_SESSION["giohang"]) || count($_SESSION["giohang"]) == 0): ?>
        <div class="alert alert-warning text-center py-5">
            <i class="bi bi-cart-x fs-1 d-block mb-3"></i>
            <h4>Giỏ hàng của bạn đang trống!</h4>
            <a href="index.php" class="btn btn-info text-white mt-3">Tiếp tục mua sắm</a>
        </div>
    <?php else: ?>
        <form method="post" action="index.php">
            <input type="hidden" name="action" value="capnhatgio">
            <table class="table table-hover align-middle shadow-sm border">
                <thead class="table-info">
                    <tr class="text-center">
                        <th width="10%">Hình ảnh</th>
                        <th width="35%">Tên mặt hàng</th>
                        <th width="15%">Đơn giá</th>
                        <th width="15%">Số lượng</th>
                        <th width="15%">Thành tiền</th>
                        <th width="10%">Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $tongtien = 0;
                    foreach($_SESSION["giohang"] as $id => $sl): 
                        $m = $mh->laymathangtheoid($id);
                        $thanhtien = $m["giaban"] * $sl;
                        $tongtien += $thanhtien;
                    ?>
                    <tr>
                        <td class="text-center">
                            <img src="../<?= $m['hinhanh'] ?>" width="60" class="img-thumbnail">
                        </td>
                        <td><a href="index.php?action=detail&id=<?= $id ?>" class="text-decoration-none fw-bold"><?= $m["tenmathang"] ?></a></td>
                        <td class="text-center"><?= number_format($m["giaban"]) ?>đ</td>
                        <td class="text-center">
                            <input type="number" name="soluong[<?= $id ?>]" value="<?= $sl ?>" class="form-control mx-auto" style="width: 80px;" min="1">
                        </td>
                        <td class="text-center text-danger fw-bold"><?= number_format($thanhtien) ?>đ</td>
                        <td class="text-center">
                            <a href="index.php?action=xoagiohang&id=<?= $id ?>" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="4" class="text-end fw-bold fs-5">Tổng tiền:</td>
                        <td class="text-center text-danger fw-bold fs-5"><?= number_format($tongtien) ?>đ</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>

            <div class="d-flex justify-content-between mt-4">
                <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Tiếp tục mua sắm</a>
                <div>
                    <a href="index.php?action=xoagiohang" class="btn btn-outline-danger me-2" onclick="return confirm('Xóa sạch giỏ hàng?')"><i class="bi bi-cart-x"></i> Xóa giỏ hàng</a>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-arrow-repeat"></i> Cập nhật giỏ hàng</button>
                    <a href="index.php?action=thanhtoan" class="btn btn-success px-5 ms-2 fw-bold">THANH TOÁN <i class="bi bi-credit-card"></i></a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include("inc/bottom.php"); ?>