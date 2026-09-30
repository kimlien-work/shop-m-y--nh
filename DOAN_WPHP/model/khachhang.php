<?php
class KHACHHANG {
    public function laykhachhang() {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM khach_hang ORDER BY id DESC";
            $cmd = $dbcon->prepare($sql);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            echo "<p>Lỗi truy vấn: " . $e->getMessage() . "</p>";
            exit();
        }
    }

    public function laykhachhangtheoid($id) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM khach_hang WHERE id = :id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id, PDO::PARAM_INT);
            $cmd->execute();
            return $cmd->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            echo "<p>Lỗi truy vấn: " . $e->getMessage() . "</p>";
            exit();
        }
    }

    // Hàm đổi trạng thái (Khóa/Mở khóa)
    public function doitrangthai($id, $trangthai) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "UPDATE khach_hang SET trangthai=:trangthai WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":trangthai", $trangthai);
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        } catch(PDOException $e) {
            echo "<p>Lỗi truy vấn: " . $e->getMessage() . "</p>";
            return false;
        }
    }

    // Kiểm tra đăng nhập khách hàng (Bằng Tên đăng nhập, Email hoặc SĐT)
    public function kiemtrakhachhang($tendangnhap, $matkhau) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM khach_hang WHERE (tendangnhap=:tendangnhap OR email=:tendangnhap OR dien_thoai=:tendangnhap) AND mat_khau=:matkhau AND trangthai=1";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tendangnhap", $tendangnhap);
            $cmd->bindValue(":matkhau", md5($matkhau)); // Mã hóa MD5 theo CSDL
            $cmd->execute();
            $valid = ($cmd->rowCount() > 0);
            $cmd->closeCursor();
            return $valid;
        } catch(PDOException $e) { return false; }
    }

    // Lấy thông tin khách hàng sau khi đăng nhập
    public function laythongtinkhachhang($tendangnhap) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM khach_hang WHERE (tendangnhap=:tendangnhap OR email=:tendangnhap OR dien_thoai=:tendangnhap)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tendangnhap", $tendangnhap);
            $cmd->execute();
            return $cmd->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { return null; }
    }

    // Kiểm tra trùng lặp trước khi đăng ký
    public function kiemtratontai($tendangnhap, $dienthoai, $email) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM khach_hang WHERE tendangnhap=:tendangnhap OR dien_thoai=:dienthoai OR email=:email";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tendangnhap", $tendangnhap);
            $cmd->bindValue(":dienthoai", $dienthoai);
            $cmd->bindValue(":email", $email);
            $cmd->execute();
            return ($cmd->rowCount() > 0);
        } catch(PDOException $e) { return true; } // Mặc định trả về true nếu lỗi để chặn đăng ký
    }

    // Đăng ký khách hàng mới
    public function themkhachhang($tendangnhap, $matkhau, $ten, $dienthoai, $email) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "INSERT INTO khach_hang(tendangnhap, mat_khau, ten, dien_thoai, email, trangthai) 
                    VALUES(:tendangnhap, :matkhau, :ten, :dienthoai, :email, 1)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tendangnhap", $tendangnhap);
            $cmd->bindValue(":matkhau", md5($matkhau));
            $cmd->bindValue(":ten", $ten);
            $cmd->bindValue(":dienthoai", $dienthoai);
            $cmd->bindValue(":email", $email);
            return $cmd->execute();
        } catch(PDOException $e) { return false; }
    }

    public function capnhatthongtin($id, $ten, $dienthoai, $email, $diachi, $hinhanh) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "UPDATE khach_hang 
                    SET ten=:ten, dien_thoai=:dienthoai, email=:email, dia_chi=:diachi, hinhanh=:hinhanh 
                    WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":ten", $ten);
            $cmd->bindValue(":dienthoai", $dienthoai);
            $cmd->bindValue(":email", $email);
            $cmd->bindValue(":diachi", $diachi);
            $cmd->bindValue(":hinhanh", $hinhanh);
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    public function doimatkhau($id, $matkhaumoi) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "UPDATE khach_hang SET mat_khau=:matkhau WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":matkhau", md5($matkhaumoi)); // Mã hóa MD5 theo chuẩn của CSDL
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        } catch(PDOException $e) {
            return false;
        }
    }
}
?>