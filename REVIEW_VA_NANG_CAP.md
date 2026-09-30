# ĐÁNH GIÁ ĐỒ ÁN "CAMERA SHOP" VÀ ĐỀ XUẤT NÂNG CẤP

- **Stack hiện tại:** PHP thuần (PDO/MySQL) + HTML + Bootstrap 5.3.1 + Bootstrap Icons + CKEditor 5 + Chart.js
- **Kiến trúc:** MVC tự phát (model/ = lớp dữ liệu, public/ = storefront, admin/ = quản trị), điều hướng bằng `?action=xxx` trong một `switch` lớn
- **CSDL:** `camera_shop` — 11 bảng, có FK + trigger + FULLTEXT index
- **Ngày đánh giá:** 29/09/2026

---

## PHẦN 0 — TÓM TẮT ĐIỀU HÀNH

Đồ án đã đi được khoảng **70–75%** so với một website bán hàng hoàn chỉnh. Phần "xương sống" làm được và làm khá tốt:

- Luồng mua hàng đầy đủ: xem danh mục → chi tiết → giỏ hàng → thanh toán → lịch sử đơn.
- CRUD đầy đủ cho mặt hàng / danh mục / nhân viên / khách hàng / tin tức / đơn hàng.
- CSDL được thiết kế nghiêm túc: có khóa ngoại, index, FULLTEXT, trigger.
- Tách model/service dữ liệu ra khỏi view — đúng hướng MVC.

Ba nhóm vấn đề lớn nhất cần xử lý:

| #   | Nhóm vấn đề                                                     | Mức độ       | Ảnh hưởng                                  |
| --- | --------------------------------------------------------------- | ------------ | ------------------------------------------ |
| 1   | **Lỗi chức năng đang hỏng** (sai tên cột, thiếu thư mục upload) | Nghiêm trọng | Tính năng không chạy, không phải "chưa có" |
| 2   | **Bảo mật** (MD5, CSRF qua GET, XSS, upload, phân quyền)        | Nghiêm trọng | Rủi ro bị phá hoại dữ liệu                 |
| 3   | **Thiếu tính năng lõi** (tìm kiếm, phân trang, đánh giá thật)   | Cao          | Chưa đủ độ "hoàn thiện" để bảo vệ          |

Nếu chỉ có thời gian làm một việc, hãy làm **PHẦN 1** — vì đó là các lỗi khiến giảng viên bấm thử là thấy hỏng ngay.

---

## PHẦN 1 — LỖI NGHIÊM TRỌNG PHẢI SỬA NGAY (P0)

Đây là các lỗi đã xác minh trực tiếp trong mã nguồn. Không phải góp ý, đây là bug.

### 1.1. Module "Hồ sơ cá nhân" của admin đang hỏng hoàn toàn

`admin/hoso/main.php` đọc các trường không tồn tại:

```php
value="<?= $nguoidung['hoten'] ?? '' ?>"        // cột thật là: ten
value="<?= $nguoidung['dienthoai'] ?? '' ?>"    // cột thật là: dien_thoai
```

Và trong `model/nhanvien.php`:

```php
// capnhathoso() — SAI: hoten, dienthoai không phải tên cột
$sql = "UPDATE nhan_vien SET hoten=:hoten, dienthoai=:dienthoai, email=:email,
        hinhanh=:hinhanh WHERE id=:id";

// doimatkhau() — SAI: cột là mat_khau, không phải matkhau
$sql = "UPDATE nhan_vien SET matkhau=:matkhau WHERE id=:id";
```

Trong khi schema khai báo:

```sql
`ten` varchar(100) NOT NULL,
`dien_thoai` varchar(15),
`mat_khau` varchar(255) NOT NULL,
```

**Hệ quả:** lưu hồ sơ → PDO ném lỗi cột không tồn tại → hàm `catch` trả `false` → giao diện báo "Có lỗi xảy ra". Đổi mật khẩu admin cũng không bao giờ thành công. Và vì `hoso/index.php` còn kiểm tra `$nguoidung["matkhau"]` (không tồn tại) nên điều kiện so mật khẩu cũ luôn đúng một cách ngẫu nhiên → **lỗ hổng cho phép đổi mật khẩu mà không cần biết mật khẩu cũ.**

**Sửa:**

```php
// model/nhanvien.php
public function capnhathoso($id, $hoten, $dienthoai, $email, $hinhanh) {
    $sql = "UPDATE nhan_vien SET ten=:ten, dien_thoai=:dien_thoai,
            email=:email, hinhanh=:hinhanh WHERE id=:id";
    // ...
}

public function doimatkhau($id, $matkhaumoi) {
    $sql = "UPDATE nhan_vien SET mat_khau=:mat_khau WHERE id=:id";
    // ...
}
```

```php
// admin/hoso/index.php — so sánh đúng cột
if (!password_verify($matkhaucu, $nguoidung["mat_khau"])) { /* ... */ }
```

```php
// admin/hoso/main.php — đọc đúng cột
value="<?= htmlspecialchars($nguoidung['ten'] ?? '') ?>"
value="<?= htmlspecialchars($nguoidung['dien_thoai'] ?? '') ?>"
```

### 1.2. Nhiều thư mục và file ảnh được tham chiếu nhưng KHÔNG tồn tại

Cây thư mục thực tế:

```
DOAN_WPHP/images/
├── carousel/
├── products/
└── users/
```

Kết quả kiểm chứng bằng `Test-Path` trên toàn bộ dự án:

| Đường dẫn được tham chiếu     | Nơi tham chiếu                                                                             | Kết quả           |
| ----------------------------- | ------------------------------------------------------------------------------------------ | ----------------- |
| `images/tintuc/`              | `admin/tintuc/index.php` (ghi), `public/tintuc.php`, `admin/tintuc/main.php`, `update.php` | **KHÔNG TỒN TẠI** |
| `images/news/`                | Dữ liệu mẫu `tin_tuc.hinhanh` trong `camera_shop.sql`                                      | **KHÔNG TỒN TẠI** |
| `images/products/default.jpg` | Fallback trong `admin/qlmathang/index.php` khi không upload ảnh                            | **KHÔNG TỒN TẠI** |
| `images/users/signup.png`     | `nhan_vien.id = 1` (`hinhanh = 'signup.png'`)                                              | **KHÔNG TỒN TẠI** |
| `images/users/avatar.jpg`     | `nhan_vien.id = 3` (`hinhanh = 'avatar.jpg'`)                                              | **KHÔNG TỒN TẠI** |
| `images/carousel/h1.jpg`      | `public/inc/carousel.php`                                                                  | Tồn tại           |
| `images/users/user.png`       | Ảnh mặc định                                                                               | Tồn tại           |

**Hệ quả cụ thể:**

- `admin/tintuc/index.php` gọi `move_uploaded_file(..., "../../images/tintuc/" . $hinhanh)` vào thư mục không tồn tại → trả `false` **âm thầm**, hàm không kiểm tra kết quả → admin tưởng đã lưu ảnh nhưng DB chỉ giữ tên file "mồ côi".
- `public/tintuc.php` render `../images/tintuc/<?= $t['hinhanh'] ?>` → **mọi ảnh tin tức đều vỡ**, trang tin tức hiển thị trắng.
- Avatar của 2/3 nhân viên mẫu (`signup.png`, `avatar.jpg`) vỡ ngay ở sidebar admin và bảng quản lý nhân viên.
- Sản phẩm thêm mới không kèm ảnh sẽ trỏ tới `default.jpg` không có → khung ảnh vỡ.

**Sửa:**

1. Tạo thư mục `DOAN_WPHP/images/tintuc/` (kèm file `.gitkeep` để Git giữ thư mục rỗng).
2. Thống nhất **một** quy ước đường dẫn cho tin tức: chọn `images/tintuc/` (đang có sẵn trong code), sửa dữ liệu mẫu `camera_shop.sql` từ `images/news/news1.jpg` → `images/tintuc/...` và tạo file tương ứng.
3. Tạo ảnh `images/products/default.jpg` và sửa `nhan_vien.hinhanh` của các bản ghi mẫu về `user.png`.
4. Luôn kiểm tra kết quả upload thay vì bỏ qua như hiện nay — dùng hàm `luu_anh()` ở mục 2.4 và bắt `RuntimeException` để hiển thị thông báo lỗi cho admin.
5. Thêm ảnh dự phòng ở view để không bao giờ có khung ảnh vỡ:

```php
<?php $anh = file_exists("../" . $t["hinhanh"]) ? "../" . $t["hinhanh"] : "../images/users/user.png"; ?>
<img src="<?= e($anh) ?>" alt="...">
```

### 1.3. Thêm vào giỏ hàng không kiểm tra tồn kho

`public/index.php`:

```php
case "chovaogio":
    $id = $_REQUEST["id"];
    $soluong = $_REQUEST["soluong"] ?? 1;
    if(isset($_SESSION["giohang"][$id])) {
        $_SESSION["giohang"][$id] += $soluong;   // không giới hạn theo soluongton
    }
```

Hệ quả: khách thêm 999 sản phẩm trong khi kho có 2. Tệ hơn, `$soluong` không được ép kiểu, nên `?soluong=-5` sẽ **trừ ngược** số lượng trong giỏ.

