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
                
                <!-- Show validation errors -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div><i class="fas fa-exclamation-circle"></i> {{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                
                <form id="registerForm" action="{{ route('auth.web-register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-user"></i> Full Name *
                        </label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" required 
                               placeholder="Enter your full name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Email Address *
                        </label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" required 
                               placeholder="Enter your email address">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock"></i> Password *
                        </label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" required 
                               placeholder="Enter password (min 6 characters)">
                        <div class="form-text">Password must be at least 6 characters long.</div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
// Handle register form submission with client-side password confirmation check
$('#registerForm').submit(function(e) {
    
    // Check password confirmation
    const password = $('#password').val();
    const passwordConfirmation = $('#password_confirmation').val();
    
    if (password !== passwordConfirmation) {
        e.preventDefault(); // Only prevent if passwords don't match
        $('#registerAlert').html(`
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i> Password confirmation does not match.
            </div>
        `);
        return false;
    }
    
    // If passwords match, allow normal form submission to web route
    console.log('Password confirmation matches, submitting form normally');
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