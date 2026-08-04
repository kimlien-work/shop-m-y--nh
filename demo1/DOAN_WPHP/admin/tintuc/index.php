<?php 
session_start(); // QUAN TRỌNG: Phải có dòng này để hệ thống nhận diện đăng nhập

// Kiểm tra đúng biến session của hệ thống bạn
if(!isset($_SESSION["nguoidung"])) {
    header("Location: ../index.php"); 
    exit();
}

require("../../model/database.php");
require("../../model/tintuc.php");

$tt = new TINTUC();

$action = $_REQUEST["action"] ?? "macdinh";

switch($action) {
    case "macdinh":
        $tintuc = $tt->laytintuc();
        include("main.php");
        break;

    case "them":
        include("add.php");
        break;

    case "xulythem":
        $tieude = $_POST["txttieude"];
        $tomtat = $_POST["txttomtat"];
        $noidung = $_POST["txtnoidung"];
        $hinhanh = "default.png";

        if(isset($_FILES["filehinhanh"]) && $_FILES["filehinhanh"]["name"] != ""){
            $hinhanh = basename($_FILES["filehinhanh"]["name"]);
            $duongdan = "../../images/tintuc/" . $hinhanh;
            move_uploaded_file($_FILES["filehinhanh"]["tmp_name"], $duongdan);
        }

        $tt->themtintuc($tieude, $tomtat, $noidung, $hinhanh);
        $tintuc = $tt->laytintuc();
        include("main.php");
        break;

    case "sua":
        if(isset($_GET["id"])) {
            $baiviet = $tt->laytintuctheoid($_GET["id"]);
            include("update.php");
        }
        break;

    case "xulysua":
        $id = $_POST["txtid"];
        $tieude = $_POST["txttieude"];
        $tomtat = $_POST["txttomtat"];
        $noidung = $_POST["txtnoidung"];
        $hinhanh = $_POST["txthinhcu"];

        if(isset($_FILES["filehinhanh"]) && $_FILES["filehinhanh"]["name"] != ""){
            $hinhanh = basename($_FILES["filehinhanh"]["name"]);
            $duongdan = "../../images/tintuc/" . $hinhanh;
            move_uploaded_file($_FILES["filehinhanh"]["tmp_name"], $duongdan);
        }

        $tt->suatintuc($id, $tieude, $tomtat, $noidung, $hinhanh);
        $tintuc = $tt->laytintuc();
        include("main.php");
        break;

    case "xoa":
        if(isset($_GET["id"])) {
            $tt->xoatintuc($_GET["id"]);
        }
        $tintuc = $tt->laytintuc();
        include("main.php");
        break;
}
?>