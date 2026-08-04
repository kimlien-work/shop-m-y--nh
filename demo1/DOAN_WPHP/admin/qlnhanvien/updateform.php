<?php include("../inc/top.php"); ?>

<div class="card shadow-sm mt-4 mb-4 border-warning">
    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0"><i class="align-middle" data-feather="edit"></i> Cập nhật thông tin nhân viên</h4>
    </div>
    <div class="card-body p-4">
        <form method="post" enctype="multipart/form-data" action="index.php">
            <input type="hidden" name="action" value="xulysua">
            <input type="hidden" name="txtid" value="<?php echo $n['id']; ?>">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-muted">Tên đăng nhập</label>
                    <input class="form-control bg-light" type="text" value="<?php echo $n['tendangnhap']; ?>" readonly>
                    <div class="form-text">Tên đăng nhập là cố định và không thể thay đổi.</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Họ và tên</label>
                    <input class="form-control" type="text" name="txtten" value="<?php echo $n['ten']; ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Mật khẩu mới (Tùy chọn)</label>
                    <input class="form-control" type="password" name="txtmatkhau" placeholder="Nhập mật khẩu mới nếu muốn đổi">
                    <div class="form-text text-danger">Để trống trường này nếu KHÔNG muốn thay đổi mật khẩu.</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Chức vụ</label>
                    <select class="form-select" name="optchucvu">
                        <?php foreach($chucvu as $cv): ?>
                            <option value="<?php echo $cv['id']; ?>" <?php if($cv['id'] == $n['chucvu_id']) echo 'selected'; ?>>
                                <?php echo $cv['ten']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Số điện thoại</label>
                    <input class="form-control" type="text" name="txtdienthoai" value="<?php echo $n['dien_thoai']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input class="form-control" type="email" name="txtemail" value="<?php echo $n['email']; ?>" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Hình đại diện</label>
                <input type="hidden" name="txthinhcu" value="<?php echo $n['hinhanh']; ?>">
                
                <div class="d-flex align-items-center mb-2">
                    <img src="../../images/users/<?php echo $n['hinhanh'] ?? 'user.png'; ?>" class="img-thumbnail me-3 shadow-sm" style="width: 80px; height: 80px; object-fit: cover;" alt="Avatar">
                    <div class="flex-grow-1">
                        <input class="form-control" type="file" name="filehinhanh" accept="image/*">
                        <div class="form-text">Nếu không chọn ảnh mới, hệ thống sẽ giữ nguyên ảnh hiện tại.</div>
                    </div>
                </div>
            </div>

            <div class="text-end border-top pt-3">
                <a href="index.php" class="btn btn-secondary me-2"><i class="align-middle" data-feather="x"></i> Hủy bỏ</a>
                <button type="submit" class="btn btn-primary"><i class="align-middle" data-feather="save"></i> Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>