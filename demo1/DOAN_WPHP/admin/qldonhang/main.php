<?php include("../inc/top.php"); ?>

<h3 class="text-primary fw-bold mb-4">Quản lý Đơn Hàng</h3>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th width="5%">Mã ĐH</th>
                        <th width="15%">Khách hàng</th>
                        <th width="15%">Ngày đặt</th>
                        <th width="15%">Tổng tiền</th>
                        <th width="20%">Trạng thái</th>
                        <th width="30%">Cập nhật trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($donhang as $d): ?>
                    <tr>
                        <td class="text-center fw-bold">#<?= $d["id"] ?></td>
                        <td>
                            <strong><?= $d["tenkhachhang"] ?></strong><br>
                            <small class="text-muted"><i class="bi bi-telephone"></i> <?= $d["dien_thoai"] ?></small>
                        </td>
                        <td class="text-center"><?= date("d/m/Y H:i", strtotime($d["ngay"])) ?></td>
                        <td class="text-center text-danger fw-bold"><?= number_format($d["tongtien"]) ?>đ</td>
                        <td class="text-center">
                            <?php 
                                if($d["trangthai"] == 0) echo '<span class="badge bg-warning text-dark">Chờ duyệt</span>';
                                elseif($d["trangthai"] == 1) echo '<span class="badge bg-info text-white">Đang giao hàng</span>';
                                elseif($d["trangthai"] == 2) echo '<span class="badge bg-success">Đã hoàn tất</span>';
                                else echo '<span class="badge bg-danger">Đã hủy</span>';
                            ?>
                        </td>
                        <td class="text-center">
                            <?php if($d["trangthai"] == 0): // Nếu là đơn hàng Mới (Chờ duyệt) ?>
                                <a href="index.php?action=capnhat&id=<?= $d['id'] ?>&trangthai=1" class="btn btn-sm btn-info text-white">Duyệt & Giao</a>
                                
                                <a href="index.php?action=capnhat&id=<?= $d['id'] ?>&trangthai=3" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');">Hủy</a>
                            
                            <?php elseif($d["trangthai"] == 1): // Nếu đang giao ?>
                                <a href="index.php?action=capnhat&id=<?= $d['id'] ?>&trangthai=2" class="btn btn-sm btn-success">Xác nhận Hoàn tất</a>
                            
                            <?php else: // Nếu đã Hoàn tất hoặc đã Hủy ?>
                                <span class="text-muted small">Không thể thay đổi</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>