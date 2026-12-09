# Maison Europe — nhà hàng Âu

Website PHP MVC cho nhà hàng Maison Europe: giới thiệu thực đơn, đặt bàn lưu MySQL, tài khoản khách hàng và khu vực quản trị món ăn/đặt chỗ. Giao diện hỗ trợ tiếng Việt, tiếng Anh và tiếng Nhật.

## Phân tích và thiết kế

- **Mục đích:** giới thiệu trải nghiệm và thực đơn nhà hàng, nhận yêu cầu đặt bàn, hỗ trợ nhân viên xác nhận đặt chỗ.
- **Đối tượng:** khách xem thực đơn, khách đặt bàn/đăng ký, nhân viên quản trị.
- **Vai trò:** khách chưa đăng nhập được xem nội dung và đặt bàn; tài khoản `customer` quản lý hồ sơ; `admin` quản lý món và trạng thái đặt bàn. Quyền luôn được kiểm tra phía máy chủ.
- **Chức năng chính:** thực đơn theo danh mục, nội dung món có bản dịch, đặt bàn có validation và trạng thái, đăng ký/đăng nhập/đăng xuất, khóa đăng nhập tạm thời sau nhiều lần sai, đặt lại/đổi mật khẩu, hồ sơ và ngôn ngữ, dashboard admin, CRUD món ăn, quản lý đặt bàn.
- **Trang công khai:** `/`, `/menu`, `/about`, `/contact`, `/reservations/new`.
- **Trang tài khoản:** `/login`, `/register`, `/forgot-password`, `/reset-password`, `/account`.
- **Trang quản trị:** `/admin`, `/admin/menu`, `/admin/reservations`.
- **Luồng đặt bàn:** khách nhập thông tin → server kiểm tra dữ liệu/ngày/giờ/số khách → ghi yêu cầu `pending` vào MySQL → admin xác nhận/hoàn tất/hủy.
- **Luồng quản trị món:** admin đăng nhập → kiểm tra vai trò ở middleware → thêm/sửa/xóa món và bản dịch tiếng Anh/Nhật bằng PDO → menu công khai ưu tiên bản dịch hiện tại rồi dự phòng ngôn ngữ gốc.
- **CSDL:** `users` liên kết tùy chọn tới `reservations`; `categories` liên kết `menu_items`; hai bảng bản dịch tách riêng; `password_resets` lưu hash token một lần; `login_attempts` hỗ trợ giới hạn đăng nhập.
- **Lỗi được xử lý:** dữ liệu không hợp lệ, email trùng, đăng nhập sai/khóa tạm, token hết hạn/đã dùng, CSRF/phiên hết hạn, quyền không đủ, mục menu không tồn tại và lỗi kết nối database. Chi tiết lỗi backend chỉ ghi server log.
- **Bảo mật/hiệu năng:** truy vấn PDO bind tham số, output HTML escape, CSRF cho POST, session cookie HttpOnly/SameSite, strict session mode và đổi session ID sau đăng nhập, giới hạn đăng nhập, token reset lưu dạng SHA-256, index cho tìm kiếm/khóa ngoại; menu truy vấn số lượng nhỏ và đặt chỗ admin có tìm kiếm/lọc/phân trang 20 dòng.

### Cấu trúc thư mục

```text
app/Controllers/       Điều phối request và nghiệp vụ trang
app/Core/              Router, controller cơ sở, PDO
app/Helpers/           HTML/URL/session và dịch thuật
app/Middleware/        Authentication, authorization, CSRF
app/Models/            Truy vấn users, menu, reservations
app/Services/          Validation và nghiệp vụ đặt bàn
config/                Cấu hình ứng dụng/database
database/              Schema, dữ liệu menu mẫu, tạo admin CLI
languages/             Từ điển giao diện vi/en/ja
public/assets/         CSS, JavaScript, SVG cục bộ
resources/views/       Layout và view HTML theo trang
storage/logs/          Log reset mật khẩu chỉ dùng môi trường development
index.php              Entry point
```

## Yêu cầu

- XAMPP với PHP **8.1+**, Apache và MySQL **8.0+**.
- PHP extensions: `pdo_mysql`, `mbstring`, `openssl`, `json`, `session`.
- Apache `mod_rewrite` bật; `.htaccess` được phép qua `AllowOverride All`.
- Không cần Composer, framework, CDN hay dịch vụ trả phí.

## Cài đặt XAMPP trên Windows

1. Cài XAMPP, mở **XAMPP Control Panel**, khởi động **Apache** và **MySQL**.
2. Giải nén/copy toàn bộ thư mục dự án vào `C:\xampp\htdocs\nha-hang-au`. Nếu tên thư mục khác, dùng đúng tên ở các bước tiếp theo.
3. Mở `http://localhost/phpmyadmin`, chọn **Import**, chọn `database/database.sql` rồi chạy. File tạo database `maison_europe`, bảng và dữ liệu **thực đơn mẫu**; file không chèn tài khoản admin và không xóa/ghi đè dữ liệu hiện có khi import lại.
4. Sao chép `.env.example` thành `.env` tại thư mục gốc. Chỉnh thông tin kết nối nếu MySQL của bạn không dùng giá trị mặc định:

   ```dotenv
   APP_ENV=development
   APP_URL=/nha-hang-au
   APP_TIMEZONE=Asia/Ho_Chi_Minh
   APP_NAME="Maison Europe"
   APP_CURRENCY=VND
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=maison_europe
   DB_USER=root
   DB_PASS=
   ```

   `APP_URL` phải là đường dẫn thư mục dự án bên dưới `htdocs`, không có dấu `/` cuối; với tên thư mục có dấu/space, có thể bỏ dòng này để ứng dụng tự suy ra URL. Không đưa `.env` lên public repository.
