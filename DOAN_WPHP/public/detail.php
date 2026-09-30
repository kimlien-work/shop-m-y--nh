<?php include("inc/top.php"); ?>
    
  <div class="row mt-4 mb-5">
    <div class="col-sm-9">      
      <h3 class="text-info"><?php echo $mhct["tenmathang"]; ?></h3>
      
      <div class="text-center mb-4 mt-3">
        <img class="img-fluid rounded shadow-sm border p-3" src="../<?php echo $mhct["hinhanh"]; ?>" style="max-height: 400px; object-fit: contain;" alt="<?php echo $mhct["tenmathang"]; ?>">
      </div>
      
      <div>
      <h4 class="text-primary">Giá bán: 
        <?php if ($mhct["giaban"] != $mhct["giagoc"]): ?>
            <span class="text-muted text-decoration-line-through fs-5"><?= number_format($mhct["giagoc"]) ?>đ</span>
        <?php endif; ?>
        <span class="text-danger fw-bold"><?php echo number_format($mhct["giaban"]); ?> đ</span>
      </h4>
      <form method="post" action="index.php" class="form-inline">
        <input type="hidden" name="id" value="<?php echo $mhct["id"]; ?>">
        <div class="row align-items-center mt-4">
          <div class="col-auto">
            <div class="input-group">
                <span class="input-group-text">Số lượng</span>
                <input type="number" class="form-control text-center" name="soluong" value="1" min="1" max="<?php echo $mhct["soluongton"]; ?>" style="width: 80px;">
            </div>
          </div>
          <div class="col-12 mt-3 d-flex gap-2">
            <button type="submit" name="action" value="chovaogio" class="btn btn-outline-info flex-fill py-2">
                <i class="bi bi-cart-plus"></i> Thêm vào giỏ
            </button>
            <button type="submit" name="action" value="muangay" class="btn btn-danger flex-fill fw-bold py-2 text-white">
                <i class="bi bi-lightning-charge"></i> Mua ngay
            </button>
          </div>
        </div>    
      </form>     
      </div>
    
      <div class="mt-5">
        <h4 class="text-info border-bottom pb-2">Mô tả sản phẩm</h4>
        <div class="pt-2">
            <p><?php echo nl2br($mhct["mota"]); ?></p>
        </div>
      </div>
    </div>
    
    <div class="col-sm-3"> 
      <h4 class="text-warning mb-3 fw-bold border-bottom pb-2">Cùng danh mục</h4>
      <div class="row row-cols-1 g-3">
      <?php
      foreach($mathang as $m):  
        if($m["id"] != $mhct["id"]){
      ?>
      <div class="col">
        <div class="card h-100 shadow-sm border position-relative">
            <?php if ($m["giaban"] != $m["giagoc"]){ ?>
            <div class="badge bg-danger text-white position-absolute" style="top: 0.5rem; right: 0.5rem; z-index: 2;">Giảm giá</div>
            <?php } ?>
            
            <a href="?action=detail&id=<?php echo $m["id"]; ?>" class="text-center p-2">
                <img class="img-fluid" src="../<?php echo $m["hinhanh"]; ?>" style="height: 120px; object-fit: contain;" alt="<?php echo $m["tenmathang"]; ?>" />
            </a>
            
            <div class="card-body p-2 text-center">
                <a class="text-decoration-none" href="?action=detail&id=<?php echo $m["id"]; ?>">
                  <h6 class="fw-bolder text-info" style="font-size: 0.9rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?php echo $m["tenmathang"]; ?></h6>
                </a>
                
                <?php if ($m["giaban"] != $m["giagoc"]){ ?>
                  <span class="text-muted text-decoration-line-through small"><?php echo number_format($m["giagoc"]); ?>đ</span>
                <?php } ?>
                <br>
                <span class="text-danger fw-bolder"><?php echo number_format($m["giaban"]); ?>đ</span>
            </div>
        </div>
      </div>
      <?php 
        }
      endforeach; 
      ?>
      </div>
    </div>    
  </div>
  
<?php include("inc/bottom.php"); ?>