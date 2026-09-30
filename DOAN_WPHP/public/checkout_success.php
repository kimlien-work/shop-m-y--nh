<?php include("inc/top.php"); ?>

<div class="container mt-5 mb-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0 p-5">
                <i class="bi bi-check-circle-fill text-success mb-3" style="font-size: 5rem;"></i>
                <h2 class="text-success fw-bold mb-3">ĐẶT HÀNG THÀNH CÔNG!</h2>
                <p class="fs-5">Cảm ơn bạn đã mua sắm tại <strong>Camera Shop</strong>.</p>
                <p class="text-muted">
                    Đơn hàng của bạn đang được xử lý. Chúng tôi sẽ sớm liên hệ theo số điện thoại 
                    <strong class="text-dark"><?= $_POST["txtdienthoai"] ?></strong> để xác nhận và giao hàng.
                </p>
                
                <div class="mt-4">
                    <a href="index.php" class="btn btn-info text-white fw-bold px-4 py-2 me-2">
                        <i class="bi bi-house-door"></i> Về trang chủ
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>