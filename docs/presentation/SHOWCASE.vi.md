<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Compute cho Laravel"></p>

# Showcase: HiTechCloud Compute cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Điều khiển máy chủ HiTechCloud từ controller, hàng đợi và lịch chạy của Laravel.

Tải về: [PowerPoint](hitechcloud-compute-laravel-vi.pptx) · [PDF](hitechcloud-compute-laravel-vi.pdf)

## Một chỗ duy nhất cho client API

| Trước đây | Với dự án này |
| --- | --- |
| Việc khởi động lại mỗi đêm nằm trong một script riêng | Job theo lịch của Laravel dùng chung client với phần còn lại của ứng dụng |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |

## Có gì sau lệnh composer require

<img src="images/features-vi.png" alt="Thao tác nguồn; Vòng đời máy ảo; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Gói nằm ở đâu trong ứng dụng

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Từng phần và nhiệm vụ

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/compute-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/compute-sdk | Client PHP với 71 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-compute.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Đưa vào chạy

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/compute-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-compute-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:compute:ping
php artisan hitechcloud:compute:endpoints
```

## Giới hạn cần tính trước

- **Thao tác tuỳ nền tảng.** Gọi serviceMethods trước: không phải dịch vụ nào cũng hỗ trợ mọi thao tác
- **Xoá và cài lại là mất dữ liệu.** Các hàm đánh dấu nguy hiểm sẽ xoá dữ liệu hoặc tốn tiền trên môi trường thật
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-compute-laravel-vi.pdf)
