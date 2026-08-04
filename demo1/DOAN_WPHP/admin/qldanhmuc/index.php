<?php
require("../ktnguoidung.php");
require("../../model/database.php");
require("../../model/danhmuc.php");

$action = $_REQUEST["action"] ?? "xem";

$dm = new DANHMUC();
$idsua = 0; // Biến dùng để xác định danh mục nào đang được chọn để sửa

switch ($action) {
    case "xem":
        $danhmuc = $dm->laydanhmuc();
        include("main.php");
        break;

    case "them":
        $danhmucmoi = new DANHMUC();
        $danhmucmoi->settendanhmuc($_POST["txtten"]);
        $dm->themdanhmuc($danhmucmoi);
        $danhmuc = $dm->laydanhmuc();
        include("main.php");
        break;

    case "xoa":
        $danhmucxoa = new DANHMUC();
        $danhmucxoa->setid($_GET["id"]);
        $dm->xoadanhmuc($danhmucxoa);
        $danhmuc = $dm->laydanhmuc();
        include("main.php");
        break;

    case "sua":
        $idsua = $_GET["id"];
        $danhmuc = $dm->laydanhmuc();
        include("main.php");
        break;

    case "capnhat":
        $danhmucsua = new DANHMUC();
        $danhmucsua->setid($_POST["txtid"]);
        $danhmucsua->settendanhmuc($_POST["txtten"]);
        $dm->suadanhmuc($danhmucsua);
        $danhmuc = $dm->laydanhmuc();
        include("main.php");
        break;

    default:
        $danhmuc = $dm->laydanhmuc();
        include("main.php");
        break;
}
?>