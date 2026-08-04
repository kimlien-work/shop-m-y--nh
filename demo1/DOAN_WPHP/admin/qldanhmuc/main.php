<?php include("../inc/top.php"); ?>

<div class="card shadow-sm mt-4 mb-4 border-info">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0"><i class="bi bi-tags"></i> Danh sách danh mục</h4>
    </div>
    <div class="card-body">
        <table class="table table-hover table-bordered align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th width="15%">ID</th>
                    <th width="55%">Tên danh mục</th>
                    <th width="15%">Sửa</th>
                    <th width="15%">Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($danhmuc as $d): ?>
                    <?php if ($d["id"] == $idsua): ?>
                        <form method="post">
                            <input type="hidden" name="txtid" value="<?php echo $d["id"]; ?>">
                            <input type="hidden" name="action" value="capnhat">
                            <tr class="table-warning">
                                <td><?php echo $d["id"]; ?></td>
                                <td>
                                    <input type="text" class="form-control text-center" name="txtten" value="<?php echo $d["tendanhmuc"]; ?>" required>
                                </td>
                                <td><button type="submit" class="btn btn-success btn-sm w-100">Lưu</button></td>
                                <td><a class="btn btn-danger btn-sm w-100" href="index.php?action=xoa&id=<?php echo $d["id"]; ?>" onclick="return confirm('Bạn có chắc chắn xóa?');">Xóa</a></td>
                            </tr>
                        </form>
                    <?php else: ?>
                        <tr>
                            <td><?php echo $d["id"]; ?></td>
                            <td><span class="fw-bold"><?php echo $d["tendanhmuc"]; ?></span></td>
                            <td><a class="btn btn-warning btn-sm w-100 text-white" href="index.php?action=sua&id=<?php echo $d["id"]; ?>">Sửa</a></td>
                            <td><a class="btn btn-danger btn-sm w-100" href="index.php?action=xoa&id=<?php echo $d["id"]; ?>" onclick="return confirm('Bạn có chắc chắn xóa?');">Xóa</a></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h5 class="text-info mt-5 mb-3"><i class="bi bi-plus-square"></i> Thêm mới danh mục</h5>
        <form method="post" action="index.php" class="bg-light p-3 border rounded">
            <input type="hidden" name="action" value="them">
            <div class="row g-2 align-items-center">
                <div class="col-md-9">
                    <input type="text" class="form-control" name="txtten" placeholder="Nhập tên danh mục mới..." required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-info text-white w-100"><i class="bi bi-save"></i> Lưu</button>
                </div>
            </div>
        </form>

    </div>
</div>

<?php include("../inc/bottom.php"); ?>