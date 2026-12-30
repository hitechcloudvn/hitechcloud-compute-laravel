<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Compute cho Laravel: Điều khiển máy chủ HiTechCloud từ controller, hàng đợi và lịch chạy của Laravel"></p>

# HiTechCloud Compute cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud Compute. Gói đăng ký client PHP `hitechcloud/compute-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12, cùng token my.hitechcloud.vn.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-compute-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-compute-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Có gì sau lệnh composer require: Thao tác nguồn; Vòng đời máy ảo; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-compute-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-compute-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/compute-laravel)](https://packagist.org/packages/hitechcloud/compute-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/compute-sdk`](https://github.com/hitechcloudvn/hitechcloud-compute-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/compute-laravel), Laravel tự nhận (auto-discovery):

```bash
composer require hitechcloud/compute-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-compute-config
```

Service provider và facade `HiTechCloudCompute` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_API_URL` | Địa chỉ API (mặc định `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | Khoá API |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

Đặt `HITECHCLOUD_API_URL=ote` để dùng sandbox OTE: đọc trả dữ liệu thật của bạn, ghi chỉ là mô phỏng.

Các mục khác trong `config/hitechcloud-compute.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Compute\ComputeClient;
use HiTechCloud\Laravel\Compute\Facades\Compute;

$result = Compute::client()->services->service();

// hoặc inject client
public function show(ComputeClient $client) { return $client->services->service(); }
```

Lỗi là lớp con của `HiTechCloud\Compute\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `services` | 9 | Liệt kê dịch vụ; Chi tiết dịch vụ; Liệt kê thao tác mà dịch vụ hỗ trợ; Huỷ dịch vụ |
| `cloudVirtualMachine` | 20 | Tuỳ chọn nâng cấp; Yêu cầu nâng cấp; Liệt kê máy ảo; Tạo máy ảo |
| `virtualizorServices` | 5 | Tạm ngưng máy ảo; Mở lại máy ảo; Đặt lại mật khẩu máy ảo; Liệt kê template cài lại |
| `cloudService` | 11 | Tắt máy ảo; Reset máy ảo; Liệt kê IP; Liệt kê dải IP |
| `fibaCloud` | 3 | Trạng thái máy; Thao tác nguồn; Template hệ điều hành |
| `vCloudStackPublicCloud` | 4 | Bật chế độ cứu hộ; Thoát chế độ cứu hộ; Console máy ảo; Mức sử dụng của máy ảo |
| `locationV2` | 4 | Danh sách quốc gia; Danh sách tỉnh/bang; Danh sách thành phố; Thành phố theo tên tỉnh/bang |
| `openClawManagement` | 2 | Trạng thái dịch vụ; Khởi động lại dịch vụ |
| `hiTechCloudProxmox` | 10 | Trạng thái máy; Thao tác nguồn; Liệt kê máy; Liệt kê địa chỉ |
| `hiTechCloudVirtualizor` | 3 | Trạng thái máy; Thao tác nguồn; Băng thông đã dùng |

Mỗi nhóm là một thuộc tính của client, ví dụ `Compute::client()->services`. `php artisan hitechcloud:compute:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-compute-sdk/blob/main/README.vi.md).

## Lệnh Artisan

```bash
php artisan hitechcloud:compute:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:compute:endpoints   # liệt kê 71 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Compute\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
