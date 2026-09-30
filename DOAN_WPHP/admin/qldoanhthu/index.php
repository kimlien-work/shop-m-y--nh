<?php 
session_start();
if(!isset($_SESSION["nguoidung"])) {
    header("Location: ../index.php");
    exit();
}
require("../../model/database.php");
require("../../model/donhang.php");

$dh = new DONHANG();
$action = $_REQUEST["action"] ?? "macdinh";

switch($action) {
    case "macdinh":
        $thongke = $dh->thongkedoanhthu();
        // Lấy 10 đơn hàng gần nhất để hiển thị thêm
        $donhang = $dh->laytatcadonhang(); 
        include("main.php");
        break;
}
?>