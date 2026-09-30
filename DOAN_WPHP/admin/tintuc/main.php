<?php include("../inc/top.php"); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-primary fw-bold">Quản lý Tin Tức / Bài Viết</h3>
    <a href="index.php?action=them" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Thêm bài viết mới</a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th width="5%">ID</th>
                        <th width="15%">Hình ảnh</th>
                        <th width="30%">Tiêu đề</th>
                        <th width="15%">Ngày đăng</th>
                        <th width="10%">Lượt xem</th>
                        <th width="15%">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($tintuc as $t): ?>
                    <tr>
                        <td class="text-center"><?= $t["id"] ?></td>
                        <td class="text-center"><img src="../../images/tintuc/<?= $t["hinhanh"] ?>" width="80" class="img-thumbnail"></td>
                        <td class="fw-bold text-primary"><?= $t["tieude"] ?></td>
                        <td class="text-center">
                            <?= (isset($t["ngaydang"]) && $t["ngaydang"] != "") ? date("d/m/Y", strtotime($t["ngaydang"])) : '<span class="text-muted">Chưa cập nhật</span>' ?>
                        </td>
                        <td class="text-center"><?= $t["luotxem"] ?></td>
                        <td class="text-center">
                            <a href="index.php?action=sua&id=<?= $t["id"] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> Sửa</a>
                            <a href="index.php?action=xoa&id=<?= $t["id"] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết này?');"><i class="bi bi-trash"></i> Xóa</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>