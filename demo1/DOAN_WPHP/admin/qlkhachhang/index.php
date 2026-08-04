<?php 
require("../ktnguoidung.php");
require("../../model/database.php");
require("../../model/khachhang.php");

$action = $_REQUEST["action"] ?? "xem";
$kh = new KHACHHANG();

switch($action){
    case "xem":
        $khachhang = $kh->laykhachhang();
        include("main.php");
        break;

    case "doitrangthai":
        if(isset($_GET["id"]) && isset($_GET["tt"])){
            $trangthaimoi = ($_GET["tt"] == 1) ? 0 : 1; // Đảo ngược trạng thái hiện tại
            $kh->doitrangthai($_GET["id"], $trangthaimoi);
        }
        header("Location: index.php"); // Quay về trang danh sách
        exit();

    default:
        $khachhang = $kh->laykhachhang();
        include("main.php");
        break;
}
?>