**Sửa:** ép kiểu và kẹp biên theo tồn kho thật.

```php
$soluong = max(1, (int)($_REQUEST["soluong"] ?? 1));
$m = $mh->laymathangtheoid($id);
if (!$m || $m["soluongton"] <= 0) { /* báo hết hàng */ }
$hientai = $_SESSION["giohang"][$id] ?? 0;
$_SESSION["giohang"][$id] = min($hientai + $soluong, (int)$m["soluongton"]);
```

### 1.4. Thanh toán không dùng transaction và không kiểm tra tồn kho lần cuối

`xulythanhtoan` thực hiện 4 thao tác rời rạc: cập nhật khách hàng → thêm địa chỉ → thêm đơn → thêm từng chi tiết. Nếu bước 3 lỗi, bước 1–2 đã ghi vào DB. Và `themchitiet()` trừ kho bằng:

```php
$sql_update = "UPDATE mathang SET soluongton = soluongton - :soluong WHERE id = :mathang_id";
```

Không có `WHERE soluongton >= :soluong`. Vì `soluongton` là `SMALLINT UNSIGNED`, khi trừ xuống âm MySQL sẽ **báo lỗi** (ở strict mode) hoặc **tràn số thành 65534** (ở non-strict) — cả hai đều tệ.

**Sửa:** bọc trong `beginTransaction()/commit()/rollBack()`, và khoá dòng khi trừ kho:

```php
$db->beginTransaction();
try {
    foreach ($_SESSION["giohang"] as $id => $sl) {
        $row = $db->prepare("SELECT soluongton FROM mathang WHERE id = ? FOR UPDATE");
        $row->execute([$id]);
        $ton = (int)$row->fetchColumn();
        if ($ton < $sl) {
            throw new RuntimeException("Sản phẩm #$id không đủ hàng (còn $ton).");
        }
        // UPDATE ... SET soluongton = soluongton - ? WHERE id = ? AND soluongton >= ?
    }
    $db->commit();
} catch (Throwable $e) {
    $db->rollBack();
}
```

### 1.5. Trigger cộng điểm và lượt mua chạy sai thời điểm

```sql
CREATE TRIGGER `trg_tang_diem_tich_luy` AFTER INSERT ON `donhang` ...
CREATE TRIGGER `trg_tang_luot_mua`     AFTER INSERT ON `donhangct` ...
```

Cả hai chạy **ngay khi tạo đơn**, tức là:

- Đơn bị **hủy** vẫn được cộng điểm tích lũy và vẫn tăng `luotmua`.
- `luotmua` dùng cho "bán chạy nhất" và "top xem nhiều" → bảng xếp hạng sai.
- Điểm tích lũy nên cộng khi đơn chuyển sang **Hoàn tất (trangthai = 2)**.

**Sửa:** bỏ trigger INSERT, chuyển sang trigger `AFTER UPDATE ON donhang` khi `NEW.trangthai = 2 AND OLD.trangthai <> 2`, hoặc xử lý trong `DONHANG::capnhattrangthai()` (dễ kiểm soát và debug hơn).

### 1.6. Mỗi lần đặt hàng tạo một dòng địa chỉ rác

`xulythanhtoan` luôn gọi `themdiachi()` → INSERT mới, kể cả khi địa chỉ y hệt địa chỉ cũ. Bảng `diachi` mẫu đã có 5 dòng `'///'` cho cùng khách `id=5`. Đồng thời `capnhatkhachhang()` ghi đè `khach_hang.dia_chi` → mất lịch sử.

**Sửa:** tra cứu `(khach_hang_id, diachi)` trước, chỉ INSERT nếu chưa có; hoặc cho người dùng quản lý sổ địa chỉ (xem Phần 4.10).

### 1.7. Xóa danh mục / mặt hàng sẽ vỡ với lỗi FK khó hiểu

`qldanhmuc/index.php` case `xoa` gọi thẳng `DELETE FROM danhmuc WHERE id=?`. Nếu danh mục còn sản phẩm, FK `fk_mathang_danhmuc` chặn → PDO ném exception → bị `catch` bắt → in ra `echo "<p>Lỗi truy vấn: ...</p>"; exit();` → **trắng trang giữa chừng**, layout vỡ.

Tương tự, xóa mặt hàng đã nằm trong `donhangct` cũng bị FK chặn.

**Sửa:** kiểm tra ràng buộc trước khi xóa và chuyển hướng kèm thông báo:

```php
if ($dm->demMathangTheoDanhMuc($id) > 0) {
    $_SESSION["flash_error"] = "Không thể xóa: danh mục còn sản phẩm.";
    header("Location: index.php"); exit();
}
```

### 1.8. `nl2br()` bọc quanh nội dung HTML của CKEditor

`public/detail.php`:

```php
<div class="pt-2"><p><?php echo nl2br($mhct["mota"]); ?></p></div>
```

`mota` được soạn bằng CKEditor nên đã chứa `<p>`, `<h3>`, `<strong>`. Kết quả là `<p><p>Tình trạng...</p></p>` — HTML lồng không hợp lệ, trình duyệt tự sửa và bố cục lệch.

**Sửa:** bỏ `nl2br()` và bỏ thẻ `<p>` bao ngoài, chỉ giữ `<?= $mhct["mota"] ?>` bên trong một `div` có class định kiểu.

### 1.9. Bảng `news` và cột `ngay_dang`/`ngaydang` là dư thừa

Trong schema có **hai** bảng tin tức: `news` (không có model, không có view, không ai dùng) và `tin_tuc` (đang dùng thật). Bảng `tin_tuc` lại có **hai** cột ngày đăng: `ngaydang` và `ngay_dang`, model ghi vào `ngaydang` còn view đọc `ngaydang`, trong khi index `idx_ngaydang` lại đặt trên `ngay_dang`.

**Sửa:** `DROP TABLE news;` và giữ lại duy nhất một cột ngày (`ngay_dang`), cập nhật `model/tintuc.php` + view tương ứng. Ghi rõ trong báo cáo rằng đây là bước chuẩn hóa.

### 1.10. `checkout_success.php` phụ thuộc `$_POST`

```php
<strong><?= $_POST["txtdienthoai"] ?></strong>
```

File này chỉ chạy được khi `include` từ `xulythanhtoan`. Nếu người dùng F5 trang kết quả, trình duyệt gửi lại POST → tạo **đơn hàng trùng**. Đây là lỗi kinh điển (double-submit).

**Sửa:** Redirect-After-Post — lưu `donhang_id` + SĐT vào session flash rồi `header("Location: index.php?action=checkout_success")`.

---

## PHẦN 2 — BẢO MẬT

### 2.1. Mật khẩu dùng MD5 không salt

Toàn bộ hệ thống dùng `md5($matkhau)` cho cả `khach_hang` và `nhan_vien`. MD5 không salt:

- Bị tra thẳng trên rainbow table (`900150983cd24fb0d6963f7d28e17f72` = `abc123`).
- Không chống được brute force ngoài tốc độ.

**Sửa:** chuyển sang `password_hash($mk, PASSWORD_DEFAULT)` / `password_verify()`. Vì đây là đồ án, nên viết **migration script** để chuyển đổi mật khẩu cũ sang hash mới ở lần đăng nhập kế tiếp:

```php
// Khi đăng nhập: nếu hash cũ (md5, dài 32 ký tự) khớp thì rehash ngay
if (strlen($row["mat_khau"]) === 32 && md5($input) === $row["mat_khau"]) {
    $this->capnhatMatKhau($row["id"], password_hash($input, PASSWORD_DEFAULT));
}
```

### 2.2. CSRF — mọi hành động ghi đều là GET

Ví dụ đang tồn tại:

- `index.php?action=xoa&id=12`
- `index.php?action=capnhat&id=5&trangthai=3`
- `index.php?action=doitrangthai&id=3&tt=1`
- `index.php?action=them (POST, nhưng không có token)`

Chỉ cần dán link vào một thẻ `<img src=".../index.php?action=xoa&id=12">` trên diễn đàn là admin đang đăng nhập sẽ xóa sản phẩm. Đây là lỗi bảo mật nghiêm trọng nhất và cũng là lỗi dễ sửa nhất.

**Sửa:** token CSRF dùng chung cho toàn hệ thống.

```php
// inc/csrf.php — require ở đầu mỗi entry point
function csrf_token(): string {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}
function csrf_verify(): void {
    $t = $_POST["csrf_token"] ?? "";
    if (!hash_equals($_SESSION["csrf_token"] ?? "", $t)) {
        http_response_code(419);
        exit("Yêu cầu không hợp lệ (CSRF).");
    }
}
```

Sau đó: xóa/sửa phải là `<form method="post">` + `csrf_field()`, và `csrf_verify()` ở đầu mọi nhánh ghi dữ liệu.

### 2.3. XSS — dữ liệu in ra không escape

Rất nhiều điểm in thẳng:

