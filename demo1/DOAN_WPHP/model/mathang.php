<?php
class MATHANG {
    private $id, $tenmathang, $mota, $giagoc, $giaban, $soluongton, $danhmuc_id, $hinhanh, $luotxem, $luotmua;

    // Các hàm Setters
    public function setid($val) { $this->id = $val; }
    public function settenmathang($val) { $this->tenmathang = $val; }
    public function setmota($val) { $this->mota = $val; }
    public function setgiagoc($val) { $this->giagoc = $val; }
    public function setgiaban($val) { $this->giaban = $val; }
    public function setsoluongton($val) { $this->soluongton = $val; }
    public function setdanhmuc_id($val) { $this->danhmuc_id = $val; }
    public function sethinhanh($val) { $this->hinhanh = $val; }
    public function setluotxem($val) { $this->luotxem = $val; }
    public function setluotmua($val) { $this->luotmua = $val; }

    // Các hàm Getters
    public function getid() { return $this->id; }
    public function gettenmathang() { return $this->tenmathang; }
    public function getmota() { return $this->mota; }
    public function getgiagoc() { return $this->giagoc; }
    public function getgiaban() { return $this->giaban; }
    public function getsoluongton() { return $this->soluongton; }
    public function getdanhmuc_id() { return $this->danhmuc_id; }
    public function gethinhanh() { return $this->hinhanh; }
    public function getluotxem() { return $this->luotxem; }
    public function getluotmua() { return $this->luotmua; }

    // --- CÁC HÀM LẤY DỮ LIỆU CŨ CỦA BẠN (GIỮ NGUYÊN) ---
    public function laymathang() {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM mathang ORDER BY id DESC";
            $cmd = $dbcon->prepare($sql);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { echo "<p>Lỗi truy vấn: " . $e->getMessage() . "</p>"; exit(); }
    }

    public function laymathangbanchay($limit) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM mathang ORDER BY luotmua DESC LIMIT :limit";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":limit", $limit, PDO::PARAM_INT);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { echo "<p>Lỗi truy vấn: " . $e->getMessage() . "</p>"; exit(); }
    }

    public function laymathangxemnhieu() {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM mathang ORDER BY luotxem DESC LIMIT 10"; 
            $cmd = $dbcon->prepare($sql);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { echo "<p>Lỗi truy vấn: " . $e->getMessage() . "</p>"; exit(); }
    }

    public function laymathangtheodanhmuc($madm) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM mathang WHERE danhmuc_id = :madm ORDER BY id DESC";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":madm", $madm, PDO::PARAM_INT);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { echo "<p>Lỗi truy vấn: " . $e->getMessage() . "</p>"; exit(); }
    }

    public function laymathangtheoid($id) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM mathang WHERE id = :id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id, PDO::PARAM_INT);
            $cmd->execute();
            return $cmd->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { echo "<p>Lỗi truy vấn: " . $e->getMessage() . "</p>"; exit(); }
    }

    public function tangluotxem($id) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "UPDATE mathang SET luotxem = luotxem + 1 WHERE id = :id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id, PDO::PARAM_INT);
            $cmd->execute();
            return true;
        } catch(PDOException $e) { return false; }
    }

    // --- CÁC HÀM MỚI BỔ SUNG ĐỂ QUẢN TRỊ MẶT HÀNG ---
    
    // Thêm mặt hàng
    public function themmathang($mathang) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "INSERT INTO mathang(tenmathang, mota, giagoc, giaban, soluongton, danhmuc_id, hinhanh) 
                    VALUES(:tenmathang, :mota, :giagoc, :giaban, :soluongton, :danhmuc_id, :hinhanh)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tenmathang", $mathang->gettenmathang());
            $cmd->bindValue(":mota", $mathang->getmota());
            $cmd->bindValue(":giagoc", $mathang->getgiagoc());
            $cmd->bindValue(":giaban", $mathang->getgiaban());
            $cmd->bindValue(":soluongton", $mathang->getsoluongton());
            $cmd->bindValue(":danhmuc_id", $mathang->getdanhmuc_id());
            $cmd->bindValue(":hinhanh", $mathang->gethinhanh());
            $result = $cmd->execute();
            return $result;
        } catch(PDOException $e) { echo "<p>Lỗi truy vấn: " . $e->getMessage() . "</p>"; exit(); }
    }

    // Xóa mặt hàng
    public function xoamathang($mathang) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "DELETE FROM mathang WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $mathang->getid());
            $result = $cmd->execute();
            return $result;
        } catch(PDOException $e) { echo "<p>Lỗi truy vấn: " . $e->getMessage() . "</p>"; exit(); }
    }

    // Sửa mặt hàng
    public function suamathang($mathang) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "UPDATE mathang 
                    SET tenmathang=:tenmathang, mota=:mota, giagoc=:giagoc, giaban=:giaban, 
                        soluongton=:soluongton, danhmuc_id=:danhmuc_id, hinhanh=:hinhanh, 
                        luotxem=:luotxem, luotmua=:luotmua 
                    WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tenmathang", $mathang->gettenmathang());
            $cmd->bindValue(":mota", $mathang->getmota());
            $cmd->bindValue(":giagoc", $mathang->getgiagoc());
            $cmd->bindValue(":giaban", $mathang->getgiaban());
            $cmd->bindValue(":soluongton", $mathang->getsoluongton());
            $cmd->bindValue(":danhmuc_id", $mathang->getdanhmuc_id());
            $cmd->bindValue(":hinhanh", $mathang->gethinhanh());
            $cmd->bindValue(":luotxem", $mathang->getluotxem());
            $cmd->bindValue(":luotmua", $mathang->getluotmua());
            $cmd->bindValue(":id", $mathang->getid());
            $result = $cmd->execute();
            return $result;
        } catch(PDOException $e) { echo "<p>Lỗi truy vấn: " . $e->getMessage() . "</p>"; exit(); }
    }

    // Hàm lấy mặt hàng theo danh mục có hỗ trợ Sắp xếp (Lọc)
    public function laymathangtheodanhmuc_loc($madm, $sort = 'default') {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM mathang WHERE danhmuc_id = :madm";
            
            // Xử lý logic sắp xếp
            if ($sort == 'az') {
                $sql .= " ORDER BY tenmathang ASC";
            } elseif ($sort == 'za') {
                $sql .= " ORDER BY tenmathang DESC";
            } elseif ($sort == 'thapcao') {
                $sql .= " ORDER BY giaban ASC";
            } elseif ($sort == 'caothap') {
                $sql .= " ORDER BY giaban DESC";
            } else {
                $sql .= " ORDER BY id DESC"; // Mặc định hiển thị sản phẩm mới nhất
            }

            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":madm", $madm);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { return null; }
    }
}
?>