<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Pay Connect cho Laravel"></p>

# Showcase: HiTechCloud Pay Connect cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Thanh toán VietQR và webhook đã kiểm chữ ký cho cửa hàng Laravel.

Tải về: [PowerPoint](hitechcloud-payconnect-laravel-vi.pptx) · [PDF](hitechcloud-payconnect-laravel-vi.pdf)

## Bớt nối dây, vẫn client đó

| Trước đây | Với dự án này |
| --- | --- |
| Nhân viên đọc sao kê rồi mới đánh dấu đã trả | Route webhook đánh dấu đơn khi chữ ký hợp lệ |
| Route webhook nào cũng phải tự kiểm chữ ký | Middleware chặn chữ ký sai trước khi code của bạn chạy |
| Không biết cấu hình trên máy chủ mới đã đúng chưa | hitechcloud:payconnect:ping kiểm tra cấu hình và kết nối |

## Gói thêm gì vào Laravel

<img src="images/features-vi.png" alt="Đơn kèm VietQR; Tìm theo mã của bạn; Client lấy từ container; Một tệp cấu hình; Middleware webhook; Lệnh Artisan">

## Từ Composer đến lời gọi đầu tiên

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Nhận sự kiện">

## Các gói và tệp liên quan

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/payconnect-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/payconnect-sdk | Client PHP với 7 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-payconnect.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| hitechcloud.payconnect.webhook | Middleware cho route, kiểm chữ ký webhook |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Cài đặt và kiểm tra

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/payconnect-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-payconnect-config

# .env
HITECHCLOUD_PAYCONNECT_KEY=...
HITECHCLOUD_PAYCONNECT_SECRET=...
HITECHCLOUD_PAYCONNECT_WEBHOOK_SECRET=...

php artisan hitechcloud:payconnect:ping
php artisan hitechcloud:payconnect:endpoints
```

## Cần lưu ý

- **Chỉ là phần mềm đối soát.** Hoàn tiền và chuyển tiền thực hiện ở ngân hàng, không qua API này
- **Gói mặc định.** 60 yêu cầu mỗi phút mỗi khoá, 1.000 đơn mỗi tháng và 2 tài khoản nhận
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-payconnect-laravel-vi.pdf)
