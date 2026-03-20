
    <section class="site-section">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mb-5">

                    <!-- Page Title -->
                    <div class="text-center mb-4">
                        <h2 class="section-title mb-2">Create Agent Account</h2>
                        <p class="text-muted">Join us and start earning commission</p>
                    </div>

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong><i class="fas fa-exclamation-triangle"></i> Please fix the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif


                    <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" class="p-4 border rounded bg-white shadow-sm">
                        @csrf

                        <!-- First Name -->
                        <div class="row form-group">
                            <div class="col-md-12 mb-3 mb-md-0">
                                <label class="text-black" for="first_name">First Name</label>
                                <input
                                    type="text"
                                    id="first_name"
                                    name="first_name"
                                    class="form-control @error('first_name') is-invalid @enderror"
                                    placeholder="Enter your first name"
                                    value="{{ old('first_name') }}"
                                    required
                                    autofocus
                                    autocomplete="given-name">
                                @error('first_name')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Last Name -->
                        <div class="row form-group">
                            <div class="col-md-12 mb-3 mb-md-0">
                                <label class="text-black" for="last_name">Last Name</label>
                                <input
                                    type="text"
                                    id="last_name"
                                    name="last_name"
                                    class="form-control @error('last_name') is-invalid @enderror"
                                    placeholder="Enter your last name"
                                    value="{{ old('last_name') }}"
                                    required
                                    autocomplete="family-name">
                                @error('last_name')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="row form-group">
                            <div class="col-md-12 mb-3 mb-md-0">
                                <label class="text-black" for="email">Email</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Email address"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="username">
                                @error('email')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Mobile Number -->
                        <div class="row form-group">
                            <div class="col-md-12 mb-3 mb-md-0">
                                <label class="text-black" for="mobile">Mobile Number</label>
                                <input
                                    type="tel"
                                    id="mobile"
                                    name="mobile"
                                    class="form-control @error('mobile') is-invalid @enderror"
                                    placeholder="e.g., 0241234567"
                                    value="{{ old('mobile') }}"
                                    required
                                    pattern="0[0-9]{9}"
                                    maxlength="10"
                                    autocomplete="tel">
                                @error('mobile')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                                <small class="form-text text-muted">
                                    Must be 10 digits starting with 0
                                </small>
                            </div>
                        </div>



                        <div class="row form-group">
                            <div class="col-md-12 mb-3 mb-md-0">
                                <label class="text-black" for="last_name">Username</label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter your username"
                                    value="{{ old('name') }}"
                                    required
                                    autocomplete="family-name">
                                @error('name')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>



                            <div class="row form-group">
                                <div class="col-md-12 mb-3 mb-md-0">
                                    <label class="text-black" for="avatar">Upload your logo(Optional)</label>
                                    <input type="file" id="avatar" name="avatar"
                                        class="form-control @error('avatar') is-invalid @enderror"
                                        accept="image/*"
                                        onchange="previewAvatar(event)">
                                    @error('avatar')
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                        </div>
                                    @enderror
                                    <img id="avatar-preview"
                                        src="{{ asset('assets/images/logo.png') }}"
                                        alt="Preview"
                                        style="margin-top:10px;width:100px;height:100px;object-fit:contain;">
                                </div>
                            </div>





                        <!-- Password -->
                    <div class="row form-group">
            <div class="col-md-12 mb-3 mb-md-0">
                <label class="text-black" for="password">Password</label>
                
                <div class="password-wrapper">
                    <input
                        type="password"
                            id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Password"
                    required
                    autocomplete="new-password">
                
                <span class="password-toggle-icon" onclick="togglePasswordVisibility('password', this)">
                    <i class="fas fa-eye"></i>
                </span>
            </div>

            @error('password')
                <div class="text-danger small mt-2 d-flex align-items-start">
                    <i class="fas fa-exclamation-circle me-2 mt-1"></i> 
                    <span>{{ $message }}</span>
                </div>
            @enderror
        </div>
    </div>

                        <ul id="password-rules" class="mt-2 text-xs space-y-1">
                            <li id="rule-length"    class="text-red-400"><i class="bi bi-x-circle"></i> At least 8 characters</li>
                            <li id="rule-upper"     class="text-red-400"><i class="bi bi-x-circle"></i> One uppercase letter</li>
                            <li id="rule-lower"     class="text-red-400"><i class="bi bi-x-circle"></i> One lowercase letter</li>
                            <li id="rule-number"    class="text-red-400"><i class="bi bi-x-circle"></i> One number</li>
                            <li id="rule-symbol"    class="text-red-400"><i class="bi bi-x-circle"></i> One special character (!@#$...)</li>
                        </ul>


                        <!-- Confirm Password -->
                        <div class="row form-group mb-4">
                            <div class="col-md-12 mb-3 mb-md-0">
                                <label class="text-black" for="password_confirmation">Re-Type Password</label>
                                <div class="password-wrapper">
                                    <input
                                        type="password"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        class="form-control @error('password_confirmation') is-invalid @enderror"
                                        placeholder="Re-type Password"
                                        required
                                        autocomplete="new-password">
                                    <span class="password-toggle-icon" onclick="togglePasswordVisibility('password_confirmation', this)">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="row form-group">
                            <div class="col-md-12">
                                <button type="submit" class="btn px-4 btn-primary text-white">
                                    <i class="fas fa-user-plus"></i> Sign Up
                                </button>
                            </div>
                        </div>

                        <!-- Login Link -->
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <p class="mb-0">
                                    Already have an account?
                                    <a href="{{ route('login') }}" class="text-primary font-weight-bold">
                                        Log In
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
/* Section */
.site-section {
    padding: 3rem 0;
    min-height: 100vh;
    background: #f8f9fa;
}

.section-title {
    font-size: 28px;
    font-weight: 700;
    color: #333;
}

/* Form Styling */
form {
    max-width: 600px;
    margin: 0 auto;
}

.form-control {
    height: 45px;
    border-radius: 4px;
    border: 1px solid #ced4da;
    font-size: 15px;
    padding: 0.5rem 0.75rem;
    transition: border-color 0.3s, box-shadow 0.3s;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.form-control.is-invalid {
    border-color: #dc3545;
    padding-right: calc(1.5em + 0.75rem);
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

.form-group {
    margin-bottom: 1.25rem;
}

label {
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: block;
    color: #333;
}

/* Password Wrapper */
.password-wrapper {
    position: relative;
}

.password-wrapper input {
    padding-right: 45px;
}

.password-toggle-icon {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #6c757d;
    font-size: 18px;
    transition: color 0.3s;
    z-index: 10;
}

.password-toggle-icon:hover {
    color: #495057;
}

/* Invalid Feedback */
.invalid-feedback {
    display: block;
    width: 100%;
    margin-top: 0.25rem;
    font-size: 0.875rem;
    color: #dc3545;
}

/* Button */
.btn-primary {
    background-color: #007bff;
    border-color: #007bff;
    padding: 0.5rem 1.5rem;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s;
}

.btn-primary:hover {
    background-color: #0056b3;
    border-color: #004085;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
}

/* Alert */
.alert {
    border-radius: 4px;
    margin-bottom: 1.5rem;
}

.alert ul {
    padding-left: 1.5rem;
    margin-bottom: 0;
}

.alert-danger {
    background-color: #f8d7da;
    border-color: #f5c6cb;
    color: #721c24;
}

/* Form Text */
.form-text {
    display: block;
    margin-top: 0.25rem;
    font-size: 0.875rem;
    color: #6c757d;
}

/* Responsive */
@media (max-width: 768px) {
    .site-section {
        padding: 2rem 0;
    }

    .section-title {
        font-size: 24px;
    }

    form {
        padding: 1.5rem !important;
    }

    .btn-primary {
        width: 100%;
    }
}

@media (max-width: 576px) {
    .container {
        padding-left: 15px;
        padding-right: 15px;
    }

    form {
        padding: 1rem !important;
    }
}
</style>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Bootstrap JS (if not already included) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Toggle Password Visibility
function togglePasswordVisibility(inputId, icon) {
    const input = document.getElementById(inputId);
    const iconElement = icon.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        iconElement.classList.remove('fa-eye');
        iconElement.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        iconElement.classList.remove('fa-eye-slash');
        iconElement.classList.add('fa-eye');
    }
}

// Mobile Number Formatting
document.addEventListener('DOMContentLoaded', function() {
    const mobileInput = document.getElementById('mobile');

    if (mobileInput) {
        mobileInput.addEventListener('input', function(e) {
            // Remove non-digits
            this.value = this.value.replace(/[^0-9]/g, '');

            // Limit to 10 digits
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10);
            }
        });

        // Real-time validation
        mobileInput.addEventListener('blur', function(e) {
            if (this.value.length > 0 && this.value.length !== 10) {
                this.classList.add('is-invalid');
            } else if (this.value.length === 10 && !this.value.startsWith('0')) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    }

    // Password match validation
    const password = document.getElementById('password');
    const passwordConfirmation = document.getElementById('password_confirmation');

    if (password && passwordConfirmation) {
        passwordConfirmation.addEventListener('input', function() {
            if (this.value !== password.value && this.value.length > 0) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
    }
});

function previewAvatar(event) {
    const [file] = event.target.files;
    if (file) {
        document.getElementById('avatar-preview').src = URL.createObjectURL(file);
    }
}

document.getElementById('password').addEventListener('input', function () {
    const val = this.value;

    const rules = {
        'rule-length': val.length >= 8,
        'rule-upper':  /[A-Z]/.test(val),
        'rule-lower':  /[a-z]/.test(val),
        'rule-number': /[0-9]/.test(val),
        'rule-symbol': /[^A-Za-z0-9]/.test(val),
    };

    Object.entries(rules).forEach(([id, passed]) => {
        const el   = document.getElementById(id);
        const icon = el.querySelector('i');

        if (passed) {
            el.classList.remove('text-danger');
            el.classList.add('text-success');
            icon.className = 'fas fa-check-circle me-1';
        } else {
            el.classList.remove('text-success');
            el.classList.add('text-danger');
            icon.className = 'fas fa-times-circle me-1';
        }
    });
});
</script>