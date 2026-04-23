@php
    // If agent page passes $agentAfaPrice, use it. Otherwise use system default.
    $afaPrice = $agentAfaPrice ?? \App\Models\Setting::get('afa_price', '13.00');
@endphp

@if(empty($hideAfa) || $hideAfa === false)

        {{-- Card --}}
        <a href="javascript:void(0);"
        class="category-card category-active"
        data-bs-toggle="modal"
        data-bs-target="#afaModal">
            <div class="category-img-box">
                <img src="{{ asset('assets/images/categories/mtnafa-logo.webp') }}"
                    alt="Afa Registration"
                    loading="lazy">
            </div>
            <div class="category-info">
                <h3>Afa Registration</h3>
                <div class="cat-bottom">
                    <span class="cat-badge in-stock">Register</span>
                </div>
            </div>
        </a>

        {{-- AFA Modal --}}
        <div class="modal fade" id="afaModal" tabindex="-1"
            aria-labelledby="afaModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content rounded-4 shadow-lg border-0">

                    {{-- Header --}}
                    <div class="modal-header border-0 text-white"
                        style="background: linear-gradient(135deg, #2563eb 0%, #2563eb 100%);">
                        <h5 class="modal-title d-flex align-items-center" id="afaModalLabel">
                            <i class="bi bi-person-vcard-fill me-2"></i>
                            AFA Registration
                            <span class="ms-2 badge bg-white text-primary fw-bold" style="font-size:13px;">    GHS {{ number_format($afaPrice, 2) }}</span>


                        </h5>
                        <button type="button" class="btn-close btn-close-white"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    {{-- Notice Banner --}}
                    <div class="afa-notice d-flex align-items-center gap-2 px-4 py-2"
                        style="background:#2563eb; border-bottom:1px solid #ffe082;">
                        <i class="bi bi-clock-fill text-warning"></i>
                        <small class="text-warning fw-semibold">Registration is completed within 24 hours</small>
                    </div>

                    {{-- Body --}}
                    <div class="modal-body p-4">
                        <form action="{{ isset($referralCode)
                                ? route('agent.afa.store', $referralCode)
                                : route('afa.store') }}"
                            method="POST"
                            id="afaForm"
                            class="needs-validation"
                            novalidate>
                            @csrf

                            {{-- Name --}}
                            <div class="mb-3">
                                <label for="afaName" class="form-label fw-semibold">
                                    <i class="bi bi-person-fill text-primary me-1"></i>
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control form-control-lg @error('name') is-invalid @enderror"
                                    id="afaName"
                                    name="name"
                                    placeholder="e.g. Kofi Mensah"
                                    value="{{ old('name') }}"
                                    required
                                    autocomplete="name">
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>

                            {{-- Phone --}}
                            <div class="mb-3">
                                <label for="afaPhone" class="form-label fw-semibold">
                                    <i class="bi bi-phone-fill text-primary me-1"></i>
                                    Phone Number <span class="text-danger">*</span>
                                </label>
                                <input type="tel"
                                    class="form-control form-control-lg @error('phone_number') is-invalid @enderror"
                                    id="afaPhone"
                                    name="phone_number"
                                    placeholder="e.g. 0530393625"
                                    pattern="0[0-9]{9}"
                                    maxlength="10"
                                    value="{{ old('phone_number') }}"
                                    required
                                    autocomplete="tel">
                                <div class="invalid-feedback">Enter a valid 10-digit number starting with 0.</div>
                                <small class="text-muted">
                                    <i class="bi bi-info-circle"></i>
                                    Format: 0xxxxxxxxx (10 digits, starts with 0)
                                </small>
                            </div>

                            {{-- Date of Birth --}}
    <div class="mb-3">
                <label for="afaDob" class="form-label fw-semibold">
                    <i class="bi bi-calendar-fill text-primary me-1"></i>
                    Date of Birth <span class="text-danger">optional</span>
                </label>
        <input type="date"
            class="form-control form-control-lg @error('date_of_birth') is-invalid @enderror"
            id="afaDob"
            name="date_of_birth"
            max="{{ now()->subDay()->format('Y-m-d') }}"
            value="{{ old('date_of_birth') }}"
            >
        <div class="invalid-feedback">Please enter your date of birth.</div>
    </div>

            {{-- Location --}}
            <div class="mb-3">
                <label for="afaLocation" class="form-label fw-semibold">
                    <i class="bi bi-geo-alt-fill text-primary me-1"></i>
                    Location <span class="text-danger">optional</span>
                </label>
                <input type="text"
                    class="form-control form-control-lg @error('location') is-invalid @enderror"
                    id="afaLocation"
                    name="location"
                    placeholder="e.g. Accra, Kumasi..."
                    value="{{ old('location') }}"
                   >
                <div class="invalid-feedback">Please enter your location.</div>
            </div>

            {{-- Ghana Card --}}
            <div class="mb-4">
                <label for="afaGhanaCard" class="form-label fw-semibold">
                    <i class="bi bi-credit-card-2-front-fill text-primary me-1"></i>
                    Ghana Card Number <span class="text-danger">optional</span>
                </label>
                <input type="text"
                    class="form-control form-control-lg @error('ghana_card_number') is-invalid @enderror"
                    id="afaGhanaCard"
                    name="ghana_card_number"
                    placeholder="GHA-XXXXXXXX-X"
                    value="{{ old('ghana_card_number') }}"
                    style="text-transform:uppercase;"
                    >
                <div class="invalid-feedback">Format must be GHA-XXXXXXXX-X.</div>
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i> Format: GHA-XXXXXXXX-X
                </small>
            </div>
                            {{-- Price Summary --}}
                            <div class="afa-price-box rounded-3 p-3 mb-4 d-flex justify-content-between align-items-center"
                                style="background: linear-gradient(135deg,#f0f4ff,#f8f0ff); border:1.5px solid #c5ceff;">
                                <div>
                                    <div class="fw-bold text-dark" style="font-size:15px;">
                                        <i class="bi bi-phone-fill text-primary me-1"></i>
                                        Dial <strong>*1848#</strong> to check AFA status after 24hrs
                                    </div>
                                </div>
                                <div class="fw-bold fs-5" style="color:#2563eb;">
                                    GHS {{ number_format($afaPrice, 2) }}
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-lg shadow text-white fw-semibold"
                                        id="afaPayBtn"
                                        style="background: linear-gradient(135deg,#2563eb 0%, #2563eb 100%); border:none;">
                                    <i class="bi bi-credit-card-fill me-2"></i>
                                   Pay GHS {{ number_format($afaPrice, 2) }} with Paystack
                                </button>
                                <button type="button" class="btn btn-outline-secondary"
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
         @endif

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


