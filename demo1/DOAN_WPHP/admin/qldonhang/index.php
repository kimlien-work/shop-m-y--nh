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
        $donhang = $dh->laytatcadonhang();
        include("main.php");
        break;
        
    case "capnhat":
        if(isset($_GET["id"]) && isset($_GET["trangthai"])) {
            $dh->capnhattrangthai($_GET["id"], $_GET["trangthai"]);
        }
        header("Location: index.php");
        break;
}
?>