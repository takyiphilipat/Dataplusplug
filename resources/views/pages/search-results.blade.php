<x-app-layout>

<style>
/* ── Page Layout ── */
.results-section {
    min-height: 70vh;
    background: #f4f6fb;
    padding: 48px 0 64px;
}

/* ── Summary Bar ── */
.results-summary {
    font-size: 0.95rem;
    color: #6b7280;
    margin-bottom: 1.5rem;
}
.results-summary strong {
    color: #111827;
}

/* ── Order Card ── */
.order-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.07);
    border: 1px solid #e5e7eb;
    transition: box-shadow 0.2s, transform 0.2s;
    margin-bottom: 1.5rem;
    overflow: hidden;
}
.order-card:hover {
    box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

/* ── Card Header ── */
.order-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 24px 14px;
    border-bottom: 1px solid #f0f0f5;
    background: #fafafa;
}
.order-number {
    font-size: 1rem;
    font-weight: 700;
    color: #1e293b;
    letter-spacing: 0.5px;
}
.order-number span {
    font-weight: 400;
    color: #6b7280;
    font-size: 0.85rem;
}

/* ── Card Body ── */
.order-card-body {
    padding: 20px 24px;
}
.order-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 16px;
}
.info-item label {
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #9ca3af;
    margin-bottom: 4px;
    display: block;
}
.info-item p {
    font-size: 0.95rem;
    font-weight: 500;
    color: #1e293b;
    margin: 0;
}

