</div> </section> <footer class="py-5 bg-info mt-5 shadow-lg">
            <div class="text-center mb-4">
                <a class="text-warning" href="#top">
                    <i class="bi bi-chevron-up shadow-sm" style="font-size: 2.5rem; font-weight: bold; color:white; background: rgba(0,0,0,0.1); border-radius: 50%; padding: 0 10px;"></i>
                </a>
            </div>
            
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-light mb-4 mb-md-0">
                        <a href="index.php" class="text-decoration-none text-white d-block mb-3">
                            <h4 class="fw-bold"><i class="bi bi-camera"></i> Camera Shop</h4>
                            <span class="fs-6 text-white-50">Thế giới nhiếp ảnh trong tầm tay</span>
                        </a>
                        <p class="mb-1"><i class="bi bi-geo-alt-fill me-2"></i> 18 Ung Văn Khiêm, P. Đông Xuyên, TP Long Xuyên</p>
                        <p class="mb-1"><i class="bi bi-telephone-fill me-2"></i> 076 3841190</p>
                        <p class="mb-0"><i class="bi bi-envelope-fill me-2"></i> contact@camerashop.com</p>
                    </div>
                    
                    <div class="col-md-3 text-muted mb-4 mb-md-0">
                        <h5 class="text-white mb-3">DANH MỤC</h5>                        
                        <div class="list-group list-group-flush">
                            <?php foreach ($danhmuc as $d): ?>
                                <a class="list-group-item list-group-item-action bg-transparent text-light border-0 px-0 py-1" href="?action=group&id=<?php echo $d["id"]; ?>">
                                    <i class="bi bi-caret-right-fill text-warning" style="font-size: 0.8rem;"></i> <?php echo $d["tendanhmuc"]; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="col-md-3 text-muted">
                        <h5 class="text-white mb-3">HỖ TRỢ</h5>
                        <div class="list-group list-group-flush">
                            <a href="#" class="list-group-item list-group-item-action bg-transparent text-light border-0 px-0 py-1">
                                <i class="bi bi-caret-right-fill text-warning" style="font-size: 0.8rem;"></i> Hướng dẫn mua hàng
                            </a>
                            <a href="#" class="list-group-item list-group-item-action bg-transparent text-light border-0 px-0 py-1">
                                <i class="bi bi-caret-right-fill text-warning" style="font-size: 0.8rem;"></i> Chính sách bảo hành
                            </a>
                            <a href="#" class="list-group-item list-group-item-action bg-transparent text-light border-0 px-0 py-1">
                                <i class="bi bi-caret-right-fill text-warning" style="font-size: 0.8rem;"></i> Liên hệ
                            </a>
                        </div>
                    </div>
                </div>
                
                <hr class="text-white my-4 border-2 opacity-25">
                
                <p class="m-0 text-center text-warning fw-bolder">Copyright &copy; Camera Shop <?php echo date('Y'); ?>. All Rights Reserved.</p>
            </div>
        </footer>

    </body>
</html>
