# Dự án Quản lý Bệnh nhân - Lab 6 (Cơ chế Auth & MVC)

## 1. Cấu trúc Folder thư mục
- `app/` : Chứa mã nguồn chính (Controllers, Repositories, Views, Core,..)
- `public/` : Thư mục chạy công khai, chứa file `index.php` điều hướng.

## 2. Hướng dẫn tạo Database (DB)
1. Mở phpMyAdmin, tạo một database mới tên là: `clinic_crm_db`
2. Tạo bảng `patients` gồm các trường: `id` (INT, AI), `full_name` (VARCHAR), `email` (VARCHAR, UNIQUE), `phone` (VARCHAR), `created_at` (TIMESTAMP).

## 3. Cách chạy Server
- Bật XAMPP (Apache và MySQL).
- Đặt thư mục dự án vào `xampp/htdocs/lab6`.
- Truy cập đường dẫn danh sách gốc: `http://localhost/lab6/public/index.php/patients`

## 4. Tài khoản Đăng nhập Demo
- **Tên đăng nhập:** `admin`
- **Mật khẩu:** `123456`

## 5. Danh sách Tuyến đường (Route Table)
| Method | URI | Chức năng | Trạng thái bảo mật |
|---|---|---|---|
| GET | `/patients` | Xem danh sách bệnh nhân | Bắt buộc Đăng nhập |
| GET | `/login` | Hiển thị Form Đăng nhập | Công khai |
| POST | `/login` | Xử lý logic Đăng nhập | Công khai |
| GET | `/logout` | Đăng xuất, xóa phiên làm việc | Công khai |

## 6. Lưu ý Debug / Prod
- Hệ thống đã tích hợp bộ tự động nạp Class thuần `spl_autoload_register` trong file `public/index.php` để xử lý lỗi thiếu hoặc chưa cấu hình Composer trên môi trường chạy (`Warning: Failed to open stream`).