


{{-- Your existing category section code --}}
<section class="category-section">
    <h2 class="category-title">Shop by Category</h2>
    <p class="category-subtitle">
        Choose the best network category and buy reliable data instantly.
    </p>

    {{-- Display Alert Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Error!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i>
            <strong>Info:</strong> {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Display Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="category-grid">
        @forelse($categories as $category)
            <a href="javascript:void(0);"
               class="category-card category-active"
               data-bs-toggle="modal"
               data-bs-target="#orderModal{{ $category->id }}">

                <div class="category-img-box">
                    <img
                        src="{{ $category->image
                            ? asset('assets/images/categories/' . $category->image)
                            : asset('assets/images/default-category.webp') }}"
                        alt="{{ $category->name }}"
                        loading="lazy">
                </div>

                <div class="category-info">
                    <h3>{{ $category->name }}</h3>
                    <div class="cat-bottom">
                        <span class="cat-badge in-stock">BUY NOW</span>
                    </div>
                </div>
            </a>

            {{-- Order Modal --}}
            <div class="modal fade" id="orderModal{{ $category->id }}" tabindex="-1"
                 aria-labelledby="orderModalLabel{{ $category->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 shadow-lg border-0">

                        {{-- Modal Header --}}
                        <div class="modal-header bg-primary text-white border-0">
                            <h5 class="modal-title d-flex align-items-center" id="orderModalLabel{{ $category->id }}">
                                <i class="bi bi-cart-check-fill me-2"></i>
                                Order {{ $category->name }}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        {{-- Modal Body --}}
                        <div class="modal-body p-4">
                            <form action="{{ route('orders.store') }}"
                                  method="POST"
                                  id="orderForm{{ $category->id }}"
                                  class="needs-validation"
                                  novalidate>
                                @csrf
                                <input type="hidden" name="category_id" value="{{ $category->id }}">

                                {{-- Hidden referral code field --}}
                                <input type="hidden" name="referral_code" value="{{ $referralCode }}">

                                {{-- Beneficiary Number Field --}}
                                <div class="mb-4">
                                    <label for="beneficiary{{ $category->id }}" class="form-label fw-semibold">
                                        <i class="bi bi-phone-fill text-primary me-1"></i>
                                        Beneficiary Number
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="tel"
                                        class="form-control form-control-lg @error('beneficiary_number') is-invalid @enderror"
                                        id="beneficiary{{ $category->id }}"
                                        name="beneficiary_number"
                                        placeholder="e.g., 0241234567"
                                        pattern="0[0-9]{9}"
                                        maxlength="10"
                                        required
                                        value="{{ old('beneficiary_number') }}"
                                        autocomplete="tel">

                                    <div class="invalid-feedback">
                                        Please enter a valid 10-digit phone number starting with 0.
                                    </div>

                                    <small class="form-text text-muted">
                                        <i class="bi bi-info-circle"></i>
                                        The number must match the selected network
                                    </small>
                                </div>

                                {{-- Product Selection Field --}}
                                <div class="mb-4">
                                    <label for="product{{ $category->id }}" class="form-label fw-semibold">
                                        <i class="bi bi-box-seam-fill text-primary me-1"></i>
                                        Select Package
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select form-select-lg @error('product_id') is-invalid @enderror"
                                            id="product{{ $category->id }}"
                                            name="product_id"
                                            required>
                                        <option value="">-- Choose your package --</option>
                                        @foreach($category->products as $product)
                                            <option value="{{ $product->id }}"
                                                    data-price="{{ $product->price }}"
                                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                                {{ $product->name }} - GHS {{ number_format($product->price, 2) }}
                                                @if($product->agent_profit > 0)
                                                   
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>

                                    <div class="invalid-feedback">
                                        Please select a package.
                                    </div>
                                </div>

                                {{-- Submit Button --}}
                                <div class="d-grid gap-2">
                                    <button type="submit"
                                            class="btn btn-primary btn-lg shadow"
                                            id="payNowBtn{{ $category->id }}">
                                        <i class="bi bi-credit-card-fill me-2"></i>
                                        Pay with Paystack
                                    </button>
                                    <button type="button"
                                            class="btn btn-outline-secondary"
                                            data-bs-dismiss="modal">
                                        <i class="bi bi-x-circle me-2"></i>
                                        Cancel
                                    </button>
                                </div>

                            </form>
                        </div>

                    </div>
                </div>
            </div>

            {{-- JavaScript for this modal --}}
            @push('scripts')
            <script>
                (function() {
                    'use strict';

                    // Price update functionality
                    const productSelect = document.getElementById('product{{ $category->id }}');
                    const priceDisplay = document.getElementById('totalPrice{{ $category->id }}');

                    if (productSelect && priceDisplay) {
                        productSelect.addEventListener('change', function() {
                            const selectedOption = this.options[this.selectedIndex];
                            const price = selectedOption.getAttribute('data-price') || 0;
                            priceDisplay.textContent = 'GHS ' + parseFloat(price).toFixed(2);
                        });

                        // Trigger on page load if product was previously selected
                        if (productSelect.value) {
                            productSelect.dispatchEvent(new Event('change'));
                        }
                    }

                    // Form validation
                    const form = document.getElementById('orderForm{{ $category->id }}');
                    if (form) {
                        form.addEventListener('submit', function(event) {
                            if (!form.checkValidity()) {
                                event.preventDefault();
                                event.stopPropagation();
                            }
                            form.classList.add('was-validated');
                        });

                        // Phone number formatting
                        const phoneInput = document.getElementById('beneficiary{{ $category->id }}');
                        if (phoneInput) {
                            phoneInput.addEventListener('input', function(e) {
                                // Remove non-digits
                                this.value = this.value.replace(/[^0-9]/g, '');

                                // Limit to 10 digits
                                if (this.value.length > 10) {
                                    this.value = this.value.slice(0, 10);
                                }
                            });
                        }
                    }
                })();
            </script>
            @endpush

        @empty
            <div class="col-12">
                <div class="alert alert-info text-center py-5" role="alert">
                    <i class="bi bi-info-circle fs-1 d-block mb-3"></i>
                    <h5>No Categories Available</h5>
                    <p class="mb-0">Please check back later for available products.</p>
                </div>
            </div>
        @endforelse

        {{-- Optional Afa Registration --}}
        @if(empty($hideAfa) || $hideAfa === false)
            <a href="#" class="category-card category-active">
                <div class="category-img-box">
                    <img src="{{ asset('assets/images/categories/mtnafa-logo.webp') }}"
                         alt="Afa Registration"
                         loading="lazy">
                </div>
                <div class="category-info">
                    <h3>Afa Registration</h3>
                    <div class="cat-bottom">
                        <span class="cat-badge in-stock">REGISTER</span>
                    </div>
                </div>
            </a>
        @endif

    </div>
</section>

{{-- Auto-dismiss alerts after 5 seconds --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-dismiss success/info alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert-success, .alert-info');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });
</script>
@endpush



<style>

.category-section {
    padding: 50px 20px;
    text-align: center;
}

.category-title {
    font-size: 36px;
    font-weight: 700;
    color: #000000;
    margin-bottom: 20px;
}

.category-subtitle {
    font-size: 18px;
    color: #666;
    margin-bottom: 40px;
    padding: 0 15px;
}

/* ===================================
   RESPONSIVE GRID SYSTEM - FIXED
   =================================== */

.category-grid {
    display: grid;
    gap: 30px;
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

/* Desktop - 4 columns */
@media (min-width: 1200px) {
    .category-grid {
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
    }
}

/* Large Tablets/Small Desktop - 3 columns */
@media (min-width: 992px) and (max-width: 1199px) {
    .category-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }
}

/* Tablets - 2 columns */
@media (min-width: 768px) and (max-width: 991px) {
    .category-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }
}

/* All Mobile Devices - 2 columns */
@media (max-width: 767px) {
    .category-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        padding: 0 10px;
    }
}

/* ===================================
   CATEGORY CARD STYLING - CONSISTENT SHAPES
   =================================== */

.category-card {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 6px 22px rgba(0,0,0,0.08);
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    text-align: center;
    transition: all 0.3s ease;
    text-decoration: none;
    /* Force consistent height */
    min-height: 220px;
    height: 100%;
    position: relative;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.12);
}

