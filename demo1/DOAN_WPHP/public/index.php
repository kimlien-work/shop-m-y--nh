<?php 
session_start();

require("../model/database.php");
require("../model/danhmuc.php");
require("../model/mathang.php");
require("../model/khachhang.php");
require("../model/donhang.php");
require("../model/tintuc.php"); // Đã khôi phục Model Tin tức

$dm = new DANHMUC();
$danhmuc = $dm->laydanhmuc();
$mh = new MATHANG();
$mathangxemnhieu = $mh->laymathangxemnhieu();

$action = $_REQUEST["action"] ?? "home"; 

switch($action){
    case "home":    
        $mathang = $mh->laymathang();   
        $mathangbanchay = $mh->laymathangbanchay(10);  
        $mathangxemnhieu = $mh->laymathangxemnhieu(); 
        include("main.php");
        break;

    case "group": 
        if(isset($_GET["id"])){
            $madm = $_GET["id"];
            $dmuc = $dm->laydanhmuctheoid($madm);
            if($dmuc) {
                $tendm  = $dmuc["tendanhmuc"];   
                $sort = isset($_GET["sort"]) ? $_GET["sort"] : 'default';
                $mathang = $mh->laymathangtheodanhmuc_loc($madm, $sort);
                include("group.php");
            } else {
                $mathang = $mh->laymathang();
                include("main.php");
            }
        } else {
            $mathang = $mh->laymathang();
            include("main.php");
        }
        break;

    case "detail": 
        if(isset($_GET["id"])){
            $mahang = $_GET["id"];
            $mhct = $mh->laymathangtheoid($mahang);
            if($mhct) {
                $mh->tangluotxem($mahang);
                $madm = $mhct["danhmuc_id"];
                $mathang = $mh->laymathangtheodanhmuc($madm);
                include("detail.php");
            } else {
                $mathang = $mh->laymathang();
                include("main.php");
            }
        } else {
            $mathang = $mh->laymathang();
            include("main.php");
        }
        break;

    // --- ĐĂNG NHẬP / ĐĂNG KÝ ---
    case "dangnhap":
        include("login.php");
        break;

    case "xulydangnhap":
        $kh = new KHACHHANG();
        $tendangnhap = $_POST["txttendangnhap"];
        $matkhau = $_POST["txtmatkhau"];
        if($kh->kiemtrakhachhang($tendangnhap, $matkhau)) {
            $_SESSION["khachhang"] = $kh->laythongtinkhachhang($tendangnhap);
            header("Location: index.php");
            exit();
        } else {
            $thongbao = "Tài khoản hoặc mật khẩu không đúng!";
            include("login.php");
        }
        break;

    case "dangky":
        include("register.php");
        break;

    case "xulydangky":
        $kh = new KHACHHANG();
        if($kh->kiemtratontai($_POST["txttendangnhap"], $_POST["txtdienthoai"], $_POST["txtemail"])) {
            $thongbao = "Tên đăng nhập, Email hoặc SĐT đã tồn tại!";
            include("register.php");
        } else {
            $kh->themkhachhang($_POST["txttendangnhap"], $_POST["txtmatkhau"], $_POST["txtten"], $_POST["txtdienthoai"], $_POST["txtemail"]);
            $thongbaotot = "Đăng ký thành công! Vui lòng đăng nhập.";
            include("login.php");
        }
        break;

    case "dangxuat":
        unset($_SESSION["khachhang"]);
        header("Location: index.php");
        exit();

    // --- GIỎ HÀNG & MUA NGAY ---
    case "chovaogio":
        $id = $_REQUEST["id"];
        $soluong = $_REQUEST["soluong"] ?? 1;
        if(!isset($_SESSION["giohang"])) $_SESSION["giohang"] = array();
        if(isset($_SESSION["giohang"][$id])) {
            $_SESSION["giohang"][$id] += $soluong;
        } else {
            $_SESSION["giohang"][$id] = $soluong;
        }
        $url_cu = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
        header("Location: " . $url_cu); 
        exit();
        
    case "muangay":
        $id = $_REQUEST["id"];
        $soluong = $_REQUEST["soluong"] ?? 1;
        if(!isset($_SESSION["giohang"])) $_SESSION["giohang"] = array();
        if(isset($_SESSION["giohang"][$id])) {
            $_SESSION["giohang"][$id] += $soluong;
        } else {
            $_SESSION["giohang"][$id] = $soluong;
        }
        header("Location: index.php?action=thanhtoan");
        exit();

    case "xemgio":
        include("cart.php");
        break;

    case "xoagiohang":
        if(isset($_GET["id"])) unset($_SESSION["giohang"][$_GET["id"]]);
        else unset($_SESSION["giohang"]);
        include("cart.php");
        break;

    case "capnhatgio":
        if(isset($_POST["soluong"])) {
            foreach($_POST["soluong"] as $id => $sl) {
                if($sl <= 0) unset($_SESSION["giohang"][$id]);
                else $_SESSION["giohang"][$id] = $sl;
            }
        }
        include("cart.php");
        break;

    // --- THANH TOÁN ---
    case "thanhtoan":
        if(!isset($_SESSION["giohang"]) || count($_SESSION["giohang"]) == 0) {
            header("Location: index.php"); exit();
        }
        if(!isset($_SESSION["khachhang"])) {
            echo "<script>alert('Vui lòng đăng nhập!'); window.location='index.php?action=dangnhap';</script>"; exit();
        }
        $khachhang = $_SESSION["khachhang"];
        include("checkout.php");
        break;

    case "xulythanhtoan":
        $khach_hang_id = $_SESSION["khachhang"]["id"];
        $dienthoai = $_POST["txtdienthoai"];
        $diachi = $_POST["txtdiachi"];
        $ghichu = $_POST["txtghichu"] . " | COD";
        $dh = new DONHANG();
        $dh->capnhatkhachhang($khach_hang_id, $dienthoai, $diachi);
        $diachi_id = $dh->themdiachi($khach_hang_id, $diachi);
        
        $tongtien = 0;
        foreach($_SESSION["giohang"] as $id => $sl) {
            $m = $mh->laymathangtheoid($id);
            $tongtien += $m["giaban"] * $sl;
        }
        $donhang_id = $dh->themdonhang($khach_hang_id, $diachi_id, $tongtien, $ghichu);
        if($donhang_id) {
            foreach($_SESSION["giohang"] as $id => $sl) {
                $m = $mh->laymathangtheoid($id);
                $dh->themchitiet($donhang_id, $id, $m["giaban"], $sl, $m["giaban"] * $sl);
            }
            unset($_SESSION["giohang"]);
            $kh = new KHACHHANG();
            $_SESSION["khachhang"] = $kh->laykhachhangtheoid($khach_hang_id);
            include("checkout_success.php");
        }
        break;

    // --- HỒ SƠ & MẬT KHẨU ---
    case "profile":
        if(!isset($_SESSION["khachhang"])) { header("Location: index.php"); exit(); }
        $kh = new KHACHHANG();
        $khachhang = $kh->laykhachhangtheoid($_SESSION["khachhang"]["id"]);
        include("profile.php");
        break;

    case "doimatkhau":
        if(!isset($_SESSION["khachhang"])) { header("Location: index.php"); exit(); }
        include("changepassword.php");
        break;

    // --- LỊCH SỬ ĐƠN HÀNG ---
    case "myorders":
        if(!isset($_SESSION["khachhang"])) {
            header("Location: index.php?action=dangnhap");
            exit();
        }
        $dh = new DONHANG();
        $donhang = $dh->laydonhangtheokhachhang($_SESSION["khachhang"]["id"]);
        include("myorders.php");
        break;

    case "orderdetail":
        if(!isset($_SESSION["khachhang"]) || !isset($_GET["id"])) {
            header("Location: index.php"); exit();
        }
        $dh = new DONHANG();
        $donhang = $dh->laydonhangtheoid($_GET["id"]);
        if($donhang["khach_hang_id"] != $_SESSION["khachhang"]["id"]) {
            header("Location: index.php?action=myorders"); exit();
        }
        $chitiet = $dh->laychitietdonhang($_GET["id"]);
        include("orderdetail.php");
        break;
        
    // --- CHỨC NĂNG TIN TỨC (ĐÃ KHÔI PHỤC) ---
    case "tintuc":
        $tt = new TINTUC();
        $tintuc = $tt->laytintuc();
        include("tintuc.php");
        break;

    case "chitiettintuc":
        if(isset($_GET["id"])) {
            $id = $_GET["id"];
            $tt = new TINTUC();
            $tt->tangluotxem($id); 
            $baiviet = $tt->laytintuctheoid($id);
            if($baiviet) {
                include("chitiettintuc.php");
            } else {
                header("Location: index.php?action=tintuc");
            }
        } else {
            header("Location: index.php?action=tintuc");
        }
        break;

    default:
        $mathang = $mh->laymathang();
        $mathangbanchay = $mh->laymathangbanchay(10); 
        include("main.php");
        break;
}
?>