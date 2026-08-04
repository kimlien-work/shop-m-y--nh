<?php
class DANHMUC {
    private $id;
    private $tendanhmuc;

    public function getid() { return $this->id; }
    public function setid($value) { $this->id = $value; }
    public function gettendanhmuc() { return $this->tendanhmuc; }
    public function settendanhmuc($value) { $this->tendanhmuc = $value; }

    public function laydanhmuc() {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM danhmuc";
            $cmd = $dbcon->prepare($sql);
            $cmd->execute();
            $result = $cmd->fetchAll(PDO::FETCH_ASSOC); 
            return $result;
        } catch(PDOException $e) {
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function laydanhmuctheoid($id) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "SELECT * FROM danhmuc WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $id, PDO::PARAM_INT); 
            $cmd->execute();
            $result = $cmd->fetch(PDO::FETCH_ASSOC);            
            return $result;
        } catch(PDOException $e) {
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function themdanhmuc($danhmuc) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "INSERT INTO danhmuc(tendanhmuc) VALUES(:tendanhmuc)";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tendanhmuc", $danhmuc->gettendanhmuc(), PDO::PARAM_STR);
            $result = $cmd->execute();
            return $result;
        } catch(PDOException $e) {
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function xoadanhmuc($danhmuc) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "DELETE FROM danhmuc WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":id", $danhmuc->getid(), PDO::PARAM_INT);
            $result = $cmd->execute();
            return $result;
        } catch(PDOException $e) {
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }

    public function suadanhmuc($danhmuc) {
        $dbcon = DATABASE::connect();
        try {
            $sql = "UPDATE danhmuc SET tendanhmuc=:tendanhmuc WHERE id=:id";
            $cmd = $dbcon->prepare($sql);
            $cmd->bindValue(":tendanhmuc", $danhmuc->gettendanhmuc(), PDO::PARAM_STR);
            $cmd->bindValue(":id", $danhmuc->getid(), PDO::PARAM_INT);
            $result = $cmd->execute();
            return $result;
        } catch(PDOException $e) {
            $error_message = $e->getMessage();
            echo "<p>Lỗi truy vấn: $error_message</p>";
            exit();
        }
    }
}
?>