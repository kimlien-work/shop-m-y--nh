<?php include("../inc/top.php"); ?>

<div class="d-flex justify-content-between align-items-center mb-4 mt-3">
    <h3 class="text-info"><i class="bi bi-people"></i> Quản lý khách hàng</h3>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th>Hình ảnh</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Điện thoại</th>
                    <th>Điểm tích lũy</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($khachhang as $k): ?>
                <tr>
                    <td class="text-center">
                        <img src="../../images/users/<?php echo $k['hinhanh'] ?? 'user.png'; ?>" 
                             class="avatar img-fluid rounded-circle" alt="Avatar" style="width:40px; height:40px;">
                    </td>
                    <td><span class="fw-bold"><?php echo $k["ten"]; ?></span></td>
                    <td><?php echo $k["email"]; ?></td>
                    <td><?php echo $k["dien_thoai"]; ?></td>
                    <td class="text-center">
                        <span class="badge bg-warning text-dark"><?php echo number_format($k["diem_tich_luy"]); ?></span>
                    </td>
                    <td class="text-center">
                        <?php if($k["trangthai"] == 1): ?>
                            <span class="badge bg-success">Đang hoạt động</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Đang bị khóa</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <a href="index.php?action=doitrangthai&id=<?php echo $k['id']; ?>&tt=<?php echo $k['trangthai']; ?>" 
                           class="btn btn-sm <?php echo $k['trangthai']==1 ? 'btn-outline-danger' : 'btn-outline-success'; ?>"
                           onclick="return confirm('Bạn có chắc chắn muốn <?php echo $k['trangthai']==1 ? 'KHÓA' : 'MỞ KHÓA'; ?> khách hàng này?')">
                            <i class="align-middle" data-feather="<?php echo $k['trangthai']==1 ? 'user-x' : 'user-check'; ?>"></i>
                            <?php echo $k['trangthai']==1 ? ' Khóa' : ' Mở khóa'; ?>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>