| File                     | Dòng tiêu biểu                                           |
| ------------------------ | -------------------------------------------------------- |
| `public/inc/top.php`     | `<?php echo $_SESSION["khachhang"]["ten"]; ?>`           |
| `public/main.php`        | `<?= $m['tenmathang'] ?>` (trong `alt` và text)          |
| `public/myorders.php`    | `<?= $d["ghichu"] ?>`                                    |
| `public/orderdetail.php` | `<?= $donhang['diachi'] ?>`, `<?= $donhang['ghichu'] ?>` |
| `public/tintuc.php`      | `<?= $t['tieude'] ?>`, `<?= $t['tomtat'] ?>`             |
| `admin/inc/top.php`      | `<?php echo $_SESSION["nguoidung"]["ten"]; ?>`           |

Riêng `ghichu` là nguy hiểm nhất vì khách hàng nhập tự do, và nó xuất hiện lại trong **trang admin quản lý đơn** → stored XSS chạy trong phiên admin.

**Sửa:** viết helper và dùng ở mọi nơi in dữ liệu người dùng:

```php
// inc/helpers.php
function e(?string $s): string {
    return htmlspecialchars($s ?? "", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
```

Quy ước: **HTML/JS/CSS** đều phải đi qua `e()`. Ngoại lệ duy nhất được phép in thô là `mota` và `tintuc.noidung` (do chính admin soạn bằng CKEditor) — và nên lọc bằng HTMLPurifier nếu có thời gian.

### 2.4. Upload file chỉ kiểm tra phần mở rộng

```php
$valid_extensions = array("jpg", "jpeg", "png", "gif");
if(in_array($imageFileType, $valid_extensions)) {
    move_uploaded_file($_FILES["filehinhanh"]["tmp_name"], $target_file);
}
```

Vấn đề:

- Chỉ tin vào phần mở rộng client gửi lên, không kiểm tra MIME thật (`finfo_file`).
- Không giới hạn dung lượng.
- Ghi đè trực tiếp lên file trùng tên → có thể đè ảnh của sản phẩm khác.
- `admin/qlnhanvien/index.php`, `admin/hoso/index.php`, `admin/tintuc/index.php` thậm chí **không kiểm tra gì cả** — chỉ gọi `move_uploaded_file()` với `basename()`.

**Sửa:** một hàm upload dùng chung.

```php
function luu_anh(array $file, string $thuMuc): ?string {
    if ($file["error"] !== UPLOAD_ERR_OK) return null;
    if ($file["size"] > 5 * 1024 * 1024) throw new RuntimeException("Ảnh vượt quá 5MB.");

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file["tmp_name"]);
    $choPhep = ["image/jpeg" => "jpg", "image/png" => "png",
                "image/gif" => "gif", "image/webp" => "webp"];
    if (!isset($choPhep[$mime])) throw new RuntimeException("Định dạng ảnh không hợp lệ.");

    $ten = bin2hex(random_bytes(8)) . "." . $choPhep[$mime];
    $dich = rtrim($thuMuc, "/") . "/" . $ten;
    if (!move_uploaded_file($file["tmp_name"], $dich)) {
        throw new RuntimeException("Không ghi được file.");
    }
    return $ten;
}
```

### 2.5. Phân quyền — mọi nhân viên đều là quản trị viên

`chuc_vu` có hai giá trị: `Quản trị` (id=1) và `Nhân viên` (id=2). Nhưng **không có chỗ nào trong mã nguồn kiểm tra `chucvu_id`**. Chỉ cần đăng nhập được, một "Nhân viên" có thể:

- Xem và sửa toàn bộ danh sách nhân viên (`qlnhanvien`).
- Tự nâng chức vụ của mình lên "Quản trị" qua `updateform.php`.
- Đổi chức vụ/xóa người khác.

**Sửa:** middleware phân quyền.

```php
// admin/ktnguoidung.php
function yeu_cau_quyen(int ...$chucVuDuocPhep): void {
    $cv = (int)($_SESSION["nguoidung"]["chucvu_id"] ?? 0);
    if (!in_array($cv, $chucVuDuocPhep, true)) {
        http_response_code(403);
        exit("Bạn không có quyền truy cập chức năng này.");
    }
}
```

Áp dụng: `qlnhanvien`, `qldoanhthu`, `qldanhmuc` → chỉ `Quản trị`. Và ở `qlnhanvien/xulysua`, chặn không cho tự đổi `chucvu_id`.

### 2.6. Các điểm bảo mật còn lại

| Vấn đề                                   | Hiện trạng                                                                   | Khuyến nghị                                                                        |
| ---------------------------------------- | ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- |
| Session fixation                         | Không regenerate sau đăng nhập                                               | `session_regenerate_id(true)` khi login thành công                                 |
| Cookie flags                             | Mặc định                                                                     | `session_set_cookie_params(["httponly"=>true,"samesite"=>"Lax","secure"=>$https])` |
| Brute force                              | Không giới hạn                                                               | Đếm số lần sai theo IP/tài khoản trong session, khoá 5 phút sau 5 lần              |
| Thông tin DB lộ                          | `model/database.php` hardcode `root`/mật khẩu rỗng, `echo $e->getMessage()`  | Tách `.env`, tắt `display_errors` production, ghi log                              |
| Lỗi SQL lộ ra UI                         | `echo "<p>Lỗi truy vấn: ...</p>"; exit();` xuất hiện ở gần như mọi hàm model | Đổi thành `error_log()` + thông báo thân thiện                                     |
| `data/camera_shop.sql` nằm trong webroot | Truy cập được `/data/camera_shop.sql`                                        | Chặn bằng `.htaccess` hoặc đưa ra ngoài `public/`                                  |
| Không có HTTPS/header bảo mật            | —                                                                            | Thêm `X-Frame-Options`, `X-Content-Type-Options`, CSP cơ bản                       |

---

## PHẦN 3 — KIẾN TRÚC & CHẤT LƯỢNG MÃ NGUỒN

### 3.1. Router `switch` quá lớn

`public/index.php` dài ~250 dòng, chứa **19 `case`** và trộn lẫn: xử lý nghiệp vụ, đọc `$_POST`, ghi session, `include` view, `header()` điều hướng. Đây là "fat controller" kinh điển — khó test, khó tìm lỗi.

**Khuyến nghị:** tách thành cấu trúc rõ ràng.

```
DOAN_WPHP/
├── public/                     # chỉ còn entry point + assets
│   ├── index.php               # ~20 dòng: bootstrap + dispatch
│   ├── assets/css/style.css
│   └── assets/js/app.js
├── app/
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── ProductController.php
│   │   ├── CartController.php
│   │   ├── CheckoutController.php
│   │   ├── AccountController.php
│   │   └── NewsController.php
│   ├── Models/                 # chuyển từ model/
│   ├── Views/                  # chuyển từ public/*.php
│   ├── Core/
│   │   ├── Database.php
│   │   ├── Router.php
│   │   ├── Request.php
│   │   ├── Response.php
│   │   └── View.php
│   └── Helpers/
│       ├── csrf.php
│       ├── text.php            # e(), slug()
│       └── upload.php
├── config/
│   └── database.php            # đọc từ .env
└── storage/
    ├── logs/
    └── uploads/
```

`index.php` rút gọn còn:

```php
<?php
require __DIR__ . "/../app/bootstrap.php";

$router->get ("/",                [HomeController::class, "index"]);
$router->get ("/danh-muc/{id}",   [ProductController::class, "category"]);
$router->get ("/san-pham/{id}",   [ProductController::class, "detail"]);
$router->post("/gio-hang/them",   [CartController::class, "add"]);
$router->dispatch($_SERVER["REQUEST_URI"], $_SERVER["REQUEST_METHOD"]);
```

URL sẽ đẹp hơn (`/san-pham/78` thay vì `index.php?action=detail&id=78`) — điểm cộng rõ rệt khi bảo vệ.

### 3.2. Lặp `try/catch` ở mọi hàm model

Mỗi hàm trong `model/*.php` đều có khối gần giống nhau:

```php
$dbcon = DATABASE::connect();
try {
    $sql = "...";
    $cmd = $dbcon->prepare($sql);
    $cmd->bindValue(...);
    $cmd->execute();
    return $cmd->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    echo "<p>Lỗi truy vấn: " . $e->getMessage() . "</p>";
    exit();
}
```

Điều này lặp lại khoảng **60 lần** trong 6 file model.

**Khuyến nghị:** lớp cơ sở dùng chung.

```php
// app/Core/BaseModel.php
abstract class BaseModel {
    protected PDO $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    protected function query(string $sql, array $params = []): array {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    protected function queryOne(string $sql, array $params = []): ?array {
        $rows = $this->query($sql, $params);
        return $rows[0] ?? null;
    }

    protected function execute(string $sql, array $params = []): bool {
        return $this->db->prepare($sql)->execute($params);
    }

    protected function lastId(): string {
        return $this->db->lastInsertId();
    }
}
```

Mỗi lần `catch` bị xóa, mã nguồn model giảm khoảng 40%. Và vì `ATTR_ERRMODE => ERRMODE_EXCEPTION` đã bật sẵn, để exception nổi lên tầng trên xử lý một chỗ là đúng nguyên tắc.

### 3.3. Lỗi bị "ăn" (swallow) làm mất dấu nguyên nhân

Nhiều hàm nuốt exception rồi trả `false`/`null` mà không log gì:

```php
// model/donhang.php
} catch(PDOException $e) { return null; }     // không biết vì sao lỗi
} catch(PDOException $e) { return false; }
```

