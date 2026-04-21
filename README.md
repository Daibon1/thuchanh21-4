# Laravel Socialite - Đăng nhập Google & Facebook

<!--
Họ tên: Nguyễn Văn Đại
Mã sinh viên: 23810310422
Lớp: D18CNPM2
-->

## Thông tin sinh viên

| Trường | Thông tin |
|--------|-----------|
| Họ và tên | Nguyễn Văn Đại |
| Mã sinh viên | 23810310422 |
| Lớp | D18CNPM2 |

---

## Giới thiệu

Dự án xây dựng chức năng đăng nhập bằng tài khoản bên thứ ba (Google và Facebook) sử dụng **Laravel** và **Laravel Socialite**. Hệ thống cho phép người dùng đăng nhập nhanh, tự động lưu thông tin vào database và quản lý phiên đăng nhập.

---

## Cài đặt

### Bước 1 — Clone project

```bash
git clone https://github.com/username/socialite-auth.git
cd socialite-auth
```

### Bước 2 — Cài đặt dependencies

```bash
composer install
```

### Bước 3 — Tạo file .env

```bash
cp .env.example .env
php artisan key:generate
```

### Bước 4 — Cấu hình database trong .env

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=social_login
DB_USERNAME=root
DB_PASSWORD=
```

### Bước 5 — Chạy migration

```bash
php artisan migrate
```

### Bước 6 — Khởi động server

```bash
php artisan serve
```

Truy cập: `http://localhost:8000`

---

## Cấu hình Google OAuth

### Bước 1 — Tạo project trên Google Cloud Console

1. Truy cập [console.cloud.google.com](https://console.cloud.google.com)
2. Nhấn **Create Project** → đặt tên → **Create**

### Bước 2 — Tạo OAuth Credentials

1. Vào **APIs & Services** → **Credentials**
2. Nhấn **Create Credentials** → **OAuth 2.0 Client ID**
3. Chọn **Application type**: Web application
4. Trong mục **Authorized redirect URIs**, thêm:
   ```
   http://localhost:8000/auth/google/callback
   ```
5. Nhấn **Create**

### Bước 3 — Lấy Client ID & Client Secret

Sau khi tạo xong, copy **Client ID** và **Client Secret** từ màn hình hiển thị.

### Bước 4 — Thêm vào file .env

```env
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

---

## Cấu hình Facebook OAuth

### Bước 1 — Tạo App trên Facebook Developers

1. Truy cập [developers.facebook.com](https://developers.facebook.com)
2. Nhấn **My Apps** → **Create App**
3. Chọn **"Authenticate and request data from users with Facebook Login"** → **Next**
4. Chọn **"No, I'm not building a game"** → **Next**
5. Đặt tên app → **Create App**

### Bước 2 — Thêm sản phẩm Facebook Login

1. Trong Dashboard, tìm **Facebook Login** → nhấn **Set up**
2. Chọn **Web** → nhập `http://localhost:8000` → **Save**

### Bước 3 — Cấu hình Redirect URI

1. Vào **Facebook Login** → **Settings**
2. Trong mục **Valid OAuth Redirect URIs**, thêm:
   ```
   http://localhost:8000/auth/facebook/callback
   ```
3. Nhấn **Save Changes**

> **Lưu ý:** Ở chế độ Development, Facebook tự động cho phép `http://localhost` nên bước này có thể bỏ qua.

### Bước 4 — Lấy App ID & App Secret

1. Vào **Settings** → **Basic**
2. Copy **App ID** và nhấn **Show** để lấy **App Secret**

### Bước 5 — Thêm vào file .env

```env
FACEBOOK_CLIENT_ID=your_app_id
FACEBOOK_CLIENT_SECRET=your_app_secret
FACEBOOK_REDIRECT_URI=http://localhost:8000/auth/facebook/callback
```

### Bước 6 — Xóa cache và chạy lại

```bash
php artisan config:clear
php artisan cache:clear
php artisan serve
```

---

## Cấu hình .env hoàn chỉnh

```env
APP_NAME=SocialiteAuth
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=social_login
DB_USERNAME=root
DB_PASSWORD=

GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback

FACEBOOK_CLIENT_ID=your_app_id
FACEBOOK_CLIENT_SECRET=your_app_secret
FACEBOOK_REDIRECT_URI=http://localhost:8000/auth/facebook/callback
```

---

## Cấu trúc project

```
app/
├── Http/
│   └── Controllers/
│       └── SocialAuthController.php   # Xử lý redirect & callback
├── Services/
│   └── SocialAuthService.php          # Logic tìm/tạo user
└── Models/
    └── User.php                       # Model user

database/
└── migrations/
    └── ...create_users_table.php      # Migration bảng users

resources/views/
├── auth/
│   └── login.blade.php                # Trang đăng nhập
└── dashboard.blade.php                # Trang sau đăng nhập

routes/
└── web.php                            # Định nghĩa routes
```

---

## Luồng hoạt động

```
Người dùng nhấn "Đăng nhập Google/Facebook"
        ↓
Chuyển hướng đến trang OAuth của provider
        ↓
Người dùng cho phép quyền truy cập
        ↓
Provider callback về ứng dụng kèm token
        ↓
Kiểm tra email trong database
    ├── Đã tồn tại → Đăng nhập luôn
    └── Chưa có   → Tạo tài khoản mới → Đăng nhập
        ↓
Chuyển hướng đến Dashboard
```

---

## Lưu ý

- **Google OAuth**: Hoạt động đầy đủ ở môi trường Development.
- **Facebook OAuth**: Ở chế độ Development, chỉ tài khoản Admin/Developer của app mới đăng nhập được. Để dùng với tài khoản bất kỳ, cần submit app để Facebook review.
- Không bao giờ commit file `.env` lên GitHub — đã được thêm vào `.gitignore`.