<?php include("../inc/top.php"); ?>

<h3 class="text-primary fw-bold mb-4">Cập Nhật Bài Viết</h3>

<div class="card shadow border-0 mb-5">
    <div class="card-body p-4">
        <form method="post" action="index.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="xulysua">
            <input type="hidden" name="txtid" value="<?= $baiviet['id'] ?>">
            <input type="hidden" name="txthinhcu" value="<?= $baiviet['hinhanh'] ?>">
            
            <div class="mb-3">
                <label class="form-label fw-bold">Tiêu đề bài viết</label>
                <input type="text" class="form-control" name="txttieude" value="<?= $baiviet['tieude'] ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Tóm tắt ngắn</label>
                <textarea class="form-control" name="txttomtat" rows="3" required><?= $baiviet['tomtat'] ?></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Nội dung chi tiết</label>
                <textarea class="form-control" name="txtnoidung" id="txtnoidung" rows="8" required><?= $baiviet['noidung'] ?></textarea>
            </div>
            
            <div class="mb-4">
                <label class="form-label fw-bold d-block">Hình ảnh đại diện hiện tại</label>
                <img src="../../images/tintuc/<?= $baiviet['hinhanh'] ?>" width="150" class="img-thumbnail mb-2">
                <input type="file" class="form-control" name="filehinhanh" accept="image/*">
                <small class="text-muted">Bỏ trống nếu không muốn đổi ảnh mới.</small>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Cập nhật</button>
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