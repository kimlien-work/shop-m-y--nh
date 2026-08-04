<?php include("inc/top.php"); ?>

<div class="container mb-5 mt-4">
    <div class="border-bottom pb-2 mb-4">
        <h3 class="fw-bold text-cyan text-uppercase"><i class="bi bi-newspaper"></i> Tin tức & Đánh giá</h3>
        <p class="text-muted">Cập nhật những thông tin mới nhất về công nghệ máy ảnh</p>
    </div>

    <div class="row g-4">
        <?php foreach($tintuc as $t): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm product-card">
                    <a href="index.php?action=chitiettintuc&id=<?= $t['id'] ?>">
                        <img src="../images/tintuc/<?= $t['hinhanh'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?= $t['tieude'] ?>">
                    </a>
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-3 mb-4 pb-3 border-bottom text-muted small">
                            <span><i class="bi bi-calendar3"></i> <?= (isset($t['ngaydang']) && $t['ngaydang'] != "") ? date("d/m/Y", strtotime($t['ngaydang'])) : 'Đang cập nhật' ?></span>
                            <span><i class="bi bi-eye"></i> <?= $t['luotxem'] ?? 0 ?> lượt xem</span>
                        </div>
                        
                        <a href="index.php?action=chitiettintuc&id=<?= $t['id'] ?>" class="text-decoration-none">
                            <h5 class="card-title fw-bold text-cyan" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 48px;">
                                <?= $t['tieude'] ?>
                            </h5>
                        </a>
                        <p class="card-text text-muted small" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                            <?= $t['tomtat'] ?>
                        </p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-3">
                        <a href="index.php?action=chitiettintuc&id=<?= $t['id'] ?>" class="btn btn-outline-info btn-sm w-100">
                            Đọc thêm <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    .text-cyan { color: #00b4d8; }
    .product-card { transition: all 0.3s ease; }
    .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
</style>

<?php include("inc/bottom.php"); ?>