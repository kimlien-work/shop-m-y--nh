<?php 
session_start();
if(!isset($_SESSION["nguoidung"])) {
    header("Location: ../index.php");
    exit();
}
require("../../model/database.php");
require("../../model/nhanvien.php");

$nv = new NHANVIEN();
$action = $_REQUEST["action"] ?? "macdinh";
$nguoidung_id = $_SESSION["nguoidung"]["id"];

switch($action) {
    // --- HIỂN THỊ VÀ XỬ LÝ HỒ SƠ ---
    case "macdinh":
        $nguoidung = $nv->laynhanvientheoid($nguoidung_id);
        include("main.php");
        break;

    case "xulyhoso":
        $hoten = $_POST["txthoten"];
        $dienthoai = $_POST["txtdienthoai"];
        $email = $_POST["txtemail"];
        $hinhanh = $_POST["txthinhcu"];

        // Xử lý upload ảnh mới (nếu có)
        if(isset($_FILES["filehinhanh"]) && $_FILES["filehinhanh"]["name"] != ""){
            $hinhanh = basename($_FILES["filehinhanh"]["name"]);
            $duongdan = "../../images/users/" . $hinhanh;
            move_uploaded_file($_FILES["filehinhanh"]["tmp_name"], $duongdan);
        }

        if($nv->capnhathoso($nguoidung_id, $hoten, $dienthoai, $email, $hinhanh)) {
            // Cập nhật lại Session để góc phải trên cùng thay đổi Tên/Ảnh lập tức
            $_SESSION["nguoidung"] = $nv->laynhanvientheoid($nguoidung_id);
            $thongbaotot = "Cập nhật hồ sơ thành công!";
        } else {
            $thongbaoloi = "Có lỗi xảy ra, vui lòng thử lại!";
        }
        $nguoidung = $_SESSION["nguoidung"];
        include("main.php");
        break;

    // --- HIỂN THỊ VÀ XỬ LÝ ĐỔI MẬT KHẨU ---
    case "doimatkhau":
        include("doimatkhau.php");
        break;

    case "xulydoimatkhau":
        $matkhaucu = $_POST["txtmatkhaucu"];
        $matkhaumoi = $_POST["txtmatkhaumoi"];
        $xacnhanmatkhau = $_POST["txtxacnhanmatkhau"];
        
        $nguoidung = $nv->laynhanvientheoid($nguoidung_id);

        // Kiểm tra mật khẩu cũ (Giả định bạn dùng md5)
        if(md5($matkhaucu) != $nguoidung["matkhau"]) {
            $thongbaoloi = "Mật khẩu hiện tại không đúng!";
        } 
        elseif($matkhaumoi != $xacnhanmatkhau) {
            $thongbaoloi = "Mật khẩu xác nhận không khớp!";
        } 
        else {
            if($nv->doimatkhau($nguoidung_id, $matkhaumoi)) {
                $thongbaotot = "Đổi mật khẩu thành công!";
            } else {
                $thongbaoloi = "Lỗi hệ thống, chưa thể đổi mật khẩu!";
            }
        }
        include("doimatkhau.php");
        break;
}
?>