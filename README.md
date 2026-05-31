# ATAN - E-Commerce CTF Learning Platform

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=flat-square&logo=javascript)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-CSS-06B6D4?style=flat-square&logo=tailwindcss)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

**Một nền tảng e-commerce tương tác với các lỗ hổng bảo mật có chủ đích để học tập về SQL Injection**

**An interactive e-commerce platform with intentional security vulnerabilities for learning SQL Injection attacks**

</div>

---

## 📋 Mục Lục | Table of Contents

- [Giới Thiệu | About](#-giới-thiệu--about)
- [Tính Năng | Features](#-tính-năng--features)
- [Công Nghệ | Tech Stack](#-công-nghệ--tech-stack)
- [Cài Đặt | Installation](#-cài-đặt--installation)
- [Sử Dụng | Usage](#-sử-dụng--usage)
- [Kiến Trúc | Architecture](#-kiến-trúc--architecture)
- [CTF Challenges](#-ctf-challenges)
- [Hộp Công Cụ | Toolkit](#-hộp-công-cụ--toolkit)
- [Cấu Trúc Dự Án | Project Structure](#-cấu-trúc-dự-án--project-structure)

---

## 🎯 Giới Thiệu | About

**ATAN** là một nền tảng e-commerce mô phỏng một ứng dụng thực tế được xây dựng với Laravel 12, có chứa các lỗ hổng bảo mật **có chủ đích** về SQL Injection. Dự án này được thiết kế cho mục đích **giáo dục** và **học tập** về:

- ✅ Cách phát hiện và khai thác SQL Injection
- ✅ Tầm quan trọng của Prepared Statements
- ✅ Best practices bảo mật trong ứng dụng web
- ✅ Ghi nhật ký kiểm toán và phát hiện tấn công

**ATAN** is an e-commerce platform mimicking a real-world application built with Laravel 12, containing **intentional** SQL Injection vulnerabilities. This project is designed for **educational purposes** to learn about:

- ✅ How to detect and exploit SQL Injection
- ✅ Importance of Prepared Statements
- ✅ Web application security best practices
- ✅ Audit logging and attack detection

---

## 🚀 Tính Năng | Features

### Chức Năng Ứng Dụng | Core Features

| Tính Năng               | Mô Tả                                                     |
| ----------------------- | --------------------------------------------------------- |
| 🏠 **Trang Chủ**        | Hiển thị danh sách sản phẩm nổi bật                       |
| 📦 **Quản Lý Sản Phẩm** | Xem chi tiết, lọc, tìm kiếm sản phẩm                      |
| 🔍 **Tìm Kiếm**         | Tìm kiếm sản phẩm theo tên (vulnerable & secure versions) |
| 🛒 **Giỏ Hàng**         | Thêm/xóa sản phẩm, quản lý số lượng                       |
| 💳 **Đặt Hàng**         | Quy trình thanh toán hoàn chỉnh                           |
| 👤 **Xác Thực**         | Đăng nhập/đăng xuất (vulnerable & secure versions)        |
| ⭐ **Đánh Giá**         | Xem và để lại đánh giá sản phẩm                           |
| 👨‍💼 **Admin Dashboard**  | Xem thống kê, quản lý người dùng, xem logs tấn công       |

### Tính Năng Bảo Mật | Security Features

| Tính Năng                   | Mô Tả                                         |
| --------------------------- | --------------------------------------------- |
| 🔐 **Phiên Bản Vulnerable** | Các endpoint dễ bị tấn công SQL Injection     |
| ✅ **Phiên Bản Secure**     | Các endpoint sử dụng Prepared Statements      |
| 📊 **Attack Logging**       | Ghi nhật ký chi tiết tất cả các cuộc tấn công |
| 🚨 **Detection System**     | Phát hiện và ghi lại các nỗ lực tấn công      |
| 🔍 **Audit Trail**          | Theo dõi hoạt động của người dùng             |

---

## 🛠️ Công Nghệ | Tech Stack

### Backend

- **Laravel 12** - Modern PHP web framework
- **PHP 8.2+** - Server-side language
- **MySQL/PostgreSQL** - Database
- **Eloquent ORM** - Database abstraction

### Frontend

- **Tailwind CSS 4.0** - Utility-first CSS framework
- **Vite 7** - Next generation build tool
- **Bootstrap 5** - Responsive design components
- **JavaScript ES6+** - Client-side interactivity

### Development Tools

- **PHPUnit** - Testing framework
- **Laravel Pint** - Code style fixer
- **Faker** - Test data generation
- **Composer** - PHP package manager
- **npm** - JavaScript package manager

---

## 📥 Cài Đặt | Installation

### Yêu Cầu | Requirements

- PHP 8.2 hoặc cao hơn
- Composer
- Node.js 18+ & npm
- Database (MySQL/PostgreSQL/SQLite)
- Git

### Bước Cài Đặt | Setup Steps

```bash
# 1. Clone repository
git clone <repository-url>
cd atan

# 2. Cài đặt PHP dependencies | Install PHP dependencies
composer install

# 3. Cài đặt JavaScript dependencies | Install JS dependencies
npm install

# 4. Copy file cấu hình | Copy environment file
cp .env.example .env

# 5. Tạo Application Key | Generate app key
php artisan key:generate

# 6. Cấu hình database trong .env
# Configure your database in .env file
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=atan
# DB_USERNAME=root
# DB_PASSWORD=

# 7. Chạy migrations | Run database migrations
php artisan migrate

# 8. Seed database với dữ liệu test | Seed with test data
php artisan db:seed

# 9. Build assets | Build frontend assets
npm run build

# 10. Khởi động development server | Start development server
php artisan serve

# 11. Trong terminal khác, khởi động Vite | In another terminal, start Vite
npm run dev
```

---

## 💻 Sử Dụng | Usage

### Truy Cập Ứng Dụng | Access Application

```
Frontend:  http://localhost:8000
API:       http://localhost:8000/api
Admin:     http://localhost:8000/admin
```

### Tài Khoản Test | Test Accounts

```
👤 Admin Account
Email:    admin@atan.local
Password: password123

👤 User Account
Email:    user@atan.local
Password: password123
```

### Các Endpoint Chính | Main Endpoints

| Endpoint                      | Phương Thức | Mô Tả                                |
| ----------------------------- | ----------- | ------------------------------------ |
| `/`                           | GET         | Trang chủ                            |
| `/products`                   | GET         | Danh sách sản phẩm                   |
| `/products/{slug}`            | GET         | Chi tiết sản phẩm                    |
| `/products/search`            | GET         | Tìm kiếm sản phẩm (secure)           |
| `/products/search/vulnerable` | GET         | Tìm kiếm sản phẩm (vulnerable)       |
| `/login`                      | GET/POST    | Đăng nhập                            |
| `/login/vulnerable`           | POST        | Đăng nhập (SQL Injection vulnerable) |
| `/login/secure`               | POST        | Đăng nhập (Secure version)           |
| `/admin`                      | GET         | Bảng điều khiển admin                |
| `/admin/attack-logs`          | GET         | Xem nhật ký tấn công                 |

---

## 🏗️ Kiến Trúc | Architecture

### Cấu Trúc Thư Mục | Directory Structure

```
ATAN/
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Controllers xử lý logic
│   │   │   ├── AuthController.php
│   │   │   ├── ProductController.php
│   │   │   ├── AdminController.php
│   │   │   └── ...
│   │   └── Middleware/        # Middleware middleware
│   │       ├── QueryLoggingMiddleware.php
│   │       └── AttackLoggingMiddleware.php
│   ├── Models/               # Eloquent Models
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Order.php
│   │   ├── AttackLog.php
│   │   └── ...
│   └── Providers/            # Service Providers
│
├── database/
│   ├── migrations/           # Database migrations
│   ├── seeders/              # Data seeders
│   └── factories/            # Model factories
│
├── resources/
│   ├── views/                # Blade templates
│   │   ├── admin-dashboard.blade.php
│   │   ├── product-list.blade.php
│   │   └── ...
│   ├── css/                  # Stylesheets
│   └── js/                   # JavaScript files
│
├── routes/
│   ├── web.php              # Web routes
│   └── api.php              # API routes
│
├── config/                   # Configuration files
├── storage/                  # File storage
├── tests/                    # Test files
├── public/                   # Public assets
│
├── composer.json             # PHP dependencies
├── package.json              # JavaScript dependencies
├── .env.example              # Environment example
└── README.md                 # This file
```

### Mô Hình Dữ Liệu | Data Models

```
Users (người dùng)
├── id, name, email, password, role, ...

Products (sản phẩm)
├── id, name, slug, description, price, category_id, ...

Categories (danh mục)
├── id, name, description, ...

Orders (đơn hàng)
├── id, user_id, total, status, ...

OrderItems (chi tiết đơn hàng)
├── id, order_id, product_id, quantity, price, ...

Reviews (đánh giá)
├── id, user_id, product_id, rating, comment, ...

AttackLogs (nhật ký tấn công)
├── id, type, payload, detected_at, status, ...

Secrets (cờ CTF)
├── id, flag, location, difficulty, ...
```

---

## 🎮 CTF Challenges

### Challenge 1: Login SQL Injection

**Mục tiêu:** Vượt qua xác thực bằng cách khai thác SQL Injection trong form đăng nhập

**Endpoint:** `POST /login/vulnerable`

**Lỗ Hổng:** String concatenation thay vì Prepared Statements

```php
// VULNERABLE CODE
$query = "SELECT * FROM users WHERE email = '" . $email . "' AND password = '" . $password . "'";
```

**Cách Khai Thác:**

```
Email: admin@atan.local' OR '1'='1
Password: anything
```

### Challenge 2: Search SQL Injection (UNION)

**Mục tiêu:** Trích xuất dữ liệu từ các bảng khác bằng UNION attack

**Endpoint:** `GET /products/search/vulnerable?q=...`

**Cách Khai Thác:**

```
?q=test' UNION SELECT id,email,password,name FROM users--
```

### Challenge 3: Capture Flags

**Mục tiêu:** Tìm và capture các cờ (flags) ẩn trong hệ thống

**Locations:**

- Admin dashboard
- User data through SQLi
- Secrets table

---

## 🧰 Hộp Công Cụ | Toolkit

### Công Cụ Được Khuyến Nghị | Recommended Tools

#### Kiểm Tra SQL Injection

- **SQLMap** - Automated SQL Injection testing tool
- **Burp Suite** - Web security testing platform
- **OWASP ZAP** - Open-source security scanner

#### Phát Triển

- **VS Code** - Code editor
- **Postman/Insomnia** - API testing
- **TablePlus/DBeaver** - Database clients

#### Database

```bash
# Kiểm tra log truy vấn | View query logs
tail -f storage/logs/laravel.log

# Chạy Tinker REPL | Run interactive shell
php artisan tinker

# Xem tất cả queries được thực thi
# View executed queries (trong Tinker)
DB::listen(function ($query) {
    dump($query->sql);
});
```

---

## 🔒 Bảo Mật | Security Notes

### ⚠️ CẢNH BÁO | WARNING

**ATAN chỉ dành cho mục đích giáo dục trong môi trường kiểm thử. KHÔNG sử dụng mã code này trong production!**

**ATAN is for educational purposes in testing environments only. DO NOT use this code in production!**

### Các Lỗ Hổng Có Chủ Đích | Intentional Vulnerabilities

1. **SQL Injection** - Trong login và search
2. **SQL Error Leakage** - Error messages tiết lộ cấu trúc database
3. **Authentication Bypass** - Via SQLi

### Phòng Chống | Mitigation

- ✅ Sử dụng Prepared Statements
- ✅ Input validation & sanitization
- ✅ Output encoding
- ✅ Least privilege principle
- ✅ WAF (Web Application Firewall)

---

## 📊 Giám Sát | Monitoring

### Attack Logs

Tất cả các cuộc tấn công được ghi lại tại:

```
/admin/attack-logs
```

### Database Queries

Xem tất cả queries được thực thi:

```bash
# Enable query logging
tail -f storage/logs/laravel.log | grep "SELECT\|INSERT\|UPDATE\|DELETE"
```

---

## 🤝 Đóng Góp | Contributing

Chúng tôi hoan nghênh các đóng góp! Vui lòng:

1. Fork repository
2. Tạo branch feature (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Mở Pull Request

---

## 📚 Tài Liệu | Documentation

- [ARCHITECTURE.md](ARCHITECTURE.md) - Thiết kế hệ thống chi tiết
- [ARCHITECTURE_QUICK_REFERENCE.md](ARCHITECTURE_QUICK_REFERENCE.md) - Tham chiếu nhanh
- [Laravel Documentation](https://laravel.com/docs)
- [OWASP Top 10](https://owasp.org/www-project-top-ten/)

---

## 📝 License

Dự án này được cấp phép dưới [MIT License](LICENSE).

---

## ❓ FAQ

**Q: Tôi có thể sử dụng mã này trong production không?**
A: KHÔNG! Đây chỉ là một nền tảng học tập có chứa các lỗ hổng bảo mật có chủ đích.

**Q: Làm thế nào để kích hoạt bảo vệ SQL Injection?**
A: Sử dụng các endpoint `/secure` thay vì `/vulnerable` hoặc xem [ARCHITECTURE.md](ARCHITECTURE.md) để hiểu cách sửa chữa.

**Q: Tôi có thể kéo dài bài kiểm tra không?**
A: Có, chỉnh sửa biến `SESSION_LIFETIME` trong `.env` (tính bằng phút).

---

## 📞 Liên Hệ | Contact

- 📧 Email: [your-email@example.com]
- 🐙 GitHub: [your-github-profile]
- 💬 Issues: Báo cáo bugs hoặc đề xuất tính năng

---

<div align="center">

**Học tập về bảo mật web một cách an toàn và có trách nhiệm!**

**Learn web security safely and responsibly!**

Made with ❤️ for educational purposes

</div>
