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
                        ? asset('assets/images/categories/' . basename($category->image))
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
                         <form action="{{ isset($referralCode)
                                ? route('agent.orders.store', $referralCode)
                                : route('orders.store') }}"
                                method="POST"
                                id="orderForm{{ $category->id }}"
                                class="needs-validation"
                                novalidate>
                                @csrf
                                <input type="hidden" name="category_id" value="{{ $category->id }}">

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
                                                    {{ !$product->in_stock ? 'disabled' : '' }}
                                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                                {{ $product->name }} - GHS {{ number_format($product->price, 2) }}
                                                {{ !$product->in_stock ? '(Out of stock)' : '' }}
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

       @include('ui.afa')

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







    @push('scripts')
    <script>
        (function () {
            'use strict';

            const form     = document.getElementById('afaForm');
            const phoneInput = document.getElementById('afaPhone');
            const cardInput  = document.getElementById('afaGhanaCard');

            // Strip non-digits from phone
            if (phoneInput) {
                phoneInput.addEventListener('input', function () {
                    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
                });
            }

            // Auto-uppercase Ghana card + insert dashes loosely
            if (cardInput) {
                cardInput.addEventListener('input', function () {
                    this.value = this.value.toUpperCase();
                });
            }

            // Bootstrap validation
            if (form) {
                form.addEventListener('submit', function (e) {
                    if (!form.checkValidity()) {
                        e.preventDefault();
                        e.stopPropagation();
                    }
                    form.classList.add('was-validated');
                });
            }

            // Re-open modal if validation errors exist for AFA fields
            @if($errors->hasAny(['name','phone_number','date_of_birth','location','ghana_card_number']))
                document.addEventListener('DOMContentLoaded', function () {
                    const modal = new bootstrap.Modal(document.getElementById('afaModal'));
                    modal.show();
                });
            @endif
        })();
    </script>
    @endpush


