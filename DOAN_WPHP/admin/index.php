<?php
require("../model/database.php");
require("../model/nhanvien.php");

session_start();

$action = $_REQUEST["action"] ?? "macdinh";

switch($action){
    case "macdinh":
        if(isset($_SESSION["nguoidung"])) {
            // Nếu đã đăng nhập rồi thì cho vào trang bảng điều khiển hoặc quản lý mặt hàng
            header("Location: qlmathang/index.php");
            exit();
        } else {
            include("login.php"); // Hiển thị form đăng nhập
        }
        break;

    case "xulydangnhap":
        $tendangnhap = $_POST["txttendangnhap"];
        $matkhau = $_POST["txtmatkhau"];
        $nv = new NHANVIEN();
        
        if($nv->kiemtranghuoidung($tendangnhap, $matkhau)){
            // Đăng nhập thành công -> Lưu session
            $_SESSION["nguoidung"] = $nv->laythongtinnguoidung($tendangnhap);
            header("Location: qlmathang/index.php");
            exit();
        } else {
            // Đăng nhập thất bại
            $thongbao = "Tên đăng nhập, mật khẩu không đúng hoặc tài khoản đang bị khóa!";
            include("login.php");
        }
        break;

    case "dangxuat":
        // Xóa session và quay về trang đăng nhập
        unset($_SESSION["nguoidung"]);
        header("Location: index.php");
        exit();
}
?>