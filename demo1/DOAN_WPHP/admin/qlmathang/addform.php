<?php include("../inc/top.php"); ?>

<div class="card shadow-sm mt-4 mb-4">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Thêm máy ảnh / phụ kiện mới</h4>
    </div>
    <div class="card-body p-4">
        <form method="post" enctype="multipart/form-data" action="index.php">
            <input type="hidden" name="action" value="xulythem">
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="optdanhmuc" class="form-label fw-bold">Hãng sản xuất</label>
                    <select class="form-select" name="optdanhmuc" id="optdanhmuc">
                    <?php foreach($danhmuc as $d): ?>
                        <option value="<?php echo $d["id"]; ?>"><?php echo $d["tendanhmuc"]; ?></option>
                    <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-8 mb-3">
                    <label for="txttenmathang" class="form-label fw-bold">Tên mặt hàng</label>
                    <input class="form-control" type="text" name="txttenmathang" id="txttenmathang" placeholder="Nhập tên sản phẩm..." required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="txtgianhap" class="form-label fw-bold">Giá gốc / Giá nhập (VNĐ)</label>
                    <input class="form-control" type="number" name="txtgianhap" id="txtgianhap" value="0" min="0" step="1000" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="txtgiaban" class="form-label fw-bold">Giá bán (VNĐ)</label>
                    <input class="form-control" type="number" name="txtgiaban" id="txtgiaban" value="0" min="0" step="1000" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="txtsoluong" class="form-label fw-bold">Số lượng tồn kho</label>
                    <input class="form-control" type="number" name="txtsoluong" id="txtsoluong" value="1" min="0" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="txtmota" class="form-label fw-bold">Mô tả cấu hình / Tình trạng</label>
                <textarea id="txtmota" class="form-control" name="txtmota" rows="5" placeholder="Nhập thông số kỹ thuật, tình trạng máy..."></textarea>
            </div>

            <div class="mb-4">
                <label for="filehinhanh" class="form-label fw-bold">Hình ảnh đại diện</label>
                <input class="form-control" type="file" name="filehinhanh" id="filehinhanh" accept="image/*" required>
                <div class="form-text text-muted">Vui lòng chọn ảnh định dạng JPG, PNG hoặc GIF. Kích thước tối ưu 800x800px.</div>
            </div>

            <div class="text-end border-top pt-3">
                <a href="index.php" class="btn btn-secondary me-2"><i class="bi bi-arrow-left"></i> Trở về danh sách</a>
                <button type="reset" class="btn btn-warning me-2"><i class="bi bi-arrow-clockwise"></i> Nhập lại</button>
                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Lưu mặt hàng</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create( document.querySelector( '#txtmota' ) )
        .catch( error => {
            console.error( error );
        } );
</script>

<?php include("../inc/bottom.php"); ?>