Đây chính là lý do lỗi 1.1 (sai tên cột) tồn tại lâu mà không ai phát hiện. **Khuyến nghị:** luôn `error_log()` trước khi trả về, và có trang lỗi 500 thống nhất.

```php
} catch (PDOException $e) {
    error_log("[DONHANG] " . $e->getMessage());
    throw $e;   // hoặc return null, nhưng phải log
}
```

### 3.4. `DATABASE` dùng static + hardcode cấu hình

```php
private static $dsn = "mysql:host=localhost;dbname=camera_shop;port=3306";
private static $username = "root";
private static $password = "";
```

Đây là **singleton toàn cục**. Hệ quả: không thể viết test (không mock được), không thể chạy nhiều kết nối, và mật khẩu DB nằm trong Git.

**Khuyến nghị:** tách cấu hình ra `.env` (không commit) + `.env.example` (commit), và chuyển sang **dependency injection**:

```php
// config/database.php
return [
    "dsn"      => "mysql:host=" . env("DB_HOST") . ";dbname=" . env("DB_NAME") . ";charset=utf8mb4",
    "username" => env("DB_USER"),
    "password" => env("DB_PASS"),
];
```

Lưu ý: DSN hiện thiếu `charset=utf8mb4` — chỉ dựa vào `SET NAMES utf8` (là **utf8 3 byte**, không phải `utf8mb4`). Điều này có thể làm hỏng emoji hoặc ký tự 4 byte khi lưu. Nên đổi thành `charset=utf8mb4` trong DSN và bỏ `MYSQL_ATTR_INIT_COMMAND`.

### 3.5. Trùng lặp CSS/JS và thẻ container lồng nhau

**CSS trùng:** khối `<style>` với `.product-card`, `.card-title-custom`, `.text-cyan`, `.star-rating`, `.out-of-stock-img` bị copy nguyên vào **3 file**: `public/main.php`, `public/group.php`, `public/tintuc.php`. Sửa một chỗ phải nhớ sửa ba chỗ.

**Container lồng nhau:** `public/inc/top.php` đã mở sẵn:

```html
<section class="py-5 bg-light">
  <div class="container px-4 px-lg-5 mt-1"></div>
</section>
```

Nhưng `cart.php`, `checkout.php`, `myorders.php`, `profile.php`, `changepassword.php` lại mở thêm một `<div class="container mt-4 mb-5">` → container lồng container, padding nhân đôi, layout bị lệch ở màn hình nhỏ. Cần chọn **một** quy ước và thống nhất.

**Khuyến nghị:**

1. Tạo `public/assets/css/style.css` chứa mọi class dùng chung, xóa toàn bộ `<style>` inline.
2. `top.php` chỉ mở `<body>` + `<nav>` + một `<main class="container">` duy nhất; các trang con **không** mở container nữa.
3. Tương tự tách `<script>` trong `hoso/main.php` (80 dòng JS) ra `admin/inc/js/profile.js`.
4. Trích carousel và các block sản phẩm thành partial dùng chung (`_product_card.php`) thay vì copy markup ở `main.php` và `group.php`.

### 3.6. Menu admin có mục trùng và link rỗng

`admin/inc/top.php`:

- "Quản lý khách hàng" xuất hiện **hai lần** (một ở nhóm HỆ THỐNG, một ở nhóm KINH DOANH).
- Các link `href=""` (rỗng) ở: Bảng điều khiển, Chương trình khuyến mãi, Thông tin, Hình ảnh. Bấm vào sẽ reload chính trang đó — nhìn như lỗi.
- Icon đang trộn hai bộ: **Feather** (`data-feather`, ~880 KB bundle `admin/inc/js/app.js`) ở admin, **Bootstrap Icons** (`bi bi-*`) ở trang khách. Đã kiểm chứng: bundle có gọi `feather.replace()` nên icon admin vẫn hiển thị bình thường — **không phải lỗi**. Nhưng nên chọn **một** bộ cho đồng bộ: chuyển admin sang Bootstrap Icons sẽ tiết kiệm được gần 880 KB bundle và bỏ phụ thuộc vào template AdminKit.
- Icon kiểm chứng: `feather.replace` có trong `app.js`; nhưng `admin/login.php` **không** nạp `app.js` nên nếu đặt icon `data-feather` ở trang đăng nhập sẽ không hiện. Trang login hiện không dùng icon nên chưa lỗi, song cần lưu ý khi bổ sung.

### 3.7. Tên hàm/biến không nhất quán

| Hiện tại                                  | Vấn đề                                             |
| ----------------------------------------- | -------------------------------------------------- |
| `kiemtranghuoidung()`                     | lỗi chính tả ("ng h uoi" thay vì "nguoi")          |
| `laydanhmuctheoid`, `laymathangbanchay`   | viết liền không dấu, khó đọc                       |
| `$mathanghh`, `$nv_moi`, `$danhmucsua`    | tiền tố/hậu tố tùy tiện                            |
| `$d`, `$m`, `$n`, `$k`, `$t`, `$ct`, `$x` | vòng lặp dùng 1 ký tự — khó theo dõi khi lồng nhau |
| Tiếng Việt không dấu xen tiếng Anh        | `themmathang` vs `capnhattrangthai`                |

Không bắt buộc phải đổi hết (rủi ro cao, lợi ích thấp), nhưng **nên viết một mục "Quy ước đặt tên" trong báo cáo** để thể hiện đã nhận thức được vấn đề. Và tối thiểu sửa `kiemtranghuoidung` → `kiemTraNguoiDung`.

### 3.8. Không có cơ chế báo lỗi/404 thống nhất

Hiện tại khi sai `id`, code âm thầm `include("main.php")` (xem `public/index.php` case `group`/`detail`). Nghĩa là `/index.php?action=detail&id=99999` sẽ hiện **trang chủ** mà không nói gì — người dùng tưởng web lỗi.

**Khuyến nghị:** trang 404 riêng với thông báo "Không tìm thấy sản phẩm" + gợi ý sản phẩm liên quan, và set `http_response_code(404)`.

---

## PHẦN 4 — TÍNH NĂNG CẦN THÊM

Xếp theo mức độ quan trọng với một đồ án bán hàng.

### 4.1. TÌM KIẾM SẢN PHẨM (ưu tiên cao nhất)

Đây là **lỗ hổng lớn nhất về tính năng**. Bằng chứng: CSDL đã chuẩn bị sẵn cho việc này nhưng chưa ai dùng:

```sql
ALTER TABLE `mathang` ADD FULLTEXT KEY `ft_search` (`tenmathang`,`mota`);
ALTER TABLE `mathang` ADD KEY `idx_danhmuc_giaban` (`danhmuc_id`,`giaban`,`luotmua`);
```

Một website bán hàng có 80 sản phẩm mà không có ô tìm kiếm là điểm trừ nặng.

**Cần làm:**

- Ô search trên navbar (`top.php`), có autocomplete (AJAX).
- `action=timkiem` xử lý `q`, tìm theo `tenmathang` + `mota`.
- Dùng `MATCH ... AGAINST` cho FULLTEXT, có fallback `LIKE` cho từ khóa < 4 ký tự (giới hạn `ft_min_word_len` mặc định của MySQL).
- Hiển thị "Kết quả cho _từ khóa_ (N sản phẩm)" + trạng thái rỗng đẹp.
- Lưu lịch sử tìm kiếm gần đây vào session.

```php
public function timKiem(string $tuKhoa, int $trang = 1, int $moiTrang = 12): array {
    $offset = ($trang - 1) * $moiTrang;
    $sql = "SELECT *, MATCH(tenmathang, mota) AGAINST (:q IN NATURAL LANGUAGE MODE) AS diem
            FROM mathang
            WHERE MATCH(tenmathang, mota) AGAINST (:q IN NATURAL LANGUAGE MODE)
              AND trangthai = 1
            ORDER BY diem DESC, luotmua DESC
            LIMIT :limit OFFSET :offset";
    // ...
}
```

### 4.2. PHÂN TRANG

`laymathang()` kéo **toàn bộ** bảng. Với 80 dòng thì ổn, nhưng đây là lỗi thiết kế: khi dữ liệu lên 10.000 dòng, trang chủ sẽ sập. Đây là câu hỏi giảng viên rất hay hỏi.

**Cần làm:** phân trang cho `main.php`, `group.php`, `tintuc.php`, `qlmathang`, `qlkhachhang`, `qldonhang`, kết quả tìm kiếm. Viết một helper dùng chung:

```php
function phanTrang(int $tong, int $moiTrang, int $trangHienTai, array $queryGiu): string
```

### 4.3. ĐÁNH GIÁ / BÌNH LUẬN SẢN PHẨM

Trong `main.php` và `group.php` hiện có khối sao **giả**:

```php
<div class="star-rating mb-2">
    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
    <i class="bi bi-star-fill"></i>
</div>
```

Mọi sản phẩm đều 5 sao cố định — nhìn là biết giả. **Nên hoặc là xóa, hoặc là làm thật.** Làm thật chỉ cần:

