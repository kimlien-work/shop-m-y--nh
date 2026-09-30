<?php
class DATABASE {
    private static $dsn = "mysql:host=localhost;dbname=camera_shop;port=3306"; 
    private static $username = "root";
    private static $password = "";
    private static $options = array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
    );    
    private static $db;
    
    private function __construct() {} 
    
    public static function connect() {
        if (!isset(self::$db)) {
            try {
                self::$db = new PDO(self::$dsn, self::$username, self::$password, self::$options);
            } catch (PDOException $e) {
                echo "<p>Lỗi kết nối CSDL: " . $e->getMessage() . "</p>";
                exit();
            }
        }
        return self::$db;
    }
    
    public static function close() {
        self::$db = null;
    }

    public static function execute_nonquery($sql, $option = array()) {
        self::connect();
        if (self::$db != null) {
            try {
                $cmd = self::$db->prepare($sql);
                if (count($option) > 0) {
                    for ($i = 0; $i < count($option); $i++) {
                        $cmd->bindValue($i + 1, $option[$i]);
                    }
                }
                $cmd->execute();
                return true; 
            } catch (PDOException $ex) {
                echo "<p>Lỗi thực thi truy vấn: " . $ex->getMessage() . "</p>";
                return false;
            }
        }
        return false;
    }

    public static function execute_query($sql, $option = array()) {
        self::connect();
        if (self::$db != null) {
            try {
                $cmd = self::$db->prepare($sql);
                if (count($option) > 0) {
                    for ($i = 0; $i < count($option); $i++) {
                        $cmd->bindValue($i + 1, $option[$i]);
                    }
                }
                $cmd->execute();
                $ketqua = $cmd->fetchAll(PDO::FETCH_ASSOC);
                return $ketqua;
            } catch (PDOException $ex) {
                echo "<p>Lỗi truy vấn dữ liệu: " . $ex->getMessage() . "</p>";
                return null;
            }
        }
        return null;
    }
}
?>