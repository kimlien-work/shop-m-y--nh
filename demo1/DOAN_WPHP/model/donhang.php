<?php
class DONHANG {
    // Cập nhật SĐT và Địa chỉ mặc định cho khách hàng
    public function capnhatkhachhang($id, $dienthoai, $diachi) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "UPDATE khach_hang SET dien_thoai=:dienthoai, dia_chi=:diachi WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":dienthoai", $dienthoai);
            $cmd->bindValue(":diachi", $diachi);
            $cmd->bindValue(":id", $id);
            $cmd->execute();
        } catch(PDOException $e) {}
    }

    // Thêm địa chỉ giao hàng vào bảng diachi (trả về id địa chỉ)
    public function themdiachi($khach_hang_id, $diachi) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "INSERT INTO diachi(khach_hang_id, diachi, macdinh) VALUES(:khach_hang_id, :diachi, 1)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":khach_hang_id", $khach_hang_id);
            $cmd->bindValue(":diachi", $diachi);
            $cmd->execute();
            return $dbcon->lastInsertId();
        } catch(PDOException $e) { return null; }
    }

    // Thêm đơn hàng mới (trả về id đơn hàng)
    public function themdonhang($khach_hang_id, $diachi_id, $tongtien, $ghichu) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "INSERT INTO donhang(khach_hang_id, diachi_id, tongtien, ghichu) VALUES(:khach_hang_id, :diachi_id, :tongtien, :ghichu)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":khach_hang_id", $khach_hang_id);
            $cmd->bindValue(":diachi_id", $diachi_id);
            $cmd->bindValue(":tongtien", $tongtien);
            $cmd->bindValue(":ghichu", $ghichu);
            $cmd->execute();
            return $dbcon->lastInsertId();
        } catch(PDOException $e) { return null; }
    }

    // Thêm chi tiết đơn hàng và trừ tồn kho
    public function themchitiet($donhang_id, $mathang_id, $dongia, $soluong, $thanhtien) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "INSERT INTO donhangct(donhang_id, mathang_id, dongia, soluong, thanhtien) VALUES(:donhang_id, :mathang_id, :dongia, :soluong, :thanhtien)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":donhang_id", $donhang_id);
            $cmd->bindValue(":mathang_id", $mathang_id);
            $cmd->bindValue(":dongia", $dongia);
            $cmd->bindValue(":soluong", $soluong);
            $cmd->bindValue(":thanhtien", $thanhtien);
            $cmd->execute();

            $sql_update = "UPDATE mathang SET soluongton = soluongton - :soluong WHERE id = :mathang_id";
            $cmd_update = $dbcon->prepare($sql_update);
            $cmd_update->bindValue(":soluong", $soluong);
            $cmd_update->bindValue(":mathang_id", $mathang_id);
            $cmd_update->execute();

            return true;
        } catch(PDOException $e) { return false; }
    }

    // Lấy danh sách đơn hàng của 1 khách hàng
    public function laydonhangtheokhachhang($khach_hang_id) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM donhang WHERE khach_hang_id = :khach_hang_id ORDER BY ngay DESC";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":khach_hang_id", $khach_hang_id);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { return null; }
    }

    // Lấy thông tin 1 đơn hàng theo ID
    public function laydonhangtheoid($id) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT d.*, dc.diachi 
                    FROM donhang d 
                    LEFT JOIN diachi dc ON d.diachi_id = dc.id 
                    WHERE d.id = :id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id);
            $cmd->execute();
            return $cmd->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { return null; }
    }

    // Lấy chi tiết các mặt hàng trong 1 đơn hàng
    public function laychitietdonhang($donhang_id) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT ct.*, m.tenmathang, m.hinhanh 
                    FROM donhangct ct 
                    JOIN mathang m ON ct.mathang_id = m.id 
                    WHERE ct.donhang_id = :donhang_id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":donhang_id", $donhang_id);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { return null; }
    }

    // --- CÁC HÀM DÀNH CHO ADMIN ---

    // Lấy tất cả đơn hàng (Kèm tên khách hàng)
    public function laytatcadonhang() {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT d.*, k.ten as tenkhachhang, k.dien_thoai 
                    FROM donhang d 
                    JOIN khach_hang k ON d.khach_hang_id = k.id 
                    ORDER BY d.ngay DESC";
            $cmd = $dbcon->prepare($sql);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { return null; }
    }

    // Cập nhật trạng thái đơn hàng
    public function capnhattrangthai($id, $trangthai) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "UPDATE donhang SET trangthai=:trangthai WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":trangthai", $trangthai);
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        } catch(PDOException $e) { return false; }
    }

    // Thống kê doanh thu (Chỉ tính đơn đã Hoàn tất - Trạng thái = 2)
    public function thongkedoanhthu() {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT COUNT(id) as sodonhang, SUM(tongtien) as tongdoanhthu 
                    FROM donhang WHERE trangthai = 2";
            $cmd = $dbcon->prepare($sql);
            $cmd->execute();
            return $cmd->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { return null; }
    }
}
?>