   <section class="site-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="text-center mb-5">
                        <h2 class="section-title mb-3">Sign In</h2>
                        <p class="section-subtitle">Login with your email and password</p>
                    </div>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>Please fix the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST" class="p-4 p-md-5 border rounded shadow-sm bg-white">
                        @csrf

                        <!-- Email -->
                        <div class="row form-group">
                            <div class="col-md-12 mb-3 mb-md-0">
                                <label class="text-black font-weight-bold" for="email">
                                    <i class="fas fa-envelope me-1"></i> Email Address
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Enter your email address"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username">
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="row form-group mb-4">
                            <div class="col-md-12 mb-3 mb-md-0">
                                <label class="text-black font-weight-bold" for="password">
                                    <i class="fas fa-lock me-1"></i> Password
                                </label>
                                <div class="password-wrapper position-relative">
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Enter your password"
                                        required
                                        autocomplete="current-password">
                                    <span class="password-toggle" onclick="togglePassword('password', this)">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="row form-group mb-4">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                                    <label class="form-check-label" for="remember_me">
                                        Remember me
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 text-end">
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-primary">
                                        Forgot password?
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="row form-group">
                            <div class="col-md-12">
                                <button type="submit" class="btn px-5 btn-primary text-white w-100">
                                    <i class="fas fa-sign-in-alt me-2"></i> Log In
                                </button>
                            </div>
                        </div>

                        <!-- Register Link -->
                        <div class="row mt-4">
                            <div class="col-md-12 text-center">
                                <p class="mb-0">
                                   Want to become An Agent?
                                   <a href="#"
                                    onclick="event.preventDefault(); openAgentModal();"
                                    style="display:block; padding:10px 16px; background-color:#007bff; color:#fff; font-weight:600; border-radius:6px; text-decoration:none;">
                                    Create Account
                                    </a>
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>


<style>
/* Section Styling */
.site-section {
    padding: 50px 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
}

.section-title {
    font-size: 32px;
    font-weight: 700;
    color: #333;
}

.section-subtitle {
    color: #666;
    font-size: 16px;
}

/* Form Styling */
.form-control {
    height: 48px;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 15px;
    padding: 0 15px;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15);
}

.form-control.is-invalid {
    border-color: #dc3545;
}

.form-group {
    margin-bottom: 1.5rem;
}

label {
    font-weight: 600;
    margin-bottom: 8px;
    display: block;
}

/* Password Toggle */
.password-wrapper {
    position: relative;
}

.password-wrapper input {
    padding-right: 45px;
}

.password-toggle {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #999;
    font-size: 16px;
    transition: color 0.3s;
}

.password-toggle:hover {
    color: #333;
}

/* Button Styling */
.btn-primary {
    background: #007bff;
    border: none;
    height: 48px;
    font-weight: 600;
    font-size: 16px;
    border-radius: 8px;
    transition: all 0.3s;
}

.btn-primary:hover {
    background: #0056b3;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
}

/* Alert Styling */
.alert {
    border-radius: 8px;
    border: none;
    margin-bottom: 20px;
}

.alert ul {
    padding-left: 20px;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
}

/* Invalid Feedback */
.invalid-feedback {
    display: block;
    margin-top: 0.25rem;
    font-size: 14px;
}

/* Responsive */
@media (max-width: 768px) {
    .site-section {
        padding: 30px 0;
    }

    .section-title {
        font-size: 28px;
    }

    form {
        padding: 20px !important;
    }
}
</style>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Bootstrap JS (if not already included) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function togglePassword(id, icon) {
    const input = document.getElementById(id);
    const iconElement = icon.querySelector('i');

    if (input.type === "password") {
        input.type = "text";
        iconElement.classList.remove('fa-eye');
        iconElement.classList.add('fa-eye-slash');
    } else {
        input.type = "password";
        iconElement.classList.remove('fa-eye-slash');
        iconElement.classList.add('fa-eye');
    }
}
</script>
