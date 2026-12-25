# FlashTicket — Nền tảng đặt vé sự kiện trực tuyến

FlashTicket giúp người tham dự khám phá sự kiện, chọn ghế trên sơ đồ và trải nghiệm luồng đặt vé trực tuyến. Người dùng có thể tìm concert, lễ hội hoặc các sự kiện khác theo địa điểm và thể loại, xem thông tin đơn hàng rồi mở vé điện tử mẫu ngay trên trình duyệt.

- **Website** · *Bổ sung sau khi triển khai*
- **Video demo** · *Bổ sung sau*

## Tác giả và vai trò

**Đặng Văn Hiền — Full-stack Developer**

- **Frontend** · Xây dựng giao diện React cho danh sách sự kiện, sơ đồ ghế, thanh toán mô phỏng, vé điện tử và các màn hình tài khoản.
- **Backend** · Xây dựng REST API Laravel để đọc dữ liệu sự kiện và tạo tài khoản. Thiết kế bảng, viết migration và tạo dữ liệu mẫu trên PostgreSQL.
- **Kiểm thử và CI** · Viết kiểm thử API cho danh sách sự kiện và đăng ký tài khoản. Thiết lập GitHub Actions để chạy kiểm tra mã, build frontend và kiểm tra migration backend.

## Chức năng

| Chức năng | Phạm vi hiện tại |
| --- | --- |
| Khám phá sự kiện | Xem danh sách, tìm bằng từ khóa và lọc theo thể loại hoặc địa điểm. Danh sách có thể lấy dữ liệu từ API Laravel hoặc chạy với dữ liệu mẫu. |
| Chọn ghế | Xem trang chi tiết mẫu, chuyển khu vực, chọn ghế trên sơ đồ và xem chi phí theo lựa chọn. |
| Đặt vé và thanh toán | Nhập thông tin người nhận, chọn phương thức và xác nhận đơn trong luồng mô phỏng trên React. |
| Vé của tôi | Xem danh sách vé và giao diện QR minh họa. Đơn đặt thử được lưu trong trình duyệt bằng `localStorage`. |
| Đăng ký và đăng nhập | Có giao diện cho cả hai luồng. API đăng ký đã lưu tài khoản vào PostgreSQL và hiện có thể thử trực tiếp bằng Postman. Các form React đang chạy ở chế độ minh họa. |

## Điểm nổi bật

- **Trải nghiệm chọn ghế trực quan.** Sơ đồ thể hiện trạng thái ghế và cập nhật tóm tắt đơn hàng ngay khi người dùng đổi khu vực hoặc thay đổi ghế.
- **Danh sách dễ chia sẻ và trình diễn.** Bộ lọc nằm trong query string để có thể mở lại cùng kết quả. Chế độ dữ liệu mẫu cho phép chạy frontend độc lập.
- **Đăng ký có kiểm tra ở máy chủ.** Laravel chuẩn hóa email, kiểm tra trùng, băm mật khẩu bằng bcrypt và giới hạn tần suất gửi yêu cầu.
- **Kiểm tra tự động trước khi phát hành.** CI frontend chạy Oxlint và build Vite. CI backend chạy Pint, PHPUnit và kiểm tra migration cùng dữ liệu mẫu trên PostgreSQL tạm.

## Công nghệ và mã nguồn

