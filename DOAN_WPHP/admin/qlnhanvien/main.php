<?php include("../inc/top.php"); ?>

<div class="d-flex justify-content-between align-items-center mb-4 mt-3">
    <h3 class="text-info"><i class="bi bi-person-badge"></i> Quản lý nhân viên</h3>
    <a href="index.php?action=them" class="btn btn-success shadow-sm">
        <i class="align-middle" data-feather="user-plus"></i> Thêm nhân viên mới
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Hình ảnh</th>
                    <th>Họ tên</th>
                    <th>Tên đăng nhập</th>
                    <th>Điện thoại</th>
                    <th>Chức vụ</th>
                    <th>Trạng thái</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($nhanvien as $n): ?>
                <tr>
                    <td>
                        <img src="../../images/users/<?php echo $n['hinhanh'] ?? 'user.png'; ?>" 
                             class="avatar img-fluid rounded-circle me-2" alt="Avatar">
                    </td>
                    <td><span class="fw-bold"><?php echo $n["ten"]; ?></span></td>
                    <td><?php echo $n["tendangnhap"]; ?></td>
                    <td><?php echo $n["dien_thoai"]; ?></td>
                    <td><span class="badge bg-info"><?php echo $n["ten_chuc_vu"]; ?></span></td>
                    <td>
                        <?php if($n["trangthai"] == 1): ?>
                            <span class="text-success"><i class="bi bi-check-circle-fill"></i> Hoạt động</span>
                        <?php else: ?>
                            <span class="text-danger"><i class="bi bi-x-circle-fill"></i> Khóa</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center text-nowrap">
                        <?php 
                        // Đã kiểm tra trùng khớp ID admin đang đăng nhập và ID của vòng lặp $n
                        if($n["id"] == $_SESSION["nguoidung"]["id"]): 
                        ?>
                            <span class="badge bg-light text-secondary border border-secondary" title="Bạn không thể thao tác trên chính tài khoản đang đăng nhập">
                                Đang đăng nhập
                            </span>
                        <?php else: ?>
                            <a href="index.php?action=doitrangthai&id=<?= $n["id"] ?>&tt=<?= $n["trangthai"] ?>" class="btn btn-<?= $n["trangthai"] == 1 ? 'outline-secondary' : 'success' ?> btn-sm">
                                <?= $n["trangthai"] == 1 ? 'Khóa' : 'Mở' ?>
                            </a>
                            
                            <a href="index.php?action=sua&id=<?= $n["id"] ?>" class="btn btn-warning btn-sm text-dark">
                                Sửa
                            </a>
                            
                            <a href="index.php?action=xoa&id=<?= $n["id"] ?>" class="btn btn-danger btn-sm text-white" onclick="return confirm('Chắc chắn xóa nhân viên này?');">
                                Xóa
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>