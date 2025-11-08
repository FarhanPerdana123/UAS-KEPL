# Vue.js CRUD Application - Standalone Version

## 🎯 Overview

Aplikasi Vue.js CRUD ini telah berhasil dipindahkan dari integrasi Laravel ke standalone Vue.js application. Aplikasi ini dapat berjalan secara independen dan berkomunikasi dengan Laravel API backend.

## 🚀 Cara Menjalankan

### Prerequisites
- Node.js v16+ installed
- Laravel API backend running di `http://localhost:8000`

### Step 1: Install Dependencies
```bash
cd vue-crud
npm install
```

### Step 2: Development Mode (dengan Hot Reload)
```bash
npm run dev
```
Aplikasi akan berjalan di `http://localhost:3000`

### Step 3: Production Build
```bash
npm run build
npm run preview
```

## 📱 Features

### 🔐 Authentication System
- ✅ User Login dengan email/password
- ✅ User Registration dengan validation
- ✅ Token-based authentication (localStorage)
- ✅ Auto logout jika token expired
- ✅ Route protection untuk authenticated users

### 📊 CRUD Management
- ✅ **Products Management**: Create, Read, Update, Delete products
- ✅ **Suppliers Management**: Manage supplier information
- ✅ **Transactions Management**: Handle business transactions
- ✅ **Real-time updates** setelah operations
- ✅ **Form validation** dengan error display
- ✅ **Loading states** dan user feedback

## 🔗 API Integration

Aplikasi ini berkomunikasi dengan Laravel API backend yang harus berjalan di `http://localhost:8000`.

Base URL API dapat diubah di file `src/services/api.js`:
```javascript
baseURL: 'http://localhost:8000/api'
```

## 🎉 Testing Aplikasi

1. **Start Laravel backend**: `php artisan serve` (di project Laravel)
2. **Start Vue frontend**: `npm run dev` (di folder vue-crud)
3. **Access**: `http://localhost:3000`
4. **Test semua functionality**: Login, Register, CRUD operations

Selamat menggunakan aplikasi Vue.js CRUD yang sudah standalone! 🚀
