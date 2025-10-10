# 📬 Postman Collection - Laravel API CRUD

File collection Postman untuk testing API CRUD Product, Supplier, Transaction dengan Laravel Sanctum Authentication.

## 📁 Files yang Tersedia

1. **`postman_collection.json`** - Collection dengan semua endpoint API
2. **`postman_environment.json`** - Environment variables untuk konfigurasi
3. **`README_POSTMAN.md`** - Dokumentasi ini

## 🚀 Cara Import ke Postman

### Step 1: Import Collection
1. Buka Postman
2. Klik **Import** (atau Ctrl+O)
3. Pilih **Upload Files** atau drag & drop file `postman_collection.json`
4. Klik **Import**

### Step 2: Import Environment
1. Klik **Environments** di sidebar kiri
2. Klik **Import**
3. Pilih file `postman_environment.json`
4. Klik **Import**

### Step 3: Set Environment
1. Di kanan atas Postman, pilih environment **"Laravel API Local"**
2. Pastikan `base_url` sudah ter-set ke `http://localhost:8000`

## 🔧 Konfigurasi Base URL

Jika Laravel Anda berjalan di port lain, edit environment variable:
- `base_url`: Ubah sesuai URL Laravel Anda (default: `http://localhost:8000`)

## 🧪 Cara Testing

### 1. Authentication Flow
Jalankan request dalam urutan ini:
1. **Register** - Daftarkan user baru
2. **Login** - Token akan otomatis tersimpan di environment variable `auth_token`
3. **Get User Profile** - Test endpoint yang membutuhkan auth
4. **Logout** - Hapus semua token

### 2. CRUD Flow (Setelah Login)
Urutan testing yang disarankan:
1. **Create Supplier** - ID supplier akan otomatis tersimpan
2. **Create Product** - Menggunakan supplier_id yang tersimpan
3. **Create Transaction** - Menggunakan product_id yang tersimpan
4. **Get All** - Test list endpoint
5. **Get by ID** - Test detail endpoint
6. **Update** - Test update endpoint
7. **Delete** - Test delete endpoint

## 🔐 Authentication

Semua endpoint CRUD membutuhkan Bearer Token yang didapat dari login.
Token akan otomatis tersimpan dan digunakan setelah login berhasil.

## 📊 Environment Variables

| Variable | Description | Auto Set |
|----------|-------------|----------|
| `base_url` | Base URL Laravel API | Manual |
| `auth_token` | Bearer token untuk auth | ✅ Auto (dari login) |
| `supplier_id` | ID supplier terakhir dibuat | ✅ Auto (dari create supplier) |
| `product_id` | ID product terakhir dibuat | ✅ Auto (dari create product) |
| `transaction_id` | ID transaction terakhir dibuat | ✅ Auto (dari create transaction) |

## 📋 Available Endpoints

### Authentication
- `POST /api/register`
- `POST /api/login`
- `GET /api/user`
- `POST /api/logout`

### Suppliers CRUD
- `GET /api/suppliers` - List all
- `POST /api/suppliers` - Create new
- `GET /api/suppliers/{id}` - Show detail
- `PUT /api/suppliers/{id}` - Update
- `DELETE /api/suppliers/{id}` - Delete

### Products CRUD
- `GET /api/products` - List all
- `POST /api/products` - Create new
- `GET /api/products/{id}` - Show detail
- `PUT /api/products/{id}` - Update
- `DELETE /api/products/{id}` - Delete

### Transactions CRUD
- `GET /api/transactions` - List all
- `POST /api/transactions` - Create new
- `GET /api/transactions/{id}` - Show detail
- `PUT /api/transactions/{id}` - Update
- `DELETE /api/transactions/{id}` - Delete

## ⚡ Quick Start

1. Import collection & environment
2. Set environment ke "Laravel API Local"
3. Pastikan Laravel server berjalan: `php artisan serve`
4. Jalankan **Register** request
5. Jalankan **Login** request
6. Mulai testing CRUD endpoints

## 🐛 Troubleshooting

### Token Not Set
Jika token tidak otomatis tersimpan:
1. Pastikan environment "Laravel API Local" sudah dipilih
2. Jalankan ulang request **Login**
3. Check di environment variables apakah `auth_token` sudah terisi

### 401 Unauthorized
- Pastikan sudah login dan token tersimpan
- Check apakah token masih valid (belum expired)
- Jalankan ulang login jika perlu

### Connection Refused
- Pastikan Laravel server berjalan: `php artisan serve`
- Check `base_url` di environment variables
- Pastikan database sudah di-migrate: `php artisan migrate`

## 🔄 Reset Testing Data

Untuk reset semua data testing:
```bash
php artisan migrate:refresh --seed
```

Selamat testing! 🚀