<?php 
require("../ktnguoidung.php");
require("../../model/database.php");
require("../../model/nhanvien.php");

$action = $_REQUEST["action"] ?? "xem";
$nv = new NHANVIEN();

switch($action){
    case "xem":
        $nhanvien = $nv->laynhanvien();
        include("main.php");
        break;

    case "them":
        $chucvu = $nv->laychucvu(); // Lấy chức vụ để đổ vào select
        include("addform.php");
        break;

    case "xulythem":
        $hinhanh = "user.png"; // Mặc định
        if(isset($_FILES["filehinhanh"]) && $_FILES["filehinhanh"]["name"] != ""){
            $hinhanh = basename($_FILES["filehinhanh"]["name"]);
            move_uploaded_file($_FILES["filehinhanh"]["tmp_name"], "../../images/users/" . $hinhanh);
        }
        
        $nv_moi = new NHANVIEN();
        $nv_moi->settendangnhap($_POST["txttendangnhap"]);
        $nv_moi->setten($_POST["txtten"]);
        $nv_moi->setchucvu_id($_POST["optchucvu"]);
        $nv_moi->setdien_thoai($_POST["txtdienthoai"]);
        $nv_moi->setemail($_POST["txtemail"]);
        $nv_moi->setmat_khau($_POST["txtmatkhau"]);
        $nv_moi->sethinhanh($hinhanh);
        $nv_moi->settrangthai(1); // Mặc định đang hoạt động
        
        $nv->themnhanvien($nv_moi);
        header("Location: index.php");
        exit();

    case "sua":
        if(isset($_GET["id"])){
            $n = $nv->laynhanvientheoid($_GET["id"]);
            $chucvu = $nv->laychucvu();
            include("updateform.php");
        }
        break;

    case "xulysua":
        $hinhanh = $_POST["txthinhcu"];
        if(isset($_FILES["filehinhanh"]) && $_FILES["filehinhanh"]["name"] != ""){
            $hinhanh = basename($_FILES["filehinhanh"]["name"]);
            move_uploaded_file($_FILES["filehinhanh"]["tmp_name"], "../../images/users/" . $hinhanh);
        }

        $nv_sua = new NHANVIEN();
        $nv_sua->setid($_POST["txtid"]);
        $nv_sua->setten($_POST["txtten"]);
        $nv_sua->setchucvu_id($_POST["optchucvu"]);
        $nv_sua->setdien_thoai($_POST["txtdienthoai"]);
        $nv_sua->setemail($_POST["txtemail"]);
        $nv_sua->setmat_khau($_POST["txtmatkhau"]); // Sẽ kiểm tra rỗng ở Model
        $nv_sua->sethinhanh($hinhanh);
        
        $nv->suanhanvien($nv_sua);
        header("Location: index.php");
        exit();

    case "xoa":
        if(isset($_GET["id"])) {
            // Kiểm tra: Nếu ID muốn xóa trùng với ID đang đăng nhập thì từ chối
            if($_GET["id"] == $_SESSION["nguoidung"]["id"]) {
                $thongbaoloi = "Bạn không thể tự xóa tài khoản của chính mình!";
            } else {
                $nv->xoanhanvien($_GET["id"]);
            }
        }
        $nhanvien = $nv->laynhanvien();
        include("main.php");
        break;

    case "doitrangthai":
        if(isset($_GET["id"]) && isset($_GET["tt"])){
            // Kiểm tra: Nếu ID muốn khóa trùng với ID đang đăng nhập thì chặn lại
            if($_GET["id"] == $_SESSION["nguoidung"]["id"]) {
                $thongbaoloi = "Bạn không thể tự khóa tài khoản của chính mình!";
            } else {
                $trangthaimoi = ($_GET["tt"] == 1) ? 0 : 1;
                $nv->doitrangthai($_GET["id"], $trangthaimoi);
            }
        }
        // Load lại danh sách thay vì header() để hiện được thông báo lỗi (nếu có)
        $nhanvien = $nv->laynhanvien();
        include("main.php");
        break;

    default:
        $nhanvien = $nv->laynhanvien();
        include("main.php");
        break;
}
?>