```sql
CREATE TABLE `danh_gia` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `mathang_id` int UNSIGNED NOT NULL,
  `khach_hang_id` int UNSIGNED NOT NULL,
  `so_sao` tinyint UNSIGNED NOT NULL,
  `noidung` text,
  `trangthai` tinyint UNSIGNED NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_mathang` (`mathang_id`),
  CONSTRAINT `fk_dg_mathang` FOREIGN KEY (`mathang_id`) REFERENCES `mathang`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_dg_khachhang` FOREIGN KEY (`khach_hang_id`) REFERENCES `khach_hang`(`id`) ON DELETE CASCADE
);
```

Điều kiện: chỉ khách **đã mua** sản phẩm (có dòng trong `donhangct` với đơn `trangthai=2`) mới được đánh giá — điều này thể hiện tư duy nghiệp vụ tốt. Thêm trigger/`VIEW` tính `AVG(so_sao)` để hiển thị.

### 4.4. DASHBOARD QUẢN TRỊ

Mục "Bảng điều khiển" trong sidebar đang `href=""`. Nên làm trang tổng quan với các thẻ số liệu:

- Doanh thu hôm nay / tháng này / tổng.
- Số đơn chờ duyệt, đang giao, hoàn tất, đã hủy.
- Top 5 sản phẩm bán chạy.
- 5 đơn hàng mới nhất.
- Sản phẩm sắp hết hàng (`soluongton <= 5`) — **cảnh báo tồn kho là tính năng rất được đánh giá cao**.
- Khách hàng mới trong tháng.

### 4.5. BIỂU ĐỒ DOANH THU PHẢI LÀ DỮ LIỆU THẬT

`admin/qldoanhthu/main.php` hiện đang **hardcode** 5 tháng dữ liệu:

```js
data: [12000000, 18000000, 15000000, 25000000, 22000000, doanhThuHienTai],
```

Chỉ có tháng cuối là thật. Đây là điểm rất dễ bị bắt lỗi khi bảo vệ, vì nhìn biểu đồ là biết số liệu không đổi.

**Sửa:** thêm hàm thống kê theo tháng.

```php
public function doanhThuTheoThang(int $soThang = 6): array {
    $sql = "SELECT DATE_FORMAT(ngay, '%Y-%m') AS thang,
                   COUNT(*) AS so_don,
                   COALESCE(SUM(tongtien), 0) AS doanh_thu
            FROM donhang
            WHERE trangthai = 2
              AND ngay >= DATE_SUB(CURDATE(), INTERVAL :n MONTH)
            GROUP BY thang
            ORDER BY thang";
    // ...
}
```

Rồi trong view **sinh mảng từ PHP**, không viết tay:

```js
const labels   = <?= json_encode(array_column($thongkeThang, "thang")) ?>;
const doanhThu = <?= json_encode(array_map("intval", array_column($thongkeThang, "doanh_thu"))) ?>;
const soDon    = <?= json_encode(array_map("intval", array_column($thongkeThang, "so_don"))) ?>;
```

### 4.6. MÃ GIẢM GIÁ / KHUYẾN MÃI

Menu "Chương trình khuyến mãi" có sẵn nhưng link rỗng. Hiện tại việc "giảm giá" chỉ được mô phỏng bằng `giaban != giagoc` — không có mã giảm giá, không có chiến dịch theo thời gian.

```sql
CREATE TABLE `ma_giam_gia` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `ma` varchar(50) NOT NULL,
  `loai` enum('phan_tram','so_tien') NOT NULL DEFAULT 'phan_tram',
  `gia_tri` decimal(15,0) NOT NULL,
  `don_toi_thieu` decimal(15,0) NOT NULL DEFAULT 0,
  `giam_toi_da` decimal(15,0) DEFAULT NULL,
  `so_lan_dung` int UNSIGNED NOT NULL DEFAULT 0,
  `gioi_han` int UNSIGNED DEFAULT NULL,
  `bat_dau` datetime NOT NULL,
  `ket_thuc` datetime NOT NULL,
  `trangthai` tinyint UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_ma` (`ma`)
);
```

Thêm ô nhập mã ở `checkout.php` + validate + trừ tiền. Đây là tính năng "ăn điểm" cao vì thể hiện đầy đủ: validate nghiệp vụ (giới hạn số lần, thời gian, đơn tối thiểu), transaction, và cập nhật cả `donhang` lẫn báo cáo doanh thu.

### 4.7. NHIỀU ẢNH CHO MỘT SẢN PHẨM

Hiện `mathang.hinhanh` là **một** cột `varchar(500)`. Thực tế máy ảnh luôn cần album (mặt trước, mặt sau, phụ kiện, ảnh chụp thực tế).

```sql
CREATE TABLE `hinhanh_mathang` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `mathang_id` int UNSIGNED NOT NULL,
  `duongdan` varchar(500) NOT NULL,
  `thu_tu` smallint UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_mathang` (`mathang_id`),
  CONSTRAINT `fk_ha_mathang` FOREIGN KEY (`mathang_id`)
      REFERENCES `mathang`(`id`) ON DELETE CASCADE
);
```

Trang `detail.php` thêm gallery có thumbnail; trang admin `addform.php`/`updateform.php` dùng `<input type="file" multiple>`. Giữ `mathang.hinhanh` làm ảnh đại diện (tương thích ngược).

### 4.8. QUẢN LÝ ĐƠN HÀNG — CHI TIẾT & IN HÓA ĐƠN

`admin/qldonhang/main.php` chỉ hiển thị bảng tổng. Thiếu:

- Link "Xem chi tiết" để xem các mặt hàng trong đơn (model `laychitietdonhang()` đã có sẵn, chỉ chưa dùng cho admin).
- Xem địa chỉ giao hàng đầy đủ (dữ liệu `diachi` đã join sẵn nhưng không hiển thị).
- **Lọc theo trạng thái và khoảng ngày** — với 1000 đơn thì bảng không lọc là vô dụng.
- **Trang in hóa đơn** (`print` CSS media) — rất dễ làm, hiệu quả trình bày cao.
- Ghi chú nội bộ của admin cho từng đơn.
- Ghi lại người duyệt + thời điểm duyệt (audit).

### 4.9. HIỂN THỊ TRẠNG THÁI ĐƠN Ở PHÍA KHÁCH

`public/myorders.php` **không hiển thị cột trạng thái**, dù khách rất cần biết đơn đang ở đâu. Đây là thiếu sót dễ thấy:

```php
<td>
    <?php $nhan = [0 => ['Chờ duyệt','bg-warning text-dark'],
                    1 => ['Đang giao','bg-info text-white'],
                    2 => ['Hoàn tất','bg-success'],
                    3 => ['Đã hủy','bg-danger']][$d["trangthai"]]; ?>
    <span class="badge <?= $nhan[1] ?>"><?= $nhan[0] ?></span>
</td>
```

Kèm nút **"Hủy đơn"** khi đơn còn ở trạng thái 0 — và khi hủy phải **hoàn lại tồn kho** (xem 1.4, 1.5).

### 4.10. SỔ ĐỊA CHỈ GIAO HÀNG

Bảng `diachi` đã tồn tại nhưng chưa có giao diện nào để quản lý. Cần:

- Trang "Sổ địa chỉ" trong hồ sơ: thêm / sửa / xóa / đặt mặc định.
- `checkout.php` cho chọn từ dropdown các địa chỉ đã lưu thay vì luôn gõ lại.
- Sửa logic tạo địa chỉ rác ở 1.6.

### 4.11. Các tính năng khác nên bổ sung

| #   | Tính năng                                     | Vì sao nên làm                                                    |
| --- | --------------------------------------------- | ----------------------------------------------------------------- |
| 1   | **Quên mật khẩu** (gửi link reset qua email)  | Thiếu sẽ bị hỏi ngay. Cần bảng `password_reset` + PHPMailer       |
| 2   | **Email xác nhận đơn hàng**                   | Thể hiện được xử lý bất đồng bộ, template email                   |
| 3   | **Danh sách yêu thích (wishlist)**            | Nút tim ở product card + bảng `yeu_thich`                         |
| 4   | **Thanh toán online** (VNPay/MoMo sandbox)    | Điểm cộng lớn, tích hợp cổng thanh toán thật                      |
| 5   | **Lọc nâng cao** (khoảng giá, hãng, còn hàng) | Hiện chỉ có sort, chưa có filter                                  |
| 6   | **So sánh sản phẩm**                          | Đặc thù ngành máy ảnh, rất phù hợp                                |
| 7   | **Dùng điểm tích lũy** để giảm giá            | Điểm đã có sẵn nhưng chưa dùng được vào việc gì                   |
| 8   | **Nhập hàng / nhà cung cấp**                  | Bảng `nha_cung_cap`, `phieu_nhap` — hoàn thiện vòng quản lý kho   |
| 9   | **Xuất Excel/PDF báo cáo**                    | Dùng PhpSpreadsheet / Dompdf. Rất "ăn điểm" phần báo cáo          |
| 10  | **Nhật ký hoạt động (audit log)**             | Bảng `nhat_ky` ghi ai làm gì lúc nào — chống chối cãi             |
| 11  | **Quản lý banner/carousel**                   | Menu "Hình ảnh" link rỗng; hiện ảnh hardcode trong `carousel.php` |
| 12  | **Cấu hình website**                          | Menu "Thông tin" link rỗng: tên shop, SĐT, địa chỉ, logo          |
| 13  | **Trang liên hệ + form gửi tin**              | Có link "Liên hệ" ở footer nhưng `href=""`                        |
| 14  | **Chính sách bảo hành / Hướng dẫn mua hàng**  | Footer có link nhưng `href=""`                                    |
| 15  | **So sánh giá / thông số kỹ thuật**           | Bảng `thong_so` cho từng sản phẩm máy ảnh                         |
| 16  | **Đa ngôn ngữ**                               | Không bắt buộc, nhưng nếu làm thì ấn tượng                        |
| 17  | **Gợi ý sản phẩm liên quan theo hành vi**     | "Khách xem sản phẩm này cũng xem..."                              |
| 18  | **Thông báo khi có hàng lại**                 | Khách đăng ký nhận email khi `soluongton` > 0 trở lại             |

