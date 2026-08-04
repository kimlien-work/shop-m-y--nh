<?php
class TINTUC {
    // Lấy tất cả tin tức đang hiển thị (trangthai = 1)
    public function laytintuc() {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM tin_tuc WHERE trangthai = 1 ORDER BY ngay_dang DESC";
            $cmd = $dbcon->prepare($sql);
            $cmd->execute();
            return $cmd->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            echo "<p>Lỗi: " . $e->getMessage() . "</p>";
            exit();
        }
    }

    // Lấy chi tiết 1 bài viết theo ID
    public function laytintuctheoid($id) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM tin_tuc WHERE id = :id AND trangthai = 1";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id, PDO::PARAM_INT);
            $cmd->execute();
            return $cmd->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            echo "<p>Lỗi: " . $e->getMessage() . "</p>";
            exit();
        }
    }

    // Tăng lượt xem bài viết
    public function tangluotxem($id) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "UPDATE tin_tuc SET luotxem = luotxem + 1 WHERE id = :id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id, PDO::PARAM_INT);
            $cmd->execute();
            return true;
        } catch(PDOException $e) {
            return false;
        }
    }

    public function themtintuc($tieude, $tomtat, $noidung, $hinhanh) {
        $dbcon = DATABASE::connect();
        try {
            // Ngaydang tự động lấy thời gian hiện tại, luotxem mặc định là 0
            $sql = "INSERT INTO tin_tuc(tieude, tomtat, noidung, hinhanh, ngaydang, luotxem) 
                    VALUES(:tieude, :tomtat, :noidung, :hinhanh, NOW(), 0)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tieude", $tieude);
            $cmd->bindValue(":tomtat", $tomtat);
            $cmd->bindValue(":noidung", $noidung);
            $cmd->bindValue(":hinhanh", $hinhanh);
            return $cmd->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    // Sửa bài viết
    public function suatintuc($id, $tieude, $tomtat, $noidung, $hinhanh) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "UPDATE tin_tuc SET tieude=:tieude, tomtat=:tomtat, noidung=:noidung, hinhanh=:hinhanh WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tieude", $tieude);
            $cmd->bindValue(":tomtat", $tomtat);
            $cmd->bindValue(":noidung", $noidung);
            $cmd->bindValue(":hinhanh", $hinhanh);
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    // Xóa bài viết
    public function xoatintuc($id) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "DELETE FROM tin_tuc WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id);
            return $cmd->execute();
        } catch(PDOException $e) {
            return false;
        }
    }
}
?>