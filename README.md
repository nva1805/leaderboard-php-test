# PHP TEST - Bảng xếp hạng

Bài làm gồm giao diện chọn kỳ, bảng điểm có phân trang, hạng cá nhân và dữ liệu mẫu cho tháng 10 và tháng 12.

## Chạy ứng dụng

Yêu cầu PHP 8+ với `pdo_mysql`, MySQL 8+ hoặc MariaDB 10.6+, và trình duyệt có JavaScript.

1. Tạo database và import lần lượt `schema.sql`, `seed.sql`.
2. Sao chép `.env.example` thành `.env` ở gốc dự án, rồi sửa các giá trị theo database của anh/chị. Có thể đặt các biến môi trường tương ứng. Thêm `DB_PORT` nếu database dùng cổng khác mặc định.
3. Chạy `php -S 127.0.0.1:8000 -t public` từ thư mục dự án và mở `http://127.0.0.1:8000/`. Với Apache hoặc Nginx, đặt document root vào `public/`.

## API

- `GET /api/periods.php` trả danh sách kỳ hiển thị và `default_period_id`.
- `GET /api/leaderboard.php?period_id=3&page=1` trả `items`, `pagination` và `my_rank`. `period_id` bắt buộc, `page` mặc định là `1`.

## Quy tắc, giả định và giải pháp

- Lịch kỳ nằm trong database để có thể thay đổi trước khi phát hành. Thời gian tính theo lịch Việt Nam, bao gồm ngày bắt đầu và ngày kết thúc. Kỳ mặc định ưu tiên kỳ đang diễn ra bắt đầu gần nhất, sau đó đến kỳ đã bắt đầu gần nhất, rồi đến kỳ sắp diễn ra sớm nhất.
- Điểm cao xếp trước. Người cùng điểm đồng hạng theo kiểu `1, 2, 2, 4` và được sắp theo ID để giữ thứ tự ổn định. Mỗi trang có 8 người. Trang vượt giới hạn được đưa về trang cuối, kỳ rỗng trả danh sách rỗng.
- Bản demo chỉ đọc dữ liệu. Hạng cá nhân dùng tài khoản mẫu Bùi Văn C (ID 12) và trả `null` cho `my_rank` khi tài khoản chưa có điểm trong kỳ.
- Tham số sai trả `400`, kỳ ẩn hoặc không tồn tại trả `404`, phương thức ngoài `GET` trả `405`.
- API tính bảng điểm và hạng cá nhân trong cùng một truy vấn để hai phần nhất quán trong mỗi lần tải. Nếu điểm thay đổi giữa hai lần lật trang, người chơi có thể bị trùng hoặc sót.

### Cập nhật điểm khi đang xem

Bản nộp dùng **polling 15 giây**. Trình duyệt gọi lại API của trang đang xem. Giả định người xem có thể chờ đến lần tải kế tiếp để thấy điểm mới. Cách này tận dụng API hiện có, dùng request ngắn và dễ chạy với PHP built-in server.

- Nếu cần cập nhật gần như tức thời, có thể dùng **SSE** để báo cho trình duyệt khi luồng ghi điểm có thay đổi. Trình duyệt nhận thông báo rồi gọi API lấy bảng điểm mới. **WebSocket** phù hợp khi cần trao đổi liên tục theo cả hai chiều.
- Khi lượng người xem tăng, có thể kiểm tra phiên bản điểm của kỳ trước khi tải bảng điểm. Phiên bản tăng trong cùng giao dịch ghi điểm. Cache bảng điểm đã tính theo kỳ và phiên bản giúp nhiều lượt xem dùng chung kết quả xếp hạng.
- **Snapshot** là hướng đề xuất để phân trang nhất quán. Tính bảng điểm theo phiên bản và dùng cùng một `snapshot_id` cho các trang cùng hạng cá nhân trong một lượt xem.