---

## PHẦN 5 — FRONTEND (JS / CSS / HTML)

### 5.1. Trạng thái hiện tại

| Hạng mục      | Hiện trạng                                                                  |
| ------------- | --------------------------------------------------------------------------- |
| CSS framework | Bootstrap 5.3.1 qua CDN — dùng đúng, hợp lý                                 |
| Icons         | Bootstrap Icons 1.5.0 (trang khách) + Feather trong bundle AdminKit (admin) |
| JS tùy biến   | Gần như **không có**. Chỉ vài `onclick="return confirm(...)"` inline        |
| AJAX          | Không có. Mọi thao tác đều full page reload                                 |
| Build tool    | Không. `admin/inc/js/app.js` là bundle có sẵn (kèm `.map`, `.LICENSE.txt`)  |
| Responsive    | Cơ bản tốt nhờ Bootstrap grid, nhưng bảng admin tràn ngang trên mobile      |

Nghĩa là: frontend đang gần như **thuần HTML tĩnh + Bootstrap**. Yêu cầu của bạn nêu rõ "frontend: JS, CSS, HTML" — hiện **phần JS chưa có gì để chấm**. Đây là khoảng trống lớn nhất ở phía frontend.

### 5.2. Việc cần làm ngay

**a) Tách CSS ra file riêng**

Xóa 3 khối `<style>` trùng trong `main.php`, `group.php`, `tintuc.php` và tạo `public/assets/css/style.css`:

```css
:root {
  --shop-primary: #00b4d8;
  --shop-danger: #dc3545;
  --shop-radius: 8px;
}

.product-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

.card-title-clamp {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  min-height: 44px;
}
.out-of-stock-img {
  filter: grayscale(100%);
  opacity: 0.6;
}

@media (max-width: 576px) {
  .product-card:hover {
    transform: none;
  } /* tránh giật trên mobile */
}
```

**b) JavaScript thực sự có ích — thêm giỏ hàng bằng AJAX**

Đây là cải tiến "nhìn thấy được" rõ nhất. Hiện tại bấm "Thêm vào giỏ" sẽ `header("Location: HTTP_REFERER")` → **load lại toàn trang**, người dùng mất vị trí cuộn.

```js
// public/assets/js/cart.js
document.addEventListener("click", async (e) => {
  const btn = e.target.closest("[data-add-to-cart]");
  if (!btn) return;
  e.preventDefault();

  const id = btn.dataset.addToCart;
  const soLuong = document.querySelector("#soLuong")?.value ?? 1;

  btn.disabled = true;
  try {
    const res = await fetch("index.php?action=chovaogio_ajax", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({
        id,
        soluong: soLuong,
        csrf_token: CSRF_TOKEN,
      }),
    });
    const data = await res.json();
    if (!data.ok) throw new Error(data.message);

    document.querySelector("#cartBadge").textContent = data.tongSoLuong;
    hienToast("Đã thêm vào giỏ hàng", "success");
  } catch (err) {
    hienToast(err.message, "danger");
  } finally {
    btn.disabled = false;
  }
});
```

Cần thêm endpoint `chovaogio_ajax` trả JSON. **Lưu ý:** phải dùng CSRF token ở đây nữa.

**c) Thay `alert()` bằng toast**

Hiện `thanhtoan` dùng:

```php
echo "<script>alert('Vui lòng đăng nhập!'); window.location='index.php?action=dangnhap';</script>";
```

Cách này chặn luồng render, xấu, và bị một số trình duyệt chặn. Thay bằng flash message + Bootstrap Toast.

**d) Validation phía client**

Hiện form chỉ có `required` và `minlength` của HTML5 — chưa có phản hồi trực quan. Thêm:

- Kiểm tra mật khẩu xác nhận khớp **ngay khi gõ** (hiện chỉ kiểm tra ở server).
- Hiển thị độ mạnh mật khẩu.
- Kiểm tra định dạng SĐT Việt Nam (`/^(0|\+84)\d{9}$/`).
- Hiển thị lỗi ngay dưới từng ô thay vì chỉ một dòng alert chung ở đầu form.

**e) Autocomplete tìm kiếm**

```js
let timer;
oSearch.addEventListener("input", (e) => {
  clearTimeout(timer);
  const q = e.target.value.trim();
  if (q.length < 2) return anKetQua();
  timer = setTimeout(async () => {
    // debounce 300ms
    const res = await fetch(`index.php?action=goiy&q=${encodeURIComponent(q)}`);
    hienDropdownKetQua(await res.json());
  }, 300);
});
```

**f) Skeleton loading & lazy load ảnh**

```html
<img
  src="..."
  loading="lazy"
  decoding="async"
  width="300"
  height="200"
  alt="<?= e($m['tenmathang']) ?>"
/>
```

Thêm `width`/`height` để tránh layout shift (CLS) khi ảnh tải.

**g) Nâng cấp giao diện đáng chú ý**

- **Trang chủ:** thêm khối "Sản phẩm mới nhất" và "Khuyến mãi" cạnh "Xem nhiều"; hiện chỉ có lưới danh mục + sidebar.
- **Product card:** thêm nút yêu thích (tim), nhãn "Mới"/"Bán chạy"/"Sắp hết hàng" thay vì chỉ "Giảm giá"/"Hết hàng".
- **Trang chi tiết:** thêm breadcrumb, gallery ảnh, tab (Mô tả / Thông số / Đánh giá), khối "Sản phẩm tương tự".
- **Bảng admin trên mobile:** hiện `table-responsive` nhưng vẫn khó dùng; nên chuyển sang dạng card khi `< 768px`.
- **Empty state:** trang `group.php` khi danh mục rỗng không hiển thị gì — cần hình minh họa + nút "Xem tất cả sản phẩm".
- **Loading state cho nút submit:** tránh double-click ở màn hình checkout.

### 5.3. Điểm cần lưu ý về chất lượng

| Vấn đề                                             | Chi tiết                                                                                                       |
| -------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- |
| Nhiều `style=""` inline                            | ≥ 40 chỗ. Nên đưa vào class                                                                                    |
| `height: 44px` cố định cho tiêu đề                 | Nếu tên sản phẩm 1 dòng sẽ lệch; dùng `min-height`                                                             |
| Carousel cố định `height: 400px`                   | Trên mobile 400px chiếm gần hết màn hình. Dùng `vh`/`clamp()`                                                  |
| `navbar-dark bg-info`                              | Chữ trắng trên nền `#0dcaf0` có **độ tương phản thấp** — khó đọc. Nên dùng `bg-primary` đậm hơn hoặc `#0077b6` |
| Không có `aria-label`                              | Nút chỉ có icon (`<i class="bi bi-trash">`) không có nhãn cho screen reader                                    |
| `lang="vi"` nhưng `admin/login.php` để `lang="en"` | Không nhất quán                                                                                                |
| Tiêu đề `<title>` giống nhau mọi trang             | Nên động: `Chi tiết: <tên SP> - Camera Shop` (tốt cho SEO)                                                     |
| Không có `<meta name="description">`               | Thiếu hoàn toàn — ảnh hưởng SEO và điểm đánh giá                                                               |
| Không có favicon                                   | Thêm `assets/favicon.ico`                                                                                      |

---

## PHẦN 6 — CƠ SỞ DỮ LIỆU

### 6.1. Điểm đã tốt

Cần ghi nhận trong báo cáo: schema này **tốt hơn mức trung bình của đồ án sinh viên**. Cụ thể:

- Đầy đủ khóa ngoại với `ON DELETE CASCADE` / `ON UPDATE CASCADE` hợp lý.
- Có index đúng chỗ: `idx_danhmuc_giaban`, `idx_luotmua`, `idx_trangthai`.
- Có **composite index** `(danhmuc_id, giaban, luotmua)` — thể hiện hiểu biết về covering index.
- Có **FULLTEXT index** `ft_search`.
- Có `created_at` / `updated_at` với `ON UPDATE CURRENT_TIMESTAMP`.
- Dùng `utf8mb4_unicode_ci` xuyên suốt.
- Có trigger cho nghiệp vụ.

### 6.2. Vấn đề cần sửa

