# FlashTicket API

Backend Laravel 13 cho FlashTicket. API đọc danh sách và chi tiết sự kiện từ PostgreSQL trên Neon để cung cấp cho React.

## Cài lần đầu

Cần PHP 8.3 trở lên, Composer 2 và extension `pdo_pgsql` với libpq 14 trở lên. Dùng `php --ri pdo_pgsql` để kiểm tra phiên bản libpq của PHP đang chạy. Chạy các lệnh PowerShell sau từ thư mục `server` trên máy mới.

```powershell
composer install
if (-not (Test-Path -LiteralPath .env)) {
    @(
        'APP_ENV=local'
        'APP_KEY='
        'APP_URL=http://127.0.0.1:8000'
        'CORS_ALLOWED_ORIGINS=http://localhost:5173,http://127.0.0.1:5173'
    ) | Set-Content -LiteralPath .env -Encoding ascii
    php artisan key:generate
}
```

## Kết nối Neon

Chạy `neon deploy` từ thư mục gốc FlashTicket để cập nhật biến kết nối của branch đang liên kết vào `server/.env`. Laravel dùng `DATABASE_URL` qua pooler cho các request API và `DATABASE_URL_UNPOOLED` cho migration. `DB_URL` là tùy chọn ghi đè khi cần dùng chuỗi kết nối được cấu hình thủ công. Các chuỗi này chứa mật khẩu và chỉ dùng ở backend. [Hướng dẫn Neon cho Laravel](https://neon.com/docs/guides/laravel)

Sau khi lưu `.env`, chạy các lệnh sau để tạo bảng và kiểm tra trạng thái migration.

```powershell
php artisan config:clear
php artisan migrate
php artisan migrate:status
```

Trên branch phát triển, chạy `php artisan db:seed` nếu cần ba sự kiện mẫu. Chạy lại seeder sẽ cập nhật các sự kiện mẫu theo slug.

## Chạy cùng React

Trong `server`, chạy `php artisan serve --host=127.0.0.1 --port=8000`.

Trong `.env` của `clients`, đặt `VITE_API_BASE_URL=http://127.0.0.1:8000/api`. Sau đó chạy `npm run dev` trong `clients` hoặc khởi động lại Vite nếu đang chạy. Laravel cho phép hai origin Vite mặc định ở cổng `5173`. Nếu Vite chạy trên địa chỉ hoặc cổng khác, thêm origin tương ứng vào `CORS_ALLOWED_ORIGINS` trong `server/.env`.

| Endpoint | Kết quả |
| --- | --- |
| `POST /api/auth/register` | Tạo tài khoản bằng họ tên, email, số điện thoại và mật khẩu. |
| `GET /api/events` | Mảng sự kiện theo thứ tự thời gian bắt đầu. |
| `GET /api/events/{slug}` | Chi tiết một sự kiện hoặc HTTP `404`. |
| `GET /up` | Trạng thái khởi động của Laravel. |

Ví dụ mở `http://127.0.0.1:8000/api/events/dem-nhac-ben-song` để xem JSON của sự kiện. API dùng slug làm `id` công khai. Trường `startsAt` là ISO 8601 theo UTC và `price` là số nguyên VND, với `0` biểu thị miễn phí.

## API đăng ký tài khoản

Sau khi chạy migration và khởi động Laravel, gửi yêu cầu sau bằng Postman.

```http
POST http://127.0.0.1:8000/api/auth/register
Content-Type: application/json
Accept: application/json

{
  "name": "Nguyễn Minh Anh",
  "email": "minh.anh@example.com",
  "phone": "0901234567",
  "password": "VeNhanh2026!"
}
```

Ví dụ phản hồi `201 Created`.

```json
{
  "user": {
    "id": 1,
    "name": "Nguyễn Minh Anh",
    "email": "minh.anh@example.com",
    "phone": "0901234567"
  }
}
```

- `name` dài 2–255 ký tự. `email` được lưu bằng chữ thường và phải duy nhất.
- `phone` là chuỗi gồm 9–15 chữ số, có thể bắt đầu bằng dấu `+`. API loại bỏ dấu cách, dấu chấm, dấu gạch nối và dấu ngoặc trước khi lưu.
- `password` có tối thiểu 8 ký tự và tối đa 72 byte. [Giới hạn mật khẩu bcrypt](https://www.php.net/manual/en/function.password-hash.php)
- HTTP `422` trả lỗi theo trường trong `errors`, gồm cả trường hợp email đã đăng ký.
- HTTP `429` được trả khi vượt 5 yêu cầu đăng ký mỗi phút từ cùng IP.

## Bắt đầu sửa ở đâu

| Vị trí | Nội dung |
| --- | --- |
| `routes/api.php` | Ánh xạ URL tới controller. |
| `app/Http/Controllers/EventController.php` | Đọc danh sách và chi tiết từ cơ sở dữ liệu. |
| `app/Models/Event.php` | Model Eloquent và kiểu dữ liệu của sự kiện. |
| `app/Http/Resources/EventResource.php` | Chuyển dữ liệu của model sang JSON mà React dùng. |
| `database/migrations/` và `database/seeders/` | Cấu trúc bảng và dữ liệu mẫu. |

Chạy `composer test` để kiểm tra API bằng SQLite trong bộ nhớ. Các bài test cần extension `pdo_sqlite` và dùng cơ sở dữ liệu riêng. Chạy `composer lint` để kiểm tra định dạng PHP bằng Pint.
