# Camera Store Website (Đồ án Web PHP)

Website bán máy ảnh trực tuyến được xây dựng bằng **PHP thuần** + **MySQL**, hỗ trợ đầy đủ chức năng dành cho khách hàng và quản trị viên.

## 🚀 Tính năng chính

### Phía khách hàng (Frontend)
- Trang chủ hiển thị sản phẩm, sản phẩm bán chạy, sản phẩm xem nhiều
- Phân loại sản phẩm theo thương hiệu (Canon, Nikon, Sony, Fujifilm, Olympus...)
- Xem chi tiết sản phẩm + tăng lượt xem
- Giỏ hàng (thêm, sửa, xóa sản phẩm)
- Thanh toán COD
- Đăng ký / Đăng nhập / Đăng xuất
- Quản lý hồ sơ cá nhân & đổi mật khẩu
- Xem lịch sử đơn hàng & chi tiết đơn hàng
- Hệ thống tin tức
- Điểm tích lũy khi mua hàng

### Phía quản trị (Admin)
- Đăng nhập quản trị
- Quản lý danh mục sản phẩm
- Quản lý mặt hàng (thêm/sửa/xóa)
- Quản lý đơn hàng (duyệt, cập nhật trạng thái)
- Quản lý khách hàng
- Quản lý nhân viên
- Quản lý tin tức
- Thống kê doanh thu
- Quản lý hồ sơ

## 🛠️ Công nghệ sử dụng

- **Backend**: PHP thuần (PDO)
- **Database**: MySQL
- **Frontend**: HTML, CSS, Bootstrap (có thể)
- **Kiến trúc**: MVC đơn giản (Model - View - Controller)

## 📁 Cấu trúc thư mục
demo1/DOAN_WPHP/
├── admin/                  # Khu vực quản trị
│   ├── qldanhmuc/          # Quản lý danh mục
│   ├── qlmathang/          # Quản lý mặt hàng
│   ├── qldonhang/          # Quản lý đơn hàng
│   ├── qlkhachhang/        # Quản lý khách hàng
│   ├── qlnhanvien/         # Quản lý nhân viên
│   ├── qldoanhthu/         # Thống kê doanh thu
│   ├── tintuc/             # Quản lý tin tức
│   └── ...
├── public/                 # Giao diện khách hàng
│   ├── index.php           # Controller chính
│   ├── main.php            # Trang chủ
│   ├── cart.php            # Giỏ hàng
│   ├── checkout.php        # Thanh toán
│   ├── detail.php          # Chi tiết sản phẩm
│   └── ...
├── model/                  # Các class xử lý dữ liệu
│   ├── database.php
│   ├── mathang.php
│   ├── danhmuc.php
│   ├── donhang.php
│   ├── khachhang.php
│   └── ...
├── data/
│   └── camera_shop.sql     # File SQL database
├── images/                 # Hình ảnh sản phẩm
└── index.php               # Redirect về public
🔐 Tài khoản mặc định
Khách hàng
user           abc
kh1            abc

Quản trị
abc@gmail.com   abc
(Mật khẩu được mã hóa MD5: 900150983cd24fb0d6963f7d28e17f72)

📌 Ghi chú
Dự án sử dụng session để quản lý giỏ hàng và đăng nhập.
Thanh toán hiện tại chỉ hỗ trợ COD (thanh toán khi nhận hàng).
Có trigger tự động cộng điểm tích lũy và tăng lượt mua khi đặt hàng thành công.