| #   | Vấn đề                                                               | Sửa                                                                                   |
| --- | -------------------------------------------------------------------- | ------------------------------------------------------------------------------------- | ------------------------- |
| 1   | Bảng `news` dư thừa, không ai dùng                                   | `DROP TABLE news;`                                                                    |
| 2   | `tin_tuc` có hai cột ngày (`ngaydang`, `ngay_dang`)                  | Giữ một, `DROP` cột kia, sửa model                                                    |
| 3   | `tin_tuc.danhmuc` là `varchar(100)` lưu tên                          | Chuẩn hóa: tạo bảng `danh_muc_tin` + FK                                               |
| 4   | `tin_tuc.nhan_vien_id` có FK nhưng model không set                   | Set khi thêm bài: `$_SESSION["nguoidung"]["id"]`                                      |
| 5   | `diachi.macdinh` mặc định `1` nhưng nhiều dòng cùng `1`              | Thêm ràng buộc logic: chỉ 1 địa chỉ mặc định/khách                                    |
| 6   | `diachi` chỉ có 1 cột `diachi`                                       | Tách `tinh_thanh`, `quan_huyen`, `phuong_xa`, `dia_chi_chi_tiet`                      |
| 7   | `donhang.ghichu` trộn cả ghi chú khách và phương thức thanh toán (`" | COD"`)                                                                                | Tách cột `phuong_thuc_tt` |
| 8   | Không có cột lưu mã giảm giá / số tiền giảm                          | Thêm `ma_giam_gia_id`, `tien_giam`                                                    |
| 9   | `donhang` không lưu người xử lý                                      | Thêm `nhan_vien_duyet_id`, `ngay_duyet`                                               |
| 10  | Không có `deleted_at`                                                | Soft delete cho `mathang`, `khach_hang` thay vì xóa cứng                              |
| 11  | Không có ràng buộc `CHECK` cho giá                                   | `CHECK (giaban >= 0)`, `CHECK (giagoc >= 0)`                                          |
| 12  | `mathang.trangthai` có nhưng model không set/không filter            | Thêm nút "Ẩn/Hiện sản phẩm" và filter `WHERE trangthai = 1` ở mọi truy vấn phía khách |
| 13  | `khach_hang.tendangnhap` cho phép trùng với email/sđt                | Cần thống nhất quy tắc đăng nhập                                                      |
| 14  | Trigger cộng điểm/lượt mua sai thời điểm                             | Xem mục 1.5                                                                           |
| 15  | Không có bảng lưu **lịch sử trạng thái đơn**                         | Thêm `lich_su_donhang` để tra soát                                                    |

### 6.3. Migration SQL đề xuất

```sql
-- 1. Dọn dẹp
DROP TABLE IF EXISTS `news`;

-- 2. Chuẩn hóa tin tức
ALTER TABLE `tin_tuc` DROP COLUMN `ngaydang`;
ALTER TABLE `tin_tuc` MODIFY `ngay_dang` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP;

-- 3. Tách phương thức thanh toán
ALTER TABLE `donhang`
  ADD COLUMN `phuong_thuc_tt` varchar(50) NOT NULL DEFAULT 'COD' AFTER `ghichu`,
  ADD COLUMN `tien_giam` decimal(15,0) NOT NULL DEFAULT 0 AFTER `tongtien`,
  ADD COLUMN `ma_giam_gia_id` int UNSIGNED DEFAULT NULL AFTER `tien_giam`,
  ADD COLUMN `nhan_vien_duyet_id` int UNSIGNED DEFAULT NULL,
  ADD COLUMN `ngay_duyet` datetime DEFAULT NULL,
  ADD CONSTRAINT `fk_dh_ma_giam_gia` FOREIGN KEY (`ma_giam_gia_id`)
      REFERENCES `ma_giam_gia`(`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_dh_nhanvien` FOREIGN KEY (`nhan_vien_duyet_id`)
      REFERENCES `nhan_vien`(`id`) ON UPDATE CASCADE;

-- 4. Soft delete
ALTER TABLE `mathang`   ADD COLUMN `deleted_at` datetime DEFAULT NULL;
ALTER TABLE `khach_hang` ADD COLUMN `deleted_at` datetime DEFAULT NULL;

-- 5. Ràng buộc dữ liệu
ALTER TABLE `mathang`
  ADD CONSTRAINT `chk_gia` CHECK (`giaban` >= 0 AND `giagoc` >= 0);

-- 6. Lịch sử trạng thái đơn
CREATE TABLE `lich_su_donhang` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `donhang_id` int UNSIGNED NOT NULL,
  `trangthai_cu` int DEFAULT NULL,
  `trangthai_moi` int NOT NULL,
  `nhan_vien_id` int UNSIGNED DEFAULT NULL,
  `ghichu` varchar(255) DEFAULT NULL,
  `thoi_diem` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_donhang` (`donhang_id`),
  CONSTRAINT `fk_lsdh_donhang` FOREIGN KEY (`donhang_id`)
      REFERENCES `donhang`(`id`) ON DELETE CASCADE
);

-- 7. Sửa trigger: chỉ cộng điểm khi đơn hoàn tất
DROP TRIGGER IF EXISTS `trg_tang_diem_tich_luy`;
DROP TRIGGER IF EXISTS `trg_tang_luot_mua`;

DELIMITER $$
CREATE TRIGGER `trg_donhang_hoantat`
AFTER UPDATE ON `donhang` FOR EACH ROW
BEGIN
    IF NEW.trangthai = 2 AND OLD.trangthai <> 2 THEN
        UPDATE `khach_hang`
        SET `diem_tich_luy` = `diem_tich_luy` + FLOOR(NEW.tongtien / 10000)
        WHERE `id` = NEW.khach_hang_id;

        UPDATE `mathang` m
        JOIN `donhangct` ct ON ct.mathang_id = m.id
        SET m.luotmua = m.luotmua + ct.soluong
        WHERE ct.donhang_id = NEW.id;
    END IF;
END$$
DELIMITER ;
```

---

## PHẦN 7 — TRIỂN KHAI, CẤU HÌNH & TÀI LIỆU

### 7.1. Cấu hình tách khỏi mã nguồn

Tạo `.env.example` (commit) và `.env` (thêm vào `.gitignore`):

```
APP_ENV=local
APP_URL=http://localhost/DOAN_WPHP/public

DB_HOST=localhost
DB_PORT=3306
DB_NAME=camera_shop
DB_USER=root
DB_PASS=

MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USER=
MAIL_PASS=
```

### 7.2. `.htaccess` bảo vệ

```apache
# DOAN_WPHP/.htaccess
Options -Indexes

<FilesMatch "\.(sql|md|log|env|json|lock)$">
    Require all denied
</FilesMatch>

