<?php 
require("../ktnguoidung.php");
require("../../model/database.php");
require("../../model/danhmuc.php");
require("../../model/mathang.php");

// Dùng toán tử ?? cho gọn
$action = $_REQUEST["action"] ?? "xem";

$dm = new DANHMUC();
$mh = new MATHANG();

switch($action){
    case "xem":
        $mathang = $mh->laymathang();
        include("main.php");
        break;

    case "them":
        $danhmuc = $dm->laydanhmuc();
        include("addform.php");
        break;

    case "xulythem":    
        $hinhanh = "images/products/default.jpg"; // Ảnh mặc định nếu không có upload
        
        // Xử lý upload có bảo mật
        if(isset($_FILES["filehinhanh"]) && $_FILES["filehinhanh"]["name"] != ""){
            $file_name = basename($_FILES["filehinhanh"]["name"]);
            $target_dir = "../../images/products/";
            $target_file = $target_dir . $file_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            // Chỉ cho phép các định dạng ảnh hợp lệ
            $valid_extensions = array("jpg", "jpeg", "png", "gif");
            if(in_array($imageFileType, $valid_extensions)) {
                move_uploaded_file($_FILES["filehinhanh"]["tmp_name"], $target_file);
                $hinhanh = "images/products/" . $file_name;
            }
        }
        
        // Xử lý thêm       
        $mathanghh = new MATHANG();
        $mathanghh->settenmathang($_POST["txttenmathang"]);
        $mathanghh->setmota($_POST["txtmota"]);
        $mathanghh->setgiagoc($_POST["txtgianhap"]);
        $mathanghh->setgiaban($_POST["txtgiaban"]);
        $mathanghh->setsoluongton($_POST["txtsoluong"]);
        $mathanghh->setdanhmuc_id($_POST["optdanhmuc"]);
        $mathanghh->sethinhanh($hinhanh);
        
        $mh->themmathang($mathanghh);
        
        // PRG Pattern: Redirect về trang chủ quản lý để tránh lỗi F5 resubmit
        header("Location: index.php");
        exit(); // Bắt buộc phải có exit sau header location

    case "xoa":
        if(isset($_GET["id"])){
            $mathanghh = new MATHANG();        
            $mathanghh->setid($_GET["id"]);
            $mh->xoamathang($mathanghh);
        }
        header("Location: index.php");
        exit();  

    case "chitiet":
        if(isset($_GET["id"])){ 
            $m = $mh->laymathangtheoid($_GET["id"]);            
            if($m){
                include("detail.php");
            } else {
                header("Location: index.php");
                exit();
            }
        } else {
            header("Location: index.php");
            exit();            
        }
        break;

    case "sua":
        if(isset($_GET["id"])){ 
            $m = $mh->laymathangtheoid($_GET["id"]);
            if($m){
                $danhmuc = $dm->laydanhmuc(); 
                include("updateform.php");
            } else {
                header("Location: index.php");
                exit();
            }
        } else {
            header("Location: index.php");
            exit();            
        }
        break;

    case "xulysua":
        $mathanghh = new MATHANG();
        $mathanghh->setid($_POST["txtid"]);
        $mathanghh->setdanhmuc_id($_POST["optdanhmuc"]);
        $mathanghh->settenmathang($_POST["txttenmathang"]); // Đã sửa tên biến cho đồng bộ
        $mathanghh->setmota($_POST["txtmota"]);
        $mathanghh->setgiagoc($_POST["txtgianhap"]); // Đồng bộ tên biến với form (txtgianhap thay vì txtgiagoc)
        $mathanghh->setgiaban($_POST["txtgiaban"]);
        $mathanghh->setsoluongton($_POST["txtsoluong"]); // Đồng bộ tên biến với form
        $mathanghh->setluotxem($_POST["txtluotxem"]);
        $mathanghh->setluotmua($_POST["txtluotmua"]);
        
        $hinhanh = $_POST["txthinhcu"]; // Mặc định giữ ảnh cũ
        
        // Upload file mới (nếu có) với bảo mật
        if(isset($_FILES["filehinhanh"]) && $_FILES["filehinhanh"]["name"] != ""){
            $file_name = basename($_FILES["filehinhanh"]["name"]);
            $target_dir = "../../images/products/";
            $target_file = $target_dir . $file_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            $valid_extensions = array("jpg", "jpeg", "png", "gif");
            if(in_array($imageFileType, $valid_extensions)) {
                move_uploaded_file($_FILES["filehinhanh"]["tmp_name"], $target_file);
                $hinhanh = "images/products/" . $file_name; // Đã sửa đường dẫn cho đồng bộ với lúc thêm
            }
        }
        
        $mathanghh->sethinhanh($hinhanh);
        
        // Thực thi cập nhật
        $mh->suamathang($mathanghh);         
    
        header("Location: index.php");
        exit();

    default:
        header("Location: index.php");
        exit();
}
?>