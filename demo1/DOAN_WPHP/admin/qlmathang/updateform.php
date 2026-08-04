<?php include("../inc/top.php"); ?>

<div class="card shadow-sm mt-4 mb-4 border-warning">
    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Cập nhật thông tin mặt hàng</h4>
    </div>
    <div class="card-body p-4">
        <form method="post" action="index.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="xulysua">
            <input type="hidden" name="txtid" value="<?php echo $m["id"]; ?>">
            
            <div class="row">
                <div class="col-md-4 mb-3">    
                    <label class="form-label fw-bold">Hãng sản xuất</label>    
                    <select class="form-select" name="optdanhmuc">
                        <?php foreach ($danhmuc as $dm ) { ?>
                            <option value="<?php echo $dm["id"]; ?>" <?php if($dm["id"] == $m["danhmuc_id"]) echo "selected"; ?>>
                                <?php echo $dm["tendanhmuc"]; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="col-md-8 mb-3">    
                    <label class="form-label fw-bold">Tên mặt hàng</label>    
                    <input class="form-control" type="text" name="txttenmathang" required value="<?php echo $m["tenmathang"]; ?>">
                </div> 
            </div>

            <div class="mb-3">    
                <label class="form-label fw-bold">Mô tả cấu hình / Tình trạng</label>    
                <textarea class="form-control" name="txtmota" id="txtmota" rows="4"><?php echo $m["mota"]; ?></textarea>
            </div> 

            <div class="row">
                <div class="col-md-4 mb-3">    
                    <label class="form-label fw-bold">Giá gốc / Giá nhập (VNĐ)</label>    
                    <input class="form-control" type="number" name="txtgianhap" value="<?php echo $m["giagoc"]; ?>" min="0" step="1000" required>
                </div> 
                <div class="col-md-4 mb-3">    
                    <label class="form-label fw-bold">Giá bán (VNĐ)</label>    
                    <input class="form-control" type="number" name="txtgiaban" value="<?php echo $m["giaban"]; ?>" min="0" step="1000" required>
                </div> 
                <div class="col-md-4 mb-3">    
                    <label class="form-label fw-bold">Số lượng tồn kho</label>    
                    <input class="form-control" type="number" name="txtsoluong" value="<?php echo $m["soluongton"]; ?>" min="0" required>
                </div> 
            </div>

            <div class="row bg-light p-3 rounded mb-3">
                <div class="col-md-6 mb-3 mb-md-0">    
                    <label class="form-label fw-bold text-muted">Lượt xem (Thống kê)</label>    
                    <input class="form-control" type="number" name="txtluotxem" value="<?php echo $m["luotxem"]; ?>" min="0" required>
                </div> 
                <div class="col-md-6">    
                    <label class="form-label fw-bold text-muted">Lượt mua (Thống kê)</label>    
                    <input class="form-control" type="number" name="txtluotmua" value="<?php echo $m["luotmua"]; ?>" min="0" required>
                </div> 
            </div>

            <div class="mb-4 p-3 border rounded">
                <label class="form-label fw-bold">Hình ảnh đại diện</label><br>
                <input type="hidden" name="txthinhcu" value="<?php echo $m["hinhanh"]; ?>">
                
                <div class="d-flex align-items-center mb-2">
                    <img src="../../<?php echo $m["hinhanh"]; ?>" class="img-thumbnail me-3 shadow-sm" style="width: 100px; height: 100px; object-fit: cover;" alt="Hình ảnh cũ">
                    <div>
                        <p class="mb-1 text-muted small">Ảnh hiện tại</p>
                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseImage">
                            <i class="bi bi-image"></i> Tải ảnh mới lên
                        </button>
                    </div>
                </div>

                <div class="collapse mt-3" id="collapseImage">
                    <div class="alert alert-info py-2 mb-0">
                        <label for="filehinhanh" class="form-label small fw-bold">Chọn ảnh mới (JPG, PNG, GIF):</label>
                        <input type="file" class="form-control form-control-sm" name="filehinhanh" id="filehinhanh" accept="image/*">
                        <div class="form-text">Nếu không tải ảnh mới, hệ thống sẽ giữ nguyên ảnh hiện tại.</div>
                    </div>
                </div>
            </div>

            <div class="text-end border-top pt-3">
                <a href="index.php" class="btn btn-secondary me-2"><i class="bi bi-x-circle"></i> Hủy bỏ</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Lưu thay đổi</button>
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