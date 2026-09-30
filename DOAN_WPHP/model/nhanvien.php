<?php
class NHANVIEN {
    private $id, $tendangnhap, $ten, $chucvu_id, $dien_thoai, $email, $mat_khau, $hinhanh, $trangthai;

    // Getters / Setters
    public function setid($val) { $this->id = $val; }
    public function settendangnhap($val) { $this->tendangnhap = $val; }
    public function setten($val) { $this->ten = $val; }
    public function setchucvu_id($val) { $this->chucvu_id = $val; }
    public function setdien_thoai($val) { $this->dien_thoai = $val; }
    public function setemail($val) { $this->email = $val; }
    public function setmat_khau($val) { $this->mat_khau = $val; }
    public function sethinhanh($val) { $this->hinhanh = $val; }
    public function settrangthai($val) { $this->trangthai = $val; }

    public function getid() { return $this->id; }
    public function gettendangnhap() { return $this->tendangnhap; }
    public function getten() { return $this->ten; }
    public function getchucvu_id() { return $this->chucvu_id; }
    public function getdien_thoai() { return $this->dien_thoai; }
    public function getemail() { return $this->email; }
    public function getmat_khau() { return $this->mat_khau; }
    public function gethinhanh() { return $this->hinhanh; }
    public function gettrangthai() { return $this->trangthai; }

    // Đọc danh sách nhân viên
    public function laynhanvien() {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT n.*, c.ten AS ten_chuc_vu FROM nhan_vien n JOIN chuc_vu c ON n.chucvu_id = c.id ORDER BY n.id DESC";
            $cmd = $dbcon->prepare($sql);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { echo "<p>Lỗi: " . $e->getMessage() . "</p>"; exit(); }
    }

    public function laynhanvientheoid($id) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM nhan_vien WHERE id = :id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id, PDO::PARAM_INT);
            $cmd->execute();
            return $cmd->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { echo "<p>Lỗi: " . $e->getMessage() . "</p>"; exit(); }
    }

    // Lấy danh sách chức vụ (để load lên dropdown form thêm/sửa)
    public function laychucvu() {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM chuc_vu";
            $cmd = $dbcon->prepare($sql);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { echo "<p>Lỗi: " . $e->getMessage() . "</p>"; exit(); }
    }

    // Thêm nhân viên
    public function themnhanvien($nv) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "INSERT INTO nhan_vien(tendangnhap, ten, chucvu_id, dien_thoai, email, mat_khau, hinhanh, trangthai) 
                    VALUES(:tendangnhap, :ten, :chucvu_id, :dien_thoai, :email, :mat_khau, :hinhanh, :trangthai)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tendangnhap", $nv->gettendangnhap());
            $cmd->bindValue(":ten", $nv->getten());
            $cmd->bindValue(":chucvu_id", $nv->getchucvu_id());
            $cmd->bindValue(":dien_thoai", $nv->getdien_thoai());
            $cmd->bindValue(":email", $nv->getemail());
            $cmd->bindValue(":mat_khau", md5($nv->getmat_khau())); // Mã hóa MD5 như trong SQL của bạn
            $cmd->bindValue(":hinhanh", $nv->gethinhanh());
            $cmd->bindValue(":trangthai", $nv->gettrangthai());
            return $cmd->execute();
        } catch(PDOException $e) { echo "<p>Lỗi: " . $e->getMessage() . "</p>"; exit(); }
    }

    // Sửa nhân viên (Không sửa mật khẩu nếu không nhập mới)
    public function suanhanvien($nv) {
        $dbcon = DATABASE::connect();
        try {
            if($nv->getmat_khau() != "") {
                $sql = "UPDATE nhan_vien SET ten=:ten, chucvu_id=:chucvu_id, dien_thoai=:dien_thoai, email=:email, mat_khau=:mat_khau, hinhanh=:hinhanh WHERE id=:id";
            } else {
                $sql = "UPDATE nhan_vien SET ten=:ten, chucvu_id=:chucvu_id, dien_thoai=:dien_thoai, email=:email, hinhanh=:hinhanh WHERE id=:id";
            }
            
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":ten", $nv->getten());
            $cmd->bindValue(":chucvu_id", $nv->getchucvu_id());
            $cmd->bindValue(":dien_thoai", $nv->getdien_thoai());
            $cmd->bindValue(":email", $nv->getemail());
            $cmd->bindValue(":hinhanh", $nv->gethinhanh());
            $cmd->bindValue(":id", $nv->getid());
            
            if($nv->getmat_khau() != "") {
                $cmd->bindValue(":mat_khau", md5($nv->getmat_khau()));
            }
            return $cmd->execute();
        } catch(PDOException $e) { echo "<p>Lỗi: " . $e->getMessage() . "</p>"; exit(); }
    }

    // Xóa nhân viên
    public function xoanhanvien($id) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "DELETE FROM nhan_vien WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        } catch(PDOException $e) { echo "<p>Lỗi: " . $e->getMessage() . "</p>"; exit(); }
    }

    // Khóa / Mở khóa tài khoản
    public function doitrangthai($id, $trangthai) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "UPDATE nhan_vien SET trangthai=:trangthai WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":trangthai", $trangthai);
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        } catch(PDOException $e) { echo "<p>Lỗi: " . $e->getMessage() . "</p>"; exit(); }
    }

    // Kiểm tra đăng nhập
    public function kiemtranghuoidung($tendangnhap, $matkhau) {
        $dbcon = DATABASE::connect();
        try {
            // Kiểm tra luôn tài khoản phải có trạng thái = 1 (Đang hoạt động)
            $sql = "SELECT * FROM nhan_vien WHERE tendangnhap=:tendangnhap AND mat_khau=:matkhau AND trangthai=1";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tendangnhap", $tendangnhap);
            $cmd->bindValue(":matkhau", md5($matkhau)); // Mã hóa MD5 mật khẩu nhập vào
            $cmd->execute();
            $valid = ($cmd->rowCount() == 1);
            $cmd->closeCursor();
            return $valid;
        } catch(PDOException $e) { return false; }
    }

    // Lấy thông tin người dùng sau khi đăng nhập thành công
    public function laythongtinnguoidung($tendangnhap) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM nhan_vien WHERE tendangnhap=:tendangnhap";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tendangnhap", $tendangnhap);
            $cmd->execute();
            return $cmd->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { return null; }
    }

    // --- CÁC HÀM XỬ LÝ HỒ SƠ ADMIN ---

    // Cập nhật hồ sơ (không đổi mật khẩu ở đây)
    public function capnhathoso($id, $hoten, $dienthoai, $email, $hinhanh) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "UPDATE nhan_vien SET hoten=:hoten, dienthoai=:dienthoai, email=:email, hinhanh=:hinhanh WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":hoten", $hoten);
            $cmd->bindValue(":dienthoai", $dienthoai);
            $cmd->bindValue(":email", $email);
            $cmd->bindValue(":hinhanh", $hinhanh);
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        } catch(PDOException $e) { return false; }
    }

    // Đổi mật khẩu mới
    public function doimatkhau($id, $matkhaumoi) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "UPDATE nhan_vien SET matkhau=:matkhau WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":matkhau", md5($matkhaumoi)); // Hoặc sha1 tùy cách bạn mã hóa ở hàm Đăng ký/Đăng nhập
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        } catch(PDOException $e) { return false; }
    }
}
?>