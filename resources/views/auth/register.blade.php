@extends('layouts.app')

@section('title', 'Register')
@section('page-title', 'Register')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header text-center">
                <h4><i class="fas fa-user-plus"></i> Join Our System</h4>
                <p class="mb-0 text-muted">Create an account to get started</p>
            </div>
            <div class="card-body">
                <!-- Alert Container -->
                <div id="registerAlert"></div>
                
                <form id="registerForm">
                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-user"></i> Full Name *
                        </label>
                        <input type="text" class="form-control" id="name" name="name" required 
                               placeholder="Enter your full name">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Email Address *
                        </label>
                        <input type="email" class="form-control" id="email" name="email" required 
                               placeholder="Enter your email address">
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock"></i> Password *
                        </label>
                        <input type="password" class="form-control" id="password" name="password" required 
                               placeholder="Enter password (min 6 characters)">
                        <div class="form-text">Password must be at least 6 characters long.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">
                            <i class="fas fa-lock"></i> Confirm Password *
                        </label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required 
                               placeholder="Confirm your password">
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg" id="registerBtn">
                            <i class="fas fa-user-plus"></i> Register
                        </button>
                    </div>
                </form>
                
                <div class="text-center mt-3">
                    <p>Already have an account? <a href="{{ route('auth.login') }}">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Handle register form submission
$('#registerForm').submit(function(e) {
    e.preventDefault();
    
    // Check password confirmation
    const password = $('#password').val();
    const passwordConfirmation = $('#password_confirmation').val();
    
    if (password !== passwordConfirmation) {
        $('#registerAlert').html(`
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i> Password confirmation does not match.
            </div>
        `);
        return;
    }
    
    const formData = {
        name: $('#name').val(),
        email: $('#email').val(),
        password: password
    };
    
    showLoading('#registerBtn');
    $('#registerAlert').empty();
    
    $.ajax({
        url: '/api/register',
        method: 'POST',
        data: formData,
        success: function(response) {
            hideLoading('#registerBtn');
            
            if (response.success) {
                // Show success message
                $('#registerAlert').html(`
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> ${response.message}
                        <br><small>Redirecting to login page...</small>
                    </div>
                `);
                
                // Reset form
                $('#registerForm')[0].reset();
                
                // Redirect to login after 1.5 seconds
                setTimeout(function() {
                    window.location.href = '{{ route("auth.login") }}';
                }, 1500);
            }
        },
        error: function(xhr) {
            hideLoading('#registerBtn');
            
            let errorMessage = 'Registration failed';
            let errors = null;
            
            if (xhr.responseJSON) {
                if (xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                if (xhr.responseJSON.errors) {
                    errors = xhr.responseJSON.errors;
                }
            }
            
            let alertHtml = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> ${errorMessage}
            `;
            
            // Display validation errors
            if (errors) {
                alertHtml += '<ul class="mb-0 mt-2">';
                Object.keys(errors).forEach(key => {
                    errors[key].forEach(error => {
                        alertHtml += `<li>${error}</li>`;
                    });
                });
                alertHtml += '</ul>';
            }
            
            alertHtml += '</div>';
            $('#registerAlert').html(alertHtml);
        }
    });
});

// Real-time password confirmation validation
$('#password_confirmation').on('keyup', function() {
    const password = $('#password').val();
    const confirmation = $(this).val();
    
    if (confirmation && password !== confirmation) {
        $(this).addClass('is-invalid');
    } else {
        $(this).removeClass('is-invalid');
    }
});
</script>
@endsection