/* ── Badges ── */
.badge-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
    text-transform: capitalize;
}
/* Payment */
.badge-payment-pending  { background:#fef9c3; color:#854d0e; }
.badge-payment-success  { background:#dcfce7; color:#166534; }
.badge-payment-failed   { background:#fee2e2; color:#991b1b; }
/* Delivery */
.badge-delivery-pending    { background:#f0f9ff; color:#0369a1; }
.badge-delivery-processing { background:#ede9fe; color:#6d28d9; }
.badge-delivery-delivered  { background:#dcfce7; color:#166534; }
.badge-delivery-failed     { background:#fee2e2; color:#991b1b; }

/* ── Delivery Response ── */
.delivery-note {
    margin-top: 16px;
    padding: 12px 16px;
    background: #f8fafc;
    border-left: 3px solid #6366f1;
    border-radius: 0 8px 8px 0;
    font-size: 0.875rem;
    color: #475569;
}

/* ── Delivered At ── */
.delivered-at {
    font-size: 0.8rem;
    color: #10b981;
    margin-top: 4px;
    display: flex;
    align-items: center;
    gap: 4px;
}

/* ── Empty State ── */
.empty-state {
    text-align: center;
    padding: 80px 24px;
}
.empty-state-icon {
    font-size: 4rem;
    color: #d1d5db;
    margin-bottom: 1rem;
}
.empty-state h3 {
    font-size: 1.3rem;
    font-weight: 700;
    color: #374151;
    margin-bottom: 0.5rem;
}
.empty-state p {
    color: #6b7280;
    margin-bottom: 1.5rem;
}

/* ── Progress Tracker ── */
.progress-tracker {
    display: flex;
    align-items: center;
    gap: 0;
    margin-top: 20px;
    padding-top: 16px;
    border-top: 1px solid #f0f0f5;
}
.progress-step {
    flex: 1;
    text-align: center;
    position: relative;
}
.progress-step::before {
    content: '';
    position: absolute;
    top: 14px;
    left: 50%;
    width: 100%;
    height: 2px;
    background: #e5e7eb;
    z-index: 0;
}
.progress-step:last-child::before { display: none; }
.step-dot {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #e5e7eb;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 1;
    font-size: 0.75rem;
    color: #9ca3af;
    margin-bottom: 6px;
    border: 2px solid #e5e7eb;
}
.step-dot.active {
    background: #6366f1;
    border-color: #6366f1;
    color: #fff;
}
.step-dot.done {
    background: #10b981;
    border-color: #10b981;
    color: #fff;
}
.step-label {
    font-size: 0.7rem;
    color: #9ca3af;
    font-weight: 500;
    display: block;
}
.step-label.active { color: #6366f1; font-weight: 700; }
.step-label.done   { color: #10b981; font-weight: 600; }
</style>

<div class="results-section">
    <div class="container">

        {{-- Page Title --}}
        <div class="mb-4">
            <h2 class="fw-bold" style="font-size:1.6rem; color:#1e293b;">
                Order Tracking Results
            </h2>
            <p class="results-summary">
                Showing orders for beneficiary number:
                <strong>{{ $beneficiaryNumber }}</strong>
            </p>
        </div>

        @forelse($orders as $order)

            {{-- Determine delivery step --}}
            @php
                $steps = ['pending', 'processing', 'delivered'];
                $currentStep = $order->delivery_status;
            @endphp

            <div class="order-card">

                {{-- Header --}}
                <div class="order-card-header">
                    <div class="order-number">
                        <i class="fas fa-box-open me-2" style="color:#6366f1;"></i>
                        Order <span>#</span>{{ $order->order_number }}
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        {{-- Payment Badge --}}
                        <span class="badge-status badge-payment-{{ $order->payment_status }}">
                            @if($order->payment_status === 'success')
                                <i class="fas fa-check-circle"></i>
                            @elseif($order->payment_status === 'failed')
                                <i class="fas fa-times-circle"></i>
                            @else
                                <i class="fas fa-clock"></i>
                            @endif
                            payment status
                            {{ ucfirst($order->payment_status) }}
                        </span>
                        {{-- Delivery Badge --}}
                        <span class="badge-status badge-delivery-{{ $order->delivery_status }}">
                            @if($order->delivery_status === 'delivered')
                                <i class="fas fa-check-double"></i>
                            @elseif($order->delivery_status === 'processing')
                                <i class="fas fa-spinner"></i>
                            @elseif($order->delivery_status === 'failed')
                                <i class="fas fa-ban"></i>
                            @else
                                <i class="fas fa-hourglass-start"></i>
                            @endif
                            {{ ucfirst($order->delivery_status) }}
                        </span>
                    </div>
                </div>

                {{-- Body --}}
                <div class="order-card-body">
                    <div class="order-info-grid">

                        <div class="info-item">
                            <label>Beneficiary No.</label>
                            <p>{{ $order->beneficiary_number }}</p>
                        </div>

                        <div class="info-item">
                            <label>Network</label>
                            <p>{{ $order->category->name ?? '—' }}</p>
                        </div>

                        <div class="info-item">
                            <label>Plan</label>
                            <p>{{ $order->product->name ?? '—' }}</p>
                        </div>

                        <div class="info-item">
                            <label>Price</label>
                            <p>${{ number_format($order->price, 2) }}</p>
                        </div>

                        <div class="info-item">
                            <label>Payment Ref.</label>
                            <p>{{ $order->payment_reference ?? '—' }}</p>
                        </div>

                        <div class="info-item">
                            <label>Order Date</label>
                            <p>{{ $order->created_at->format('M d, Y  H:i') }}</p>
                        </div>

                        @if($order->delivered_at)
                        <div class="info-item">
                            <label>Delivered At</label>
                            <p class="delivered-at">
                                <i class="fas fa-calendar-check"></i>
                                {{ \Carbon\Carbon::parse($order->delivered_at)->format('M d, Y  H:i') }}
                            </p>
                        </div>
                        @endif

                    </div>

                    {{-- Delivery Note --}}
                    @if($order->delivery_response)
                    <div class="delivery-note">
                        <i class="fas fa-info-circle me-2" style="color:#6366f1;"></i>
                        {{ $order->delivery_response }}
                    </div>
                    @endif

                    {{-- Progress Tracker (only for non-failed) --}}
                    @if($order->delivery_status !== 'failed')
                    <div class="progress-tracker">
                        @foreach(['pending' => 'Pending', 'processing' => 'Processing', 'delivered' => 'Delivered'] as $key => $label)
                            @php
                                $stepOrder = array_search($key, $steps);
                                $currentOrder = array_search($currentStep, $steps);
                                $isDone   = $stepOrder <= $currentOrder;
                                $isActive = $key === $currentStep;
                            @endphp
                            <div class="progress-step">
                                <div class="step-dot {{ $isDone ? 'done' : ($isActive ? 'active' : '') }}">
                                    @if($isDone)
                                        <i class="fas fa-check" style="font-size:0.65rem;"></i>
                                    @elseif($isActive)
                                        <i class="fas fa-circle" style="font-size:0.5rem;"></i>
                                    @else
                                        {{ $stepOrder + 1 }}
                                    @endif
                                </div>
                                <span class="step-label {{ $isDone ? 'done' : ($isActive ? 'active' : '') }}">
                                    {{ $label }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                    @endif

                </div>
            </div>

        @empty

            <div class="order-card">
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>No Orders Found</h3>
                    <p>
                        We couldn't find any orders linked to beneficiary number
                        <strong>{{ $beneficiaryNumber }}</strong>. Please double-check the number and try again.
                    </p>
                    <a href="{{ route('search') }}" class="btn btn-primary px-4">
                        <i class="fas fa-arrow-left me-2"></i> Try Again
                    </a>
                </div>
            </div>

        @endforelse

        {{-- Back link when there are results --}}
        @if($orders->isNotEmpty())
        <div class="text-center mt-2">
            <a href="{{ route('search') }}" class="btn btn-outline-secondary px-4">
                <i class="fas fa-search me-2"></i> Search Another Number
            </a>
        </div>
        @endif

    </div>
</div>

@include('ui.whatsappbanner')
@include('ui.whatshapp')

</x-app-layout>
