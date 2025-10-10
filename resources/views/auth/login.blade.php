@extends('layouts.app')

@section('title', 'Login')
@section('page-title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header text-center">
                <h4><i class="fas fa-sign-in-alt"></i> Welcome Back!</h4>
                <p class="mb-0 text-muted">Please login to access the Shop Management</p>
            </div>
            <div class="card-body">
                <!-- Alert Container -->
                <div id="loginAlert"></div>
                
                <form id="loginForm">
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Email Address *
                        </label>
                        <input type="email" class="form-control" id="email" name="email" required 
                               placeholder="Enter your email">
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock"></i> Password *
                        </label>
                        <input type="password" class="form-control" id="password" name="password" required 
                               placeholder="Enter your password">
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg" id="loginBtn">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </div>
                </form>
                
                <div class="text-center mt-3">
                    <p>Don't have an account? <a href="{{ route('auth.register') }}">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Handle login form submission
$('#loginForm').submit(function(e) {
    e.preventDefault();
    
    const formData = {
        email: $('#email').val(),
        password: $('#password').val()
    };
    
    showLoading('#loginBtn');
    $('#loginAlert').empty();
    
    $.ajax({
        url: '/api/login',
        method: 'POST',
        data: formData,
        success: function(response) {
            hideLoading('#loginBtn');
            
            if (response.success) {
                // Store token in localStorage for future requests
                localStorage.setItem('auth_token', response.data.token);
                
                // Show success message
                $('#loginAlert').html(`
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> ${response.message}
                        <br><small>Redirecting to ${response.data.redirect_to}...</small>
                    </div>
                `);
                
                // Redirect after 1.5 seconds
                setTimeout(function() {
                    window.location.href = '/web/products';
                }, 1500);
            }
        },
        error: function(xhr) {
            hideLoading('#loginBtn');
            
            let errorMessage = 'Login failed';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            }
            
            $('#loginAlert').html(`
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> ${errorMessage}
                </div>
            `);
        }
    });
});
</script>
@endsection