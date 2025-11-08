<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pengelolaan Toko')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .sidebar {
            height: 100vh;
            background-color: #f8f9fa;
            padding-top: 20px;
            position: relative;
            display: flex;
            flex-direction: column;
        }
        .main-content {
            padding: 20px;
        }
        .table-actions {
            white-space: nowrap;
        }
        .loading {
            display: none;
        }
        .sidebar-bottom {
            margin-top: auto;
            padding: 20px 0;
        }
        .nav-link.logout-btn {
            background-color: #dc3545;
            color: white !important;
            border-radius: 5px;
            margin: 0 15px;
            text-align: center;
        }
        .nav-link.logout-btn:hover {
            background-color: #c82333;
            color: white !important;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <div>
                    <h5 class="text-center mb-4">
                        <i class="fas fa-box"></i> Menu
                    </h5>
                    @if(!request()->routeIs('auth.*'))
                    <nav class="nav flex-column">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            <i class="fas fa-cube"></i> Products
                        </a>
                        <a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">
                            <i class="fas fa-truck"></i> Suppliers
                        </a>
                        <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                            <i class="fas fa-receipt"></i> Transactions
                        </a>
                    </nav>
                    @else
                    <div class="text-center">
                        <p class="text-muted"><i class="fas fa-lock"></i> Authentication</p>
                    </div>
                    @endif
                </div>
                
                @if(!request()->routeIs('auth.*'))
                <!-- Logout Button at Bottom -->
                <div class="sidebar-bottom">
                    <a class="nav-link logout-btn" href="#" onclick="logout()">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
                @endif
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>@yield('page-title')</h2>
                    <div>
                        @yield('page-actions')
                    </div>
                </div>
                
                <!-- Alerts -->
                <div id="alertContainer"></div>
                
                <!-- Content -->
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <script>
        // Setup CSRF token for all Ajax requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Global functions for displaying alerts
        function showAlert(message, type = 'success') {
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            $('#alertContainer').html(alertHtml);
        }

        // Loading state
        function showLoading(element) {
            $(element).prop('disabled', true).addClass('loading');
        }

        function hideLoading(element) {
            $(element).prop('disabled', false).removeClass('loading');
        }

        // Logout function (use web logout route)
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                // Clear any stored token (if present)
                localStorage.removeItem('auth_token');

                // Submit POST to web logout route with CSRF
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('auth.logout') }}';
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = '_token';
                input.value = token;
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

    @yield('scripts')
</body>
</html>
