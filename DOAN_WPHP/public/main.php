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
    .btn-outline-cyan { color: #00b4d8; border-color: #00b4d8; border-radius: 4px; font-size: 0.9rem; }
    .btn-outline-cyan:hover { background-color: #00b4d8; color: #fff; }
    .star-rating { font-size: 0.85rem; color: #ffc107; }
    /* Style cho sản phẩm hết hàng */
    .out-of-stock-img { filter: grayscale(100%); opacity: 0.6; }
</style>

<div class="row mt-4 mb-5">
    <div class="col-lg-9">
        <?php foreach($danhmuc as $d): ?>
            <?php 
                $mathang_dm = $mh->laymathangtheodanhmuc($d['id']); 
                if(count($mathang_dm) > 0):
            ?>
            <div class="d-flex justify-content-between align-items-end mb-3 border-bottom pb-2 mt-4">
                <h3 class="text-cyan fw-bold m-0 text-uppercase"><?= $d['tendanhmuc'] ?></h3>
                <a href="index.php?action=group&id=<?= $d['id'] ?>" class="text-decoration-none text-muted" style="font-size: 0.9rem;">
                    Xem tất cả <i class="bi bi-chevron-right"></i>
                </a>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3 mb-4">
                <?php 
                $count = 0;
                foreach($mathang_dm as $m): 
                    if($count >= 4) break; 
                    $hethang = ($m["soluongton"] <= 0); // Kiểm tra số lượng tồn
                ?>
                    <div class="col">
                        <div class="card h-100 product-card shadow-sm border <?= $hethang ? 'bg-light' : '' ?>">
                            
                            <?php if ($hethang): ?>
                                <div class="badge bg-secondary text-white position-absolute shadow-sm" style="top: 0.5rem; left: 0.5rem; z-index: 2; font-size: 0.85rem;">Hết hàng</div>
                            <?php elseif ($m["giaban"] != $m["giagoc"]): ?>
                                <div class="badge bg-danger text-white position-absolute shadow-sm" style="top: 0.5rem; right: 0.5rem; z-index: 2;">Giảm giá</div>
                            <?php endif; ?>

                            <a href="index.php?action=detail&id=<?= $m['id'] ?>" class="text-center pt-3 p-2">
                                <img src="../<?= $m['hinhanh'] ?>" class="img-fluid <?= $hethang ? 'out-of-stock-img' : '' ?>" style="height: 140px; object-fit: contain;" alt="<?= $m['tenmathang'] ?>">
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
                                        <a href="index.php?action=detail&id=<?= $m['id'] ?>" class="btn btn-outline-secondary btn-sm flex-fill" title="Xem chi tiết">
                                            <i class="bi bi-eye"></i> Chi tiết
                                        </a>
                                        <?php if(!$hethang): ?>
                                            <a href="index.php?action=chovaogio&id=<?= $m['id'] ?>" class="btn btn-outline-info btn-sm flex-fill" title="Thêm vào giỏ hàng">
                                                <i class="bi bi-cart-plus"></i> Giỏ hàng
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-outline-secondary btn-sm flex-fill" disabled><i class="bi bi-cart-x"></i> Hết</button>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if(!$hethang): ?>
                                        <a href="index.php?action=muangay&id=<?= $m['id'] ?>" class="btn btn-danger btn-sm text-white fw-bold py-1">
                                            <i class="bi bi-lightning-charge"></i> MUA NGAY
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary btn-sm text-white fw-bold py-1" disabled>TẠM HẾT HÀNG</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php 
                    $count++;
                endforeach; 
                ?>
            </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <div class="col-lg-3 mt-4">
        <h4 class="text-info fw-bold border-bottom pb-2 mb-3">Nổi bật / Xem nhiều</h4>
        <div class="list-group list-group-flush border shadow-sm">
            <?php foreach($mathangxemnhieu as $m): ?>
                <a href="index.php?action=detail&id=<?= $m['id'] ?>" class="list-group-item list-group-item-action d-flex align-items-center p-2 <?= ($m["soluongton"]<=0) ? 'bg-light' : '' ?>">
                    <img src="../<?= $m['hinhanh'] ?>" alt="<?= $m['tenmathang'] ?>" class="img-thumbnail me-2 <?= ($m["soluongton"]<=0) ? 'out-of-stock-img' : '' ?>" style="width: 60px; height: 60px; object-fit: contain; border: none;">
                    <div>
                        <h6 class="mb-1 <?= ($m["soluongton"]<=0) ? 'text-secondary' : 'text-cyan' ?>" style="font-size: 0.9rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?= $m['tenmathang'] ?></h6>
                        <span class="<?= ($m["soluongton"]<=0) ? 'text-secondary' : 'text-danger' ?> fw-bold" style="font-size: 0.9rem;"><?= number_format($m['giaban']) ?>đ</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>