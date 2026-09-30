<?php include("../inc/top.php"); ?>

<h3 class="text-primary fw-bold mb-4">Thêm Bài Viết Mới</h3>

<div class="card shadow border-0 mb-5">
    <div class="card-body p-4">
        <form method="post" action="index.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="xulythem">
            
            <div class="mb-3">
                <label class="form-label fw-bold">Tiêu đề bài viết</label>
                <input type="text" class="form-control" name="txttieude" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Tóm tắt ngắn (Hiển thị ở trang ngoài)</label>
                <textarea class="form-control" name="txttomtat" rows="3" required></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Nội dung chi tiết</label>
                <textarea class="form-control" name="txtnoidung" id="txtnoidung" rows="8" required></textarea>
            </div>
            
            <div class="mb-4">
                <label class="form-label fw-bold">Hình ảnh đại diện</label>
                <input type="file" class="form-control" name="filehinhanh" accept="image/*" required>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Lưu bài viết</button>
                <a href="index.php" class="btn btn-outline-secondary">Hủy bỏ</a>
            </div>
        </form>
    </div>
</div>
<script>
    ClassicEditor
        .create(document.querySelector('#txtnoidung'))
        .catch(error => {
            console.error(error);
        });
</script>
<?php include("../inc/bottom.php"); ?>