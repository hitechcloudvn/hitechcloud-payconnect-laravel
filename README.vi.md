<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Pay Connect cho Laravel: Thanh toán VietQR và webhook đã kiểm chữ ký cho cửa hàng Laravel"></p>

# HiTechCloud Pay Connect cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud Pay Connect. Gói đăng ký client PHP `hitechcloud/payconnect-sdk` vào container, kèm tệp cấu hình, facade, middleware webhook và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12, cùng khoá API.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-payconnect-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-payconnect-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Gói thêm gì vào Laravel: Đơn kèm VietQR; Tìm theo mã của bạn; Client lấy từ container; Một tệp cấu hình; Middleware webhook; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Nhận sự kiện"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-payconnect-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-payconnect-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/payconnect-laravel)](https://packagist.org/packages/hitechcloud/payconnect-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/payconnect-sdk`](https://github.com/hitechcloudvn/hitechcloud-payconnect-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/payconnect-laravel), Laravel tự nhận (auto-discovery):

```bash
composer require hitechcloud/payconnect-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-payconnect-config
```

Service provider và facade `HiTechCloudPayconnect` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_PAYCONNECT_URL` | Địa chỉ API (mặc định `https://payconnect-api.hitechcloud.vn/v1`) |
| `HITECHCLOUD_PAYCONNECT_KEY` | Khoá API |
| `HITECHCLOUD_PAYCONNECT_SECRET` | Secret ký request |
| `HITECHCLOUD_PAYCONNECT_WEBHOOK_SECRET` | Secret ký webhook |
| `HITECHCLOUD_PAYCONNECT_WEBHOOK_TOLERANCE` | Độ trễ tối đa của webhook, giây (mặc định 300) |
| `HITECHCLOUD_PAYCONNECT_TIMEOUT`, `HITECHCLOUD_PAYCONNECT_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

Các mục khác trong `config/hitechcloud-payconnect.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Payconnect\PayconnectClient;
use HiTechCloud\Laravel\Payconnect\Facades\Payconnect;

$result = Payconnect::client()->transactions->listTransactions();

// hoặc inject client
public function show(PayconnectClient $client) { return $client->transactions->listTransactions(); }
```

Lỗi là lớp con của `HiTechCloud\Payconnect\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `orders` | 5 | Tạo đơn chờ thanh toán kèm VietQR; Tìm đơn theo order_ref của bạn; Chi tiết đơn; Chi tiết đơn kèm ảnh VietQR qr_png_base64 |
| `transactions` | 1 | Giao dịch đã đối soát |
| `banks` | 1 | Danh sách ngân hàng |

Mỗi nhóm là một thuộc tính của client, ví dụ `Payconnect::client()->orders`. `php artisan hitechcloud:payconnect:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-payconnect-sdk/blob/main/README.vi.md).

## Webhook

```php
Route::post('/webhooks/payconnect', function (Illuminate\Http\Request $request) {
    $event = $request->attributes->get('hitechcloud_webhook');
    // ...
    return response()->json(['ok' => true]);
})->middleware('hitechcloud.payconnect.webhook');
```

Bỏ route này khỏi kiểm tra CSRF. Chữ ký sai trả `401 {"ok":false,"error":"invalid_signature"}` và code của bạn không chạy.

Sự kiện: `order.paid`, `order.partial`, `order.overpaid`, `transaction.review`, `ping`.

## Lệnh Artisan

```bash
php artisan hitechcloud:payconnect:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:payconnect:endpoints   # liệt kê 7 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Payconnect\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
