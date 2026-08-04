<?php include("../inc/top.php"); ?>

<div class="card shadow-sm mt-4 mb-4 border-success">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0"><i class="align-middle" data-feather="user-plus"></i> Thêm nhân viên mới</h4>
    </div>
    <div class="card-body p-4">
        <form method="post" enctype="multipart/form-data" action="index.php">
            <input type="hidden" name="action" value="xulythem">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tên đăng nhập</label>
                    <input class="form-control" type="text" name="txttendangnhap" placeholder="Ví dụ: nhanvien01" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Họ và tên</label>
                    <input class="form-control" type="text" name="txtten" placeholder="Nhập họ tên đầy đủ" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Mật khẩu</label>
                    <input class="form-control" type="password" name="txtmatkhau" placeholder="Nhập mật khẩu" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Chức vụ</label>
                    <select class="form-select" name="optchucvu">
                        <?php foreach($chucvu as $cv): ?>
                            <option value="<?php echo $cv['id']; ?>"><?php echo $cv['ten']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Số điện thoại</label>
                    <input class="form-control" type="text" name="txtdienthoai" placeholder="Nhập số điện thoại" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input class="form-control" type="email" name="txtemail" placeholder="Nhập địa chỉ email" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Hình đại diện</label>
                <input class="form-control" type="file" name="filehinhanh" accept="image/*">
                <div class="form-text">Bỏ trống nếu muốn sử dụng ảnh mặc định.</div>
            </div>

            <div class="text-end border-top pt-3">
                <a href="index.php" class="btn btn-secondary me-2"><i class="align-middle" data-feather="arrow-left"></i> Trở về</a>
                <button type="submit" class="btn btn-success"><i class="align-middle" data-feather="save"></i> Lưu nhân viên</button>
            </div>
        </form>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>