<IfModule mod_headers.c>
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>
```

Ngoài ra thêm `index.html` rỗng vào `data/`, `model/`, `docs/` để chặn liệt kê thư mục trên server không hỗ trợ `.htaccess`.

### 7.3. Bật hiển thị lỗi theo môi trường

```php
// app/bootstrap.php
if (env("APP_ENV") === "local") {
    ini_set("display_errors", "1");
    error_reporting(E_ALL);
} else {
    ini_set("display_errors", "0");
    ini_set("log_errors", "1");
    ini_set("error_log", __DIR__ . "/../storage/logs/php-error.log");
}
```

### 7.4. README cần có gì

File `README.md` ở thư mục gốc dự án **chưa tồn tại**. Cần viết với các mục:

1. Giới thiệu đồ án + ảnh chụp màn hình (trang chủ, chi tiết, giỏ hàng, admin dashboard).
2. Công nghệ sử dụng + phiên bản (PHP 8.3, MySQL 8.4, Bootstrap 5.3).
3. Yêu cầu hệ thống.
4. Hướng dẫn cài đặt từng bước: clone → tạo DB → import `data/camera_shop.sql` → cấu hình `.env` → chạy `php -S localhost:8000 -t public` (hoặc XAMPP).
5. **Tài khoản demo**: admin (`abc@abc.com` / mật khẩu) và khách (`user` / mật khẩu). Ghi rõ mật khẩu thật, đừng bắt người chấm tự đoán hash MD5.
6. Cấu trúc thư mục.
7. Danh sách chức năng đã hoàn thành / đang phát triển.
8. Phân công công việc trong nhóm (nếu làm nhóm).

### 7.5. Kiểm thử

Hiện **không có một dòng test nào**. Với đồ án, tối thiểu nên có:

- **Kiểm thử thủ công có kịch bản:** một file `docs/TEST_CASES.md` liệt kê 30–50 test case (đăng ký trùng email, thêm quá tồn kho, hủy đơn, đổi mật khẩu sai, upload file .php, xóa danh mục còn sản phẩm...). Đây là thứ hội đồng đánh giá rất cao và **rẻ** để làm.
- **Unit test cho logic thuần PHP** bằng PHPUnit: tính tổng tiền giỏ hàng, áp mã giảm giá, tính điểm tích lũy, validate SĐT/email.

```
tests/
├── CartTest.php
├── DiscountTest.php
└── ValidatorTest.php
```

Chạy bằng `vendor/bin/phpunit` và ghi kết quả vào báo cáo.

### 7.6. Sao lưu & vận hành

```bash
# Backup tự động hằng ngày
mysqldump -u root camera_shop > storage/backup/camera_shop_$(date +%F).sql
```

Thêm mục "Kế hoạch sao lưu & phục hồi dữ liệu" vào báo cáo — hội đồng thường hỏi "nếu mất dữ liệu thì sao?".

---

## PHẦN 8 — LỘ TRÌNH ƯU TIÊN

Chia thành 4 sprint. Ước lượng theo buổi làm việc (1 buổi ≈ 4 giờ).

### SPRINT 1 — SỬA LỖI & BẢO MẬT CƠ BẢN (bắt buộc, ~3–4 buổi)

| #   | Việc                                                                      | File                                        |
| --- | ------------------------------------------------------------------------- | ------------------------------------------- |
| 1   | Sửa tên cột `hoten`/`dienthoai`/`matkhau` → `ten`/`dien_thoai`/`mat_khau` | `model/nhanvien.php`, `admin/hoso/*`        |
| 2   | Tạo thư mục `images/tintuc/` + sửa dữ liệu mẫu tin tức                    | `images/`, `data/camera_shop.sql`           |
| 3   | Thêm CSRF token cho mọi form POST                                         | Tất cả form + entry point                   |
| 4   | Thêm helper `e()` và escape toàn bộ output                                | `inc/helpers.php` + mọi view                |
| 5   | Đổi MD5 → `password_hash` (kèm rehash khi đăng nhập)                      | `model/khachhang.php`, `model/nhanvien.php` |
| 6   | Viết hàm upload an toàn dùng chung                                        | `inc/upload.php` + 4 chỗ gọi                |
| 7   | Transaction + kiểm tra tồn kho khi checkout                               | `model/donhang.php`, `public/index.php`     |
| 8   | Chặn thêm giỏ quá tồn kho, chặn số lượng âm                               | `public/index.php`                          |
| 9   | Sửa trigger sang thời điểm hoàn tất                                       | `data/camera_shop.sql`                      |
| 10  | Kiểm tra FK trước khi xóa + flash message                                 | `qldanhmuc`, `qlmathang`                    |
| 11  | Bỏ `nl2br()` ở trang chi tiết                                             | `public/detail.php`                         |
| 12  | Phân quyền theo `chucvu_id`                                               | `admin/ktnguoidung.php` + các module        |
| 13  | Redirect-After-Post cho trang checkout thành công                         | `public/index.php`                          |

### SPRINT 2 — TÍNH NĂNG LÕI (~4–5 buổi)

| #   | Việc                                                              |
| --- | ----------------------------------------------------------------- |
| 1   | **Ô tìm kiếm + trang kết quả** (dùng FULLTEXT có sẵn)             |
| 2   | **Phân trang** cho danh mục / tìm kiếm / tin tức / các bảng admin |
| 3   | **Hiển thị trạng thái đơn** ở `myorders.php` + nút hủy đơn        |
| 4   | **Dashboard** với các thẻ số liệu + cảnh báo tồn kho thấp         |
| 5   | **Biểu đồ doanh thu từ dữ liệu thật** (6 tháng)                   |
| 6   | **Chi tiết đơn hàng trong admin** + lọc theo trạng thái/ngày      |
| 7   | **Trang in hóa đơn**                                              |
| 8   | Sổ địa chỉ giao hàng (CRUD + chọn mặc định)                       |
| 9   | Trang 404 + trang lỗi 500                                         |
| 10  | Xóa/sửa menu admin trùng + link rỗng                              |

### SPRINT 3 — TÍNH NĂNG NÂNG CAO (~5–6 buổi, chọn lọc)

| #   | Việc                                                                  |
| --- | --------------------------------------------------------------------- |
| 1   | **Đánh giá & bình luận sản phẩm** (chỉ khách đã mua) — thay 5 sao giả |
| 2   | **Mã giảm giá / khuyến mãi**                                          |
| 3   | **Nhiều ảnh cho sản phẩm** (gallery)                                  |
| 4   | **Wishlist**                                                          |
| 5   | **Quên mật khẩu** qua email (PHPMailer)                               |
| 6   | **Email xác nhận đơn hàng**                                           |
| 7   | **Xuất báo cáo Excel/PDF**                                            |
| 8   | **Nhật ký hoạt động (audit log)**                                     |
| 9   | **Lọc nâng cao** (khoảng giá, hãng, còn hàng)                         |
| 10  | **Dùng điểm tích lũy** để giảm giá                                    |

### SPRINT 4 — HOÀN THIỆN KỸ THUẬT & TÀI LIỆU (~3–4 buổi)

| #   | Việc                                                             |
| --- | ---------------------------------------------------------------- |
| 1   | Tách CSS/JS ra file riêng, xóa `<style>`/`<script>` inline trùng |
| 2   | Thêm giỏ hàng AJAX + toast notification                          |
| 3   | Tách controller khỏi router (nếu còn thời gian)                  |
| 4   | `BaseModel` + xóa 60 khối `try/catch` lặp                        |
| 5   | `.env` + `.htaccess` + chế độ hiển thị lỗi theo môi trường       |
| 6   | **README.md** đầy đủ + tài khoản demo                            |
| 7   | **`docs/TEST_CASES.md`** — 40 test case thủ công                 |
| 8   | Unit test PHPUnit cho logic thuần                                |
| 9   | Kiểm tra responsive trên mobile cho toàn bộ luồng mua hàng       |
| 10  | Rà lại toàn bộ thông báo lỗi/thành công cho thân thiện           |

---

## PHỤ LỤC — BẢNG TRA NHANH

### A. Danh sách file cần sửa theo mức ưu tiên

| Ưu tiên | File                                                       | Lý do                                      |
| ------- | ---------------------------------------------------------- | ------------------------------------------ |
| P0      | `model/nhanvien.php`                                       | Sai tên cột, module hồ sơ hỏng             |
| P0      | `admin/hoso/index.php`, `admin/hoso/main.php`              | Đọc sai cột, lỗ hổng đổi mật khẩu          |
| P0      | `public/index.php`                                         | Thiếu validate giỏ hàng, thiếu transaction |
| P0      | `model/donhang.php`                                        | Trừ kho không kiểm tra, ăn exception       |
| P0      | `model/khachhang.php`                                      | MD5                                        |
| P0      | `data/camera_shop.sql`                                     | Trigger sai, bảng `news` thừa              |
| P1      | `public/inc/top.php`                                       | Thêm search, escape output                 |
| P1      | `public/myorders.php`                                      | Thiếu cột trạng thái                       |
| P1      | `admin/qldoanhthu/main.php`                                | Dữ liệu biểu đồ giả                        |
| P1      | `admin/inc/top.php`                                        | Menu trùng, link rỗng, feather chưa init   |
| P1      | `public/main.php`, `public/group.php`, `public/tintuc.php` | CSS trùng, sao giả                         |
| P2      | `admin/qlmathang/*`, `admin/tintuc/*`                      | Upload chưa an toàn                        |
| P2      | `public/detail.php`                                        | `nl2br` sai                                |

### B. Câu hỏi hội đồng dễ hỏi — chuẩn bị trước

| Câu hỏi                                                  | Trả lời nên chuẩn bị                                      |
| -------------------------------------------------------- | --------------------------------------------------------- |
| "Nếu hai người mua cùng lúc sản phẩm cuối cùng thì sao?" | Trình bày transaction + `SELECT ... FOR UPDATE` (mục 1.4) |
| "Mật khẩu lưu thế nào?"                                  | `password_hash` bcrypt, có salt tự động (mục 2.1)         |
| "Làm sao chống xóa sản phẩm khi chưa đăng nhập?"         | Token CSRF + kiểm tra session (mục 2.2)                   |
| "Dữ liệu lên 100.000 sản phẩm thì trang chủ thế nào?"    | Phân trang + index `idx_danhmuc_giaban` (mục 4.2)         |
| "Tìm kiếm hoạt động ra sao?"                             | FULLTEXT `MATCH...AGAINST`, đã có index sẵn (mục 4.1)     |
| "Doanh thu tính thế nào?"                                | Chỉ đơn `trangthai = 2`, `GROUP BY` theo tháng (mục 4.5)  |
| "Sao mọi sản phẩm đều 5 sao?"                            | Phải sửa — xem mục 4.3, hoặc xóa khối sao giả             |
| "Làm sao biết ai đã xóa sản phẩm?"                       | Audit log / soft delete (mục 4.11 #10, 6.2 #10)           |

### C. Số liệu tổng kết để đưa vào báo cáo

| Chỉ số                       | Giá trị hiện tại         |
| ---------------------------- | ------------------------ |
| Số file PHP                  | ~55                      |
| Số bảng CSDL                 | 11 (1 bảng thừa cần xóa) |
| Số chức năng khách           | 14 trang                 |
| Số module admin              | 8 module                 |
| Số dòng `try/catch` lặp      | ~60                      |
| Số chỗ in output chưa escape | ≥ 25                     |
| Số hành động ghi dùng GET    | ≥ 8                      |
| Số test                      | 0                        |
| Mức hoàn thiện ước tính      | 70–75%                   |

---

_Tài liệu này được tạo bằng cách đọc trực tiếp toàn bộ mã nguồn trong `DOAN_WPHP/`. Mọi lỗi ở PHẦN 1 đã được xác minh đối chiếu giữa mã PHP và schema `data/camera_shop.sql`._
