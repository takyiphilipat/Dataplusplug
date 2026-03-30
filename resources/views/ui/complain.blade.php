{{-- resources/views/ui/complain.blade.php --}}

<style>
    .complaint-form .form-control,
    .complaint-form .form-select,
    .complaint-form .btn {
        border-radius: 50px !important;
        padding-left: 1.2rem;
        padding-right: 1.2rem;
    }

    .complaint-form textarea.form-control {
        border-radius: 1.2rem !important;
    }
</style>

<div class="section">
    <div class="container">
        <div class="row">
            <!-- Contact Info -->
            <div class="col-lg-4 mb-5 mb-lg-0" data-aos="fade-up" data-aos-delay="100">
                <div class="contact-info">
                    <div class="open-hours mt-4">
                        <i class="icon-clock-o"></i>
                        <h4 class="mb-2">Open Hours:</h4>
                        <p>Monday - Sunday<br>24/7</p>
                    </div>
                    <div class="phone mt-4">
                        <i class="fab fa-whatsapp" style="color:#25D366;"></i>
                        <h4 class="mb-2">WhatsApp:</h4>
                        <p>
                            <a href="https://wa.me/233247836454">+233 24 783 6454</a>
                            <br>
                            <a href="https://wa.me/233247836454" target="_blank">Chat on WhatsApp</a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Complaint Form -->
            <div class="col-lg-8 complaint-form" data-aos="fade-up" data-aos-delay="200">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('complaints.store') }}" method="POST">
                    @csrf
                    <div class="row">

                        {{-- Phone Number --}}
                        <div class="col-12 mb-3">
                            <input
                                type="tel"
                                name="phone_number"
                                class="form-control @error('phone_number') is-invalid @enderror"
                                placeholder="Beneficiary Number"
                                value="{{ old('phone_number') }}"
                                required
                            />
                            @error('phone_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Date of Payment --}}
                        <div class="col-12 mb-3">
                            <label class="form-label text-muted small">Date of Payment</label>
                            <input
                                type="date"
                                name="payment_date"
                                class="form-control @error('payment_date') is-invalid @enderror"
                                value="{{ old('payment_date') }}"
                                max="{{ date('Y-m-d') }}"
                                required
                            />
                            @error('payment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Time of Payment --}}
                        <div class="col-12 mb-3">
                            <label class="form-label text-muted small">
                                Time of Payment <span class="text-muted">(optional — approximate is fine)</span>
                            </label>
                            <input
                                type="time"
                                name="payment_time"
                                class="form-control @error('payment_time') is-invalid @enderror"
                                value="{{ old('payment_time') }}"
                            />
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> Approximate time is fine
                            </small>
                            @error('payment_time')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Receipt Number --}}
                        <div class="col-12 mb-3">
                            <input
                                type="text"
                                name="receipt_number"
                                class="form-control @error('receipt_number') is-invalid @enderror"
                                placeholder="Transaction ID (optional — from your payment confirmation)"
                                value="{{ old('receipt_number') }}"
                            />
                            @error('receipt_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Order Number --}}
                        <div class="col-12 mb-3">
                            <input
                                type="text"
                                name="order_number"
                                class="form-control @error('order_number') is-invalid @enderror"
                                placeholder="Order ID (e.g. ORD-ABC1234567) — optional"
                                value="{{ old('order_number') }}"
                            />
                            @error('order_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Category --}}
                        <div class="col-12 mb-3">
                            <select
                                id="category_id"
                                name="category_id"
                                class="form-control @error('category_id') is-invalid @enderror"
                                required
                            >
                                <option value="" disabled selected>Select Network</option>
                                @foreach($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Product (populated dynamically) --}}
                        <div class="col-12 mb-3">
                            <select
                                id="product_id"
                                name="product_id"
                                class="form-control @error('product_id') is-invalid @enderror"
                                required
                                disabled
                            >
                                <option value="" disabled selected>Select Network first</option>
                            </select>
                            @error('product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Message --}}
                        <div class="col-12 mb-3">
                            <textarea
                                name="message"
                                class="form-control @error('message') is-invalid @enderror"
                                rows="7"
                                placeholder="Describe your complaint in detail..."
                                required
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Submit Complaint</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const categorySelect = document.getElementById('category_id');
    const productSelect  = document.getElementById('product_id');
    const productsUrl    = "{{ url('/complaints/products') }}";
    const oldProductId   = "{{ old('product_id') }}";

    async function loadProducts(categoryId, preselectId = null) {
        productSelect.disabled = true;
        productSelect.innerHTML = '<option value="">Loading products...</option>';

        try {
            const res  = await fetch(`${productsUrl}/${categoryId}`);
            const data = await res.json();

            if (data.length === 0) {
                productSelect.innerHTML = '<option value="" disabled selected>No products found</option>';
                return;
            }

            productSelect.innerHTML = '<option value="" disabled selected>Select a Product</option>';
            data.forEach(product => {
                const opt       = document.createElement('option');
                opt.value       = product.id;
                opt.textContent = product.name;
                if (preselectId && String(product.id) === String(preselectId)) {
                    opt.selected = true;
                }
                productSelect.appendChild(opt);
            });

            productSelect.disabled = false;
        } catch (e) {
            productSelect.innerHTML = '<option value="" disabled selected>Failed to load products</option>';
        }
    }

    categorySelect.addEventListener('change', function () {
        loadProducts(this.value);
    });

    // Re-populate on validation error (old values)
    const oldCategory = categorySelect.value;
    if (oldCategory) {
        loadProducts(oldCategory, oldProductId);
    }
})();
</script>
