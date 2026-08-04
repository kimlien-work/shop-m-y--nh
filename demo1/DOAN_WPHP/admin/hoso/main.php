<?php include("../inc/top.php"); ?>

<h3 class="text-primary fw-bold mb-4">Hồ Sơ Cá Nhân</h3>

<?php if(isset($thongbaotot)): ?>
    <div class="alert alert-success alert-dismissible" role="alert">
        <i class="align-middle me-1" data-feather="check-circle"></i> <?= $thongbaotot ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8 col-xl-9">
        <div class="card shadow">
            <div class="card-header bg-white pb-0">
                <h5 class="card-title mb-0">Thông tin tài khoản</h5>
            </div>
            <div class="card-body">
                <form id="profileForm" method="post" action="index.php" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="xulyhoso">
                    <input type="hidden" name="txthinhcu" value="<?= $nguoidung['hinhanh'] ?? 'user.png' ?>">

                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Họ và tên</label>
                                <input type="text" class="form-control editable-field" name="txthoten" value="<?= $nguoidung['hoten'] ?? '' ?>" required readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" class="form-control editable-field" name="txtemail" value="<?= $nguoidung['email'] ?? '' ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Điện thoại</label>
                                <input type="text" class="form-control editable-field" name="txtdienthoai" value="<?= $nguoidung['dienthoai'] ?? '' ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Tên đăng nhập (Cố định)</label>
                                <input type="text" class="form-control bg-light" value="<?= $nguoidung['tendangnhap'] ?? '' ?>" readonly>
                            </div>
                        </div>
                        
                        <div class="col-md-4 text-center">
                            <div class="mb-3">
                                <label class="form-label fw-bold d-block">Ảnh đại diện</label>
                                <img src="../../images/users/<?= $nguoidung['hinhanh'] ?? 'user.png' ?>" alt="Avatar" class="img-thumbnail rounded-circle mb-3 shadow-sm" style="width: 150px; height: 150px; object-fit: cover;">
                                <input type="file" id="fileInput" class="form-control form-control-sm editable-field d-none" name="filehinhanh" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 d-flex gap-2">
                        <button type="button" id="btnEdit" class="btn btn-info text-white">
                            <i class="align-middle me-1" data-feather="edit-3"></i> Chỉnh sửa
                        </button>
                        
                        <button type="submit" id="btnSave" class="btn btn-primary" disabled>
                            <i class="align-middle me-1" data-feather="save"></i> Lưu
                        </button>

                        <button type="button" id="btnUndo" class="btn btn-outline-secondary" disabled>
                            <i class="align-middle me-1" data-feather="rotate-ccw"></i> Hoàn tác
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById('profileForm');
        const btnEdit = document.getElementById('btnEdit');
        const btnSave = document.getElementById('btnSave');
        const btnUndo = document.getElementById('btnUndo');
        const fileInput = document.getElementById('fileInput');
        const fields = document.querySelectorAll('.editable-field');

        // Lưu dữ liệu gốc để hoàn tác
        const originalValues = {};
        fields.forEach(f => { if(f.name) originalValues[f.name] = f.value; });

        // 1. Khi bấm nút Chỉnh sửa
        btnEdit.addEventListener('click', function() {
            fields.forEach(f => {
                f.readOnly = false; // Mở khóa các ô nhập
                f.classList.remove('bg-light');
            });
            fileInput.classList.remove('d-none'); // Hiện ô chọn ảnh
            
            this.disabled = true;  // Tắt nút Chỉnh sửa
            btnUndo.disabled = false; // Bật nút Hoàn tác
        });

        // 2. Kiểm tra thay đổi để bật nút Lưu
        function checkChanges() {
            let hasChanged = false;
            fields.forEach(f => {
                if (f.name && f.value !== originalValues[f.name]) hasChanged = true;
            });
            if (fileInput.files.length > 0) hasChanged = true;

            btnSave.disabled = !hasChanged; // Chỉ sáng nút Lưu khi có thay đổi thật sự
        }

        form.addEventListener('input', checkChanges);
        fileInput.addEventListener('change', checkChanges);

        // 3. Khi bấm Hoàn tác
        btnUndo.addEventListener('click', function() {
            // Khôi phục giá trị gốc
            fields.forEach(f => {
                if(f.name) f.value = originalValues[f.name];
                f.readOnly = true;
            });
            fileInput.value = "";
            fileInput.classList.add('d-none');

            // Trạng thái nút
            btnEdit.disabled = false;
            btnSave.disabled = true;
            this.disabled = true;
        });
    });
</script>

<?php include("../inc/bottom.php"); ?>