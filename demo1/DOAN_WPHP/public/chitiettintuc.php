<?php include("inc/top.php"); ?>

<div class="container mb-5 mt-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-info">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="index.php?action=tintuc" class="text-decoration-none text-info">Tin tức</a></li>
            <li class="breadcrumb-item active" aria-current="page">Chi tiết</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-10 mx-auto">
            <h2 class="fw-bold text-cyan mb-3"><?= $baiviet['tieude'] ?></h2>
            
            <div class="d-flex flex-wrap gap-3 mb-4 pb-3 border-bottom text-muted small">
                <span><i class="bi bi-calendar3"></i> <?= (isset($baiviet['ngaydang']) && $baiviet['ngaydang'] != "") ? date("d/m/Y H:i", strtotime($baiviet['ngaydang'])) : 'Đang cập nhật' ?></span>
                <span><i class="bi bi-eye"></i> <?= $baiviet['luotxem'] ?? 0 ?> lượt xem</span>
            </div>

            <div class="fw-bold text-secondary mb-4 fst-italic fs-5 border-start border-4 border-info ps-3 bg-light py-2">
                <?= $baiviet['tomtat'] ?>
            </div>

            <div class="noidung-baiviet lh-lg mt-4">
                <?= $baiviet['noidung'] ?>
            </div>
            
            <div class="mt-5 border-top pt-3 text-end">
                <a href="index.php?action=tintuc" class="btn btn-outline-info">
                    <i class="bi bi-arrow-left"></i> Quay lại danh sách tin
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .text-cyan { color: #00b4d8; }
    /* Đảm bảo ảnh trong bài viết khi dùng CKEditor không bị tràn ra ngoài màn hình */
    .noidung-baiviet img { 
        max-width: 100%; 
        height: auto; 
        border-radius: 8px; 
        margin: 15px 0; 
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
</style>

<?php include("inc/bottom.php"); ?>