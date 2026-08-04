<div class="d-flex flex-column mt-3">
<?php foreach($mathangxemnhieu as $x): ?>
    <a class="text-decoration-none mb-3 d-flex align-items-center" href="index.php?action=detail&id=<?php echo $x["id"]; ?>">
        <img src="../<?php echo $x["hinhanh"]; ?>" alt="<?php echo $x["tenmathang"]; ?>" class="img-thumbnail me-3 shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
        <div>
            <h6 class="text-info mb-1 text-truncate" style="max-width: 200px;"><?php echo $x["tenmathang"]; ?></h6>
            <p class="text-danger fw-bold mb-0"><?php echo number_format($x["giaban"]); ?>đ</p>
        </div>
    </a>
<?php endforeach; ?>
</div>