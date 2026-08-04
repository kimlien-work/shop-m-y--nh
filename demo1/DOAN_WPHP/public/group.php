<?php include("inc/top.php"); ?>

<?php 
    if(file_exists("inc/carousel.php")){
        include("inc/carousel.php"); 
    }
?>

<style>
    .product-card { transition: all 0.3s ease; width: 100%; border-radius: 0; position: relative; }
    .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    .card-title-custom { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 44px; font-size: 1rem; line-height: 1.4; }
    .text-cyan { color: #00b4d8; }
    .star-rating { font-size: 0.85rem; color: #ffc107; }
    .out-of-stock-img { filter: grayscale(100%); opacity: 0.6; }
</style>

<div class="mb-5 mt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <h3 class="fw-bold m-0 text-cyan"><?php echo isset($tendm) ? $tendm : 'Danh mục sản phẩm'; ?></h3>
        
        <div class="d-flex align-items-center mt-2 mt-sm-0">
            <label class="me-2 fw-bold text-muted text-nowrap"><i class="bi bi-funnel"></i> Sắp xếp:</label>
            <?php $current_sort = isset($_GET['sort']) ? $_GET['sort'] : 'default'; ?>
            <select class="form-select border-info shadow-sm" onchange="window.location.href=this.value;" style="min-width: 180px;">
                <option value="index.php?action=group&id=<?= $_GET['id'] ?>" <?= $current_sort == 'default' ? 'selected' : '' ?>>Mới cập nhật</option>
                <option value="index.php?action=group&id=<?= $_GET['id'] ?>&sort=az" <?= $current_sort == 'az' ? 'selected' : '' ?>>Tên: A - Z</option>
                <option value="index.php?action=group&id=<?= $_GET['id'] ?>&sort=za" <?= $current_sort == 'za' ? 'selected' : '' ?>>Tên: Z - A</option>
                <option value="index.php?action=group&id=<?= $_GET['id'] ?>&sort=thapcao" <?= $current_sort == 'thapcao' ? 'selected' : '' ?>>Giá: Thấp đến Cao</option>
                <option value="index.php?action=group&id=<?= $_GET['id'] ?>&sort=caothap" <?= $current_sort == 'caothap' ? 'selected' : '' ?>>Giá: Cao đến Thấp</option>
            </select>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
        <?php foreach($mathang as $m): 
            $hethang = ($m["soluongton"] <= 0); 
        ?>
            <div class="col">
                <div class="card h-100 product-card shadow-sm border <?= $hethang ? 'bg-light' : '' ?>">
                    
                    <?php if ($hethang): ?>
                        <div class="badge bg-secondary text-white position-absolute shadow-sm" style="top: 0.5rem; left: 0.5rem; z-index: 2;">Hết hàng</div>
                    <?php elseif ($m["giaban"] != $m["giagoc"]): ?>
                        <div class="badge bg-danger text-white position-absolute shadow-sm" style="top: 0.5rem; right: 0.5rem; z-index: 2;">Giảm giá</div>
                    <?php endif; ?>

                    <a href="index.php?action=detail&id=<?= $m['id'] ?>" class="text-center pt-3 p-2">
                        <img src="../<?= $m['hinhanh'] ?>" class="img-fluid <?= $hethang ? 'out-of-stock-img' : '' ?>" style="height: 160px; object-fit: contain;" alt="<?= $m['tenmathang'] ?>">
                    </a>
                    
                    <div class="card-body d-flex flex-column align-items-center text-center p-3">
                        <a href="index.php?action=detail&id=<?= $m['id'] ?>" class="text-decoration-none">
                            <h6 class="card-title-custom fw-bold mb-2 <?= $hethang ? 'text-secondary' : 'text-cyan' ?>"><?= $m['tenmathang'] ?></h6>
                        </a>
                        <div class="star-rating mb-2 <?= $hethang ? 'opacity-50' : '' ?>">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                        </div>
                        <?php if ($m["giaban"] != $m["giagoc"]): ?>
                            <span class="text-muted text-decoration-line-through small"><?= number_format($m["giagoc"]) ?>đ</span>
                        <?php endif; ?>
                        <div class="<?= $hethang ? 'text-secondary' : 'text-danger' ?> fw-bold mb-3" style="font-size: 1.1rem;">
                            <?= number_format($m['giaban']) ?>đ
                        </div>
                        
                        <div class="mt-auto w-100 d-grid gap-2">
                            <div class="d-flex gap-1">
                                <a href="index.php?action=detail&id=<?= $m['id'] ?>" class="btn btn-outline-secondary btn-sm flex-fill">Chi tiết</a>
                                <?php if(!$hethang): ?>
                                    <a href="index.php?action=chovaogio&id=<?= $m['id'] ?>" class="btn btn-outline-info btn-sm flex-fill">Giỏ hàng</a>
                                <?php else: ?>
                                    <button class="btn btn-outline-secondary btn-sm flex-fill" disabled><i class="bi bi-cart-x"></i> Hết</button>
                                <?php endif; ?>
                            </div>
                            
                            <?php if(!$hethang): ?>
                                <a href="index.php?action=muangay&id=<?= $m['id'] ?>" class="btn btn-danger btn-sm text-white fw-bold py-1">MUA NGAY</a>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm text-white fw-bold py-1" disabled>TẠM HẾT HÀNG</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include("inc/bottom.php"); ?>