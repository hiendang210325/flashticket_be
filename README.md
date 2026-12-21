# FlashTicket API

Backend Laravel 13 cho FlashTicket. API đọc danh sách và chi tiết sự kiện từ PostgreSQL trên Neon để cung cấp cho React.

## Cài lần đầu

Cần PHP 8.3 trở lên, Composer 2 và extension `pdo_pgsql` với libpq 14 trở lên. Dùng `php --ri pdo_pgsql` để kiểm tra phiên bản libpq của PHP đang chạy. Chạy các lệnh PowerShell sau từ thư mục `server` trên máy mới.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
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
| `GET /api/events` | Mảng sự kiện theo thứ tự thời gian bắt đầu. |
| `GET /api/events/{slug}` | Chi tiết một sự kiện hoặc HTTP `404`. |
| `GET /up` | Trạng thái khởi động của Laravel. |

Ví dụ mở `http://127.0.0.1:8000/api/events/dem-nhac-ben-song` để xem JSON của sự kiện. API dùng slug làm `id` công khai. Trường `startsAt` là ISO 8601 theo UTC và `price` là số nguyên VND, với `0` biểu thị miễn phí.

## Bắt đầu sửa ở đâu

| Vị trí | Nội dung |
| --- | --- |
| `routes/api.php` | Ánh xạ URL tới controller. |
| `app/Http/Controllers/EventController.php` | Đọc danh sách và chi tiết từ cơ sở dữ liệu. |
| `app/Models/Event.php` | Model Eloquent và kiểu dữ liệu của sự kiện. |
| `app/Http/Resources/EventResource.php` | Chuyển dữ liệu của model sang JSON mà React dùng. |
| `database/migrations/` và `database/seeders/` | Cấu trúc bảng và dữ liệu mẫu. |

Chạy `composer test` để kiểm tra API bằng SQLite trong bộ nhớ. Các bài test cần extension `pdo_sqlite` và dùng cơ sở dữ liệu riêng. Chạy `composer lint` để kiểm tra định dạng PHP bằng Pint.