| Thành phần | Công nghệ | Cách dùng trong FlashTicket |
| --- | --- | --- |
| Giao diện | JavaScript (JSX), React 19, Tailwind CSS 4, Lucide React | Xây dựng các màn hình, sơ đồ ghế tương tác và giao diện thích ứng với kích thước màn hình. |
| Điều hướng và API | React Router 7, Fetch API, JSON | Điều hướng giữa các trang, lưu bộ lọc trong URL và gọi API danh sách sự kiện. |
| Backend | PHP 8.3+, Laravel 13, REST API, Eloquent ORM | Xử lý yêu cầu đăng ký và truy vấn dữ liệu sự kiện. |
| Cơ sở dữ liệu | PostgreSQL trên Neon, PDO PostgreSQL (`pdo_pgsql`) | Lưu sự kiện và tài khoản. Dùng Laravel Migrations để quản lý cấu trúc bảng. |
| Mật khẩu | Laravel Hash, bcrypt | Băm mật khẩu trước khi lưu tài khoản mới. |
| Dữ liệu demo | Web Storage API (`localStorage`) | Lưu đơn đặt vé mô phỏng trong trình duyệt. |
| Công cụ phát triển | Node.js, npm, Vite, Composer, Postman | Cài thư viện, chạy và build frontend, thử các endpoint Laravel. |
| Kiểm thử và CI | PHPUnit, SQLite trong bộ nhớ, Laravel Pint, Oxlint, GitHub Actions | Kiểm thử REST API, kiểm tra mã nguồn, build frontend và chạy migration trên PostgreSQL tạm trong CI. |

- [Repo frontend](https://github.com/hiendang210325/flashticket_fe)
- [Repo backend](https://github.com/hiendang210325/flashticket_be)

## Chạy thử trên máy

### Frontend

Chạy trong repo frontend với Node.js 22.12 trở lên.

```sh
npm ci
npm run dev
```

Mở URL Vite in ra, vào danh sách sự kiện, chọn ghế, hoàn tất đặt vé mô phỏng rồi mở **Vé của tôi**. Để dùng danh sách từ Laravel, đặt `VITE_API_BASE_URL=http://127.0.0.1:8000/api` trong `.env.local` của frontend và khởi động lại Vite.

### Backend

Chạy trong repo backend với PHP 8.3+, Composer 2 và extension `pdo_pgsql` dùng libpq 14 trở lên. Kiểm tra driver bằng `php --ri pdo_pgsql`.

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

Đặt `DATABASE_URL` của PostgreSQL trên Neon vào `.env` cho môi trường phát triển. Có thể dùng `DB_URL` để chỉ định kết nối PostgreSQL khác. Nếu Vite chạy trên cổng khác, thêm origin tương ứng vào `CORS_ALLOWED_ORIGINS`. Git bỏ qua `.env` để thông tin kết nối được giữ trên máy phát triển.

```powershell
php artisan config:clear
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

### API để thử bằng Postman

| Endpoint | Mục đích |
| --- | --- |
| `GET /api/events` | Lấy danh sách sự kiện theo thời gian bắt đầu. |
| `GET /api/events/{slug}` | Lấy chi tiết sự kiện theo slug. |
| `POST /api/auth/register` | Tạo tài khoản từ `name`, `email`, `phone` và `password`. |
| `GET /up` | Kiểm tra Laravel đã khởi động. |

```http
POST http://127.0.0.1:8000/api/auth/register
Accept: application/json
Content-Type: application/json

{
  "name": "Nguyễn Minh Anh",
  "email": "minh.anh@example.com",
  "phone": "0901234567",
  "password": "VeNhanh2026!"
}
```

Đăng ký thành công trả `201 Created` cùng thông tin tài khoản. Dữ liệu sai hoặc email trùng trả `422` với lỗi theo trường trong `errors`. Gửi quá 5 yêu cầu đăng ký mỗi phút từ cùng IP trả `429`.

Dùng `composer lint` và `composer test` để kiểm tra backend. Bộ test cần extension `pdo_sqlite`. Dùng `npm run lint` và `npm run build` để kiểm tra frontend.

## Hướng phát triển tiếp

1. Kết nối form đăng ký với API, triển khai đăng nhập và phân quyền.
2. Lưu ghế, đơn đặt vé và vé vào cơ sở dữ liệu, đồng thời xử lý trường hợp nhiều người chọn cùng ghế.
3. Tích hợp cổng thanh toán và xác minh QR khi check-in.