5. Mở `http://localhost/nha-hang-au/`. Entry point MVC là `app-entry.php` ở gốc; Apache rewrite các route về file này. `public/assets` là thư mục chứa file tĩnh.
6. Kiểm tra API trạng thái tùy chọn tại `http://localhost/nha-hang-au/health`; endpoint trả JSON khi MySQL kết nối được.

### Tạo tài khoản quản trị an toàn

Mở PowerShell/CMD tại thư mục dự án và chạy:

```powershell
C:\xampp\php\php.exe database\create-admin.php admin@example.com "Quản trị Maison"
```

Nhập mật khẩu tối thiểu 12 ký tự tại lời nhắc tương tác (mật khẩu không được truyền như tham số). Tài khoản được hash bằng `password_hash()`. Đăng nhập tại `/login`; không có mật khẩu mẫu mặc định.

### Kiểm tra chức năng

1. Tạo tài khoản khách tại `/register`, đăng nhập và cập nhật hồ sơ/ngôn ngữ tại `/account`.
2. Chuyển VI/EN/JA trong menu header; lựa chọn được lưu trong session/cookie và hồ sơ tài khoản.
3. Gửi đặt chỗ tại `/reservations/new`. Có thể gửi không cần đăng nhập; đặt chỗ mới có trạng thái chờ xác nhận.
4. Tạo admin theo bước trên, sau đó quản lý thực đơn tại `/admin/menu` và xác nhận đặt bàn tại `/admin/reservations`.
5. Form sai dữ liệu sẽ bị từ chối phía máy chủ. Các thao tác ghi dùng CSRF token.

## Đặt lại mật khẩu và SMTP

Ứng dụng không phụ thuộc SMTP để hoạt động và hiện **chưa tích hợp gửi email**. Trong `APP_ENV=development`, yêu cầu đặt lại vẫn hiển thị thông báo chung; liên kết token một lần (hết hạn sau 30 phút) được ghi vào `storage/logs/reset-links.log`. Thư mục log bị chặn truy cập HTTP bằng `.htaccess`. Chỉ đọc liên kết này trên máy phát triển. Ở production, cần tích hợp SMTP/nhà cung cấp thư trong service gửi mail trước khi bật luồng gửi cho khách; không chuyển log development sang production. Mật khẩu giới hạn 10–72 byte để tránh thuật toán bcrypt mặc định cắt ngắn mật khẩu dài.

## Cấu hình triển khai

- Tại local, `.htaccess` trong thư mục dự án chặn truy cập trực tiếp cấu hình, mã nguồn, database và log, đồng thời rewrite URL. Nếu Apache không cho `.htaccess`, bật `mod_rewrite` và `AllowOverride All` cho `htdocs`.
- `storage/logs` cần quyền ghi bởi tài khoản Apache chỉ khi kiểm thử reset mật khẩu ở development; không cấp quyền ghi toàn thư mục dự án.
- Production cần HTTPS, `APP_ENV=production`, DB user riêng với quyền tối thiểu, mật khẩu mạnh và backup database. PHP session cookie tự bật `Secure` khi HTTPS được phát hiện.
- Response PHP có `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` và `Permissions-Policy`.
- Mọi nội dung seed trong menu là **dữ liệu mẫu**, quản trị viên có thể sửa/xóa/thêm thực đơn trong admin. Không có dữ liệu khách hàng/đặt bàn giả.

## Giới hạn hiện tại

- Chưa có SMTP, upload hình ảnh, thanh toán trực tuyến, quản lý tồn kho hoặc email xác nhận; các tính năng này không cần thiết cho luồng đặt bàn cơ bản và không được giả lập.
- Admin hiện CRUD món và cập nhật trạng thái đặt bàn; chưa có màn hình quản trị người dùng/nhật ký hoạt động.
- Nội dung mô tả nhà hàng/liên hệ và giờ mở cửa là thông tin khởi tạo minh họa, cần xác nhận trước khi đưa lên production.
- Sitemap tại `/sitemap.xml` sinh URL theo hostname hiện tại; `robots.txt` chặn các trang tài khoản/admin và tham chiếu sitemap. Hreflang được xuất cho các ngôn ngữ hỗ trợ. Hãy xác minh hostname/HTTPS trước khi khai báo domain production với công cụ tìm kiếm.

## Kiểm tra nhanh mã nguồn

Trong PowerShell tại thư mục dự án:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { & C:\xampp\php\php.exe -l $_.FullName }
C:\xampp\php\php.exe tests\quality.php
```

`tests/quality.php` kiểm tra 109+ điều kiện độc lập với database (số lượng tăng theo view). Kiểm thử database và các luồng đăng ký/đặt bàn/admin cần Apache + MySQL đang chạy và `.env` đã cấu hình. Với PHP built-in server, chạy `C:\xampp\php\php.exe -S 127.0.0.1:8082 -t . app-entry.php`.