.category-img-box {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    overflow: hidden;
    margin-bottom: 20px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
}

.category-img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

.category-info {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.category-info h3 {
    font-size: 20px;
    font-weight: 700;
    color: #000000;
    margin-bottom: 15px;
    min-height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cat-bottom {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    flex-wrap: wrap;
    margin-top: auto;
}

.cat-badge {
    font-size: 12px;
    font-weight: 600;
    color: #fff;
    padding: 6px 12px;
    border-radius: 12px;
    white-space: nowrap;
}

.cat-badge.in-stock {
    background: #28a745;
}

.cat-badge.out-of-stock {
    background: #dc3545;
}

.cat-btn {
    font-size: 14px;
    font-weight: 600;
    color: #fff;
    padding: 8px 16px;
    border-radius: 8px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
    text-decoration: none;
    display: inline-block;
}

.cat-btn:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

/* ===================================
   ACTIVE CATEGORY STYLING
   =================================== */

.category-active {
    border: 2px solid #667eea;
}

.category-active:hover {
    border-color: #764ba2;
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(102, 126, 234, 0.4);
}

.category-active .cat-badge.in-stock {
    background: #28a745;
}

.category-active .cat-badge.out-of-stock {
    background: #dc3545;
}

.category-active .cat-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.category-active .cat-btn:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

/* ===================================
   RESPONSIVE ADJUSTMENTS
   =================================== */

/* Tablet and below */
@media (max-width: 991px) {
    .category-title {
        font-size: 32px;
    }

    .category-subtitle {
        font-size: 16px;
    }

    .category-card {
        padding: 25px 15px;
        min-height: 200px;
    }
}

/* Mobile */
@media (max-width: 767px) {
    .category-section {
        padding: 40px 10px;
    }

    .category-title {
        font-size: 28px;
        margin-bottom: 15px;
    }

    .category-subtitle {
        font-size: 15px;
        margin-bottom: 30px;
    }

    .category-card {
        padding: 20px 15px;
        min-height: 200px;
    }

    .category-img-box {
        width: 80px;
        height: 80px;
        margin-bottom: 12px;
    }

    .category-info h3 {
        font-size: 16px;
        margin-bottom: 10px;
        min-height: 22px;
    }

    .cat-bottom {
        gap: 8px;
    }

    .cat-badge {
        font-size: 10px;
        padding: 4px 8px;
    }

    .cat-btn {
        font-size: 12px;
        padding: 6px 12px;
    }
}

/* Very small devices */
@media (max-width: 400px) {
    .category-title {
        font-size: 24px;
    }

    .category-subtitle {
        font-size: 14px;
    }

    .category-card {
        padding: 18px 12px;
    }

    .category-img-box {
        width: 70px;
        height: 70px;
        margin-bottom: 10px;
    }

    .category-info h3 {
        font-size: 15px;
    }

    .cat-badge {
        font-size: 9px;
        padding: 4px 6px;
    }

    .cat-btn {
        font-size: 11px;
        padding: 5px 10px;
    }
}

</style>

