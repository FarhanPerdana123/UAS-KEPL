<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengelolaan Toko - API Backend</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { 
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            max-width: 800px;
            margin: 100px auto;
            padding: 40px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .logo {
            font-size: 48px;
            color: #007bff;
            margin-bottom: 20px;
        }
        .title {
            font-size: 32px;
            color: #333;
            margin-bottom: 20px;
        }
        .subtitle {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
        }
        .info-box {
            background: #e7f3ff;
            border: 1px solid #007bff;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .vue-link {
            display: inline-block;
            background: #42b883;
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin: 10px;
            transition: all 0.3s;
        }
        .vue-link:hover {
            background: #369870;
            transform: translateY(-2px);
            color: white;
        }
        .api-info {
            background: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 20px 0;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-server"></i>
        </div>
        <h1 class="title">Laravel API Backend</h1>
        <p class="subtitle">API server untuk aplikasi Vue.js CRUD</p>
        
        <div class="info-box">
            <h3><i class="fas fa-info-circle"></i> Informasi</h3>
            <p>Vue.js frontend telah dipindahkan ke folder terpisah untuk development yang lebih optimal.</p>
        </div>

        <div class="api-info">
            <h4><i class="fas fa-link"></i> API Endpoints Tersedia:</h4>
            <ul>
                <li><strong>Authentication:</strong> /api/login, /api/register, /api/logout</li>
                <li><strong>Products:</strong> /api/products (GET, POST, PUT, DELETE)</li>
                <li><strong>Suppliers:</strong> /api/suppliers (GET, POST, PUT, DELETE)</li>
                <li><strong>Transactions:</strong> /api/transactions (GET, POST, PUT, DELETE)</li>
            </ul>
        </div>

        <div>
            <h3><i class="fas fa-rocket"></i> Akses Aplikasi Vue.js</h3>
            <p>Untuk menggunakan aplikasi frontend, jalankan Vue.js development server:</p>
            <a href="http://localhost:5173" target="_blank" class="vue-link">
                <i class="fab fa-vuejs"></i> Buka Vue.js App
            </a>
        </div>

        <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; color: #666;">
            <p><i class="fas fa-code"></i> Laravel {{ app()->version() }} | API Server Running</p>
        </div>
    </div>
</body>
</html>

