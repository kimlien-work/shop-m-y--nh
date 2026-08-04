<?php
session_start();
// Nếu chưa có session (chưa đăng nhập), đẩy về trang đăng nhập
if (!isset($_SESSION["nguoidung"])) {
    header("Location: ../index.php"); 
    exit();
}
?>