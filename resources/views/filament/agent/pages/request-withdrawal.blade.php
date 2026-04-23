@php
    $agentId = auth()->user()->agent->id;
    $history = \App\Models\WithdrawalRequest::where('agent_id', $agentId)
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();
    $totalPaid = \App\Models\WithdrawalRequest::where('agent_id', $agentId)
        ->where('status', 'approved')
        ->sum('amount');
     $giftHistory = \App\Models\AgentGift::where('agent_id', $agentId)
    ->latest()
    ->take(5)
    ->get();
@endphp

<x-filament-panels::page>

<style>
    /* ── Bootstrap Icons font (only the @font-face, zero global class pollution) ── */
    @font-face {
        font-family: "bootstrap-icons";
        src: url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/fonts/bootstrap-icons.woff2") format("woff2");
        font-display: swap;
    }

    /* Icon rendering — strictly under #wd-page */
    #wd-page [class^="bi-"]::before,
    #wd-page [class*=" bi-"]::before {
        font-family: "bootstrap-icons" !important;
        font-style: normal;
        font-weight: normal;
        font-variant: normal;
        text-transform: none;
        line-height: 1;
        display: inline-block;
        -webkit-font-smoothing: antialiased;
    }

    /* Codepoints for icons used on this page only */
    #wd-page .bi-info-circle-fill::before { content: "\f431"; }
    #wd-page .bi-wallet2::before          { content: "\f617"; }
    #wd-page .bi-cash-stack::before       { content: "\f114"; }
    #wd-page .bi-send-fill::before        { content: "\f4a4"; }
    #wd-page .bi-clock-history::before    { content: "\f292"; }
    #wd-page .bi-phone::before            { content: "\f4b8"; }
    #wd-page .bi-calendar3::before        { content: "\f1ee"; }
    #wd-page .bi-inbox::before            { content: "\f33c"; }

    /* ══════════════════════════════════════════
       ALL layout & component styles under #wd-page
       No Bootstrap CDN — no global bleed
    ══════════════════════════════════════════ */

    #wd-page {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    /* Scoped 2-column grid */
    #wd-page .wd-row {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.25rem;
    }
    @media (min-width: 1024px) {
        #wd-page .wd-row { grid-template-columns: 2fr 1fr; }
    }

    /* ── Notice banner ── */
    #wd-page .wd-notice {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.875rem 1.1rem;
        background: linear-gradient(135deg, #fff8e1 0%, #fffde7 100%);
        border-left: 4px solid #f59e0b;
        border-radius: 0 0.625rem 0.625rem 0;
        color: #78350f;
    }
    .dark #wd-page .wd-notice {
        background: rgba(120, 53, 15, 0.15);
        color: #fbbf24;
        border-left-color: #f59e0b;
    }
    #wd-page .wd-notice-icon {
        font-size: 1.1rem;
        flex-shrink: 0;
        margin-top: 0.1rem;
    }
    #wd-page .wd-notice-title {
        font-size: 0.83rem;
        font-weight: 700;
        margin-bottom: 0.15rem;
    }
    #wd-page .wd-notice-body {
        font-size: 0.76rem;
        opacity: 0.9;
    }
    #wd-page .wd-notice-body strong { text-decoration: underline; }

    /* ── Balance card ── */
    #wd-page .wd-balance-card {
        background: linear-gradient(135deg, #059669 0%, #10b981 60%, #34d399 100%);
        border-radius: 1rem;
        color: #fff;
        box-shadow: 0 8px 24px rgba(5, 150, 105, 0.28);
        padding: 1.25rem 1.5rem;
        position: relative;
        overflow: hidden;
    }
    #wd-page .wd-balance-card::after {
        content: '';
        position: absolute;
        top: -30px; right: -30px;
        width: 110px; height: 110px;
        background: rgba(255,255,255,0.10);
        border-radius: 50%;
        pointer-events: none;
    }
    #wd-page .wd-balance-inner {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    #wd-page .wd-balance-icon {
        width: 2.75rem;
        height: 2.75rem;
        background: rgba(255,255,255,0.20);
        border-radius: 0.625rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }
    #wd-page .wd-balance-label {
        font-size: 0.68rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        opacity: 0.85;
        font-weight: 600;
        margin-bottom: 0.2rem;
    }
    #wd-page .wd-balance-amount {
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.1;
    }

    /* ── Shared card shell ── */
    #wd-page .wd-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .dark #wd-page .wd-card {
        background: #1f2937;
        border-color: #374151;
    }
    #wd-page .wd-card-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 1rem 1.4rem;
        border-bottom: 1px solid #f3f4f6;
        font-weight: 700;
        font-size: 0.88rem;
        letter-spacing: 0.02em;
        color: #111827;
    }
    .dark #wd-page .wd-card-header {
        border-color: #374151;
        color: #f9fafb;
    }
    #wd-page .wd-card-header-icon {
        font-size: 1rem;
        color: #10b981;
    }
    #wd-page .wd-card-body {
        padding: 1.4rem;
    }

    /* ── Submit button ── */
    #wd-page .wd-submit-btn {
        display: block;
        width: 100%;
        margin-top: 1.25rem;
        padding: 0.78rem 1.5rem;
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        border: none;
        border-radius: 0.625rem;
        font-weight: 700;
        font-size: 0.93rem;
        letter-spacing: 0.02em;
        color: #fff;
        cursor: pointer;
        text-align: center;
        transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
        box-shadow: 0 4px 14px rgba(5,150,105,0.3);
    }
    #wd-page .wd-submit-btn:hover {
        opacity: 0.92;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(5,150,105,0.38);
        color: #fff;
    }
    #wd-page .wd-submit-btn:active { transform: translateY(0); }
    #wd-page .wd-btn-icon { margin-right: 0.4rem; }

    /* ── History list & items ── */
    #wd-page .wd-history-list {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        margin-top: 0.25rem;
    }
    #wd-page .wd-history-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f9fafb;
        border: 1px solid #f3f4f6;
        border-radius: 0.625rem;
        padding: 0.7rem 0.9rem;
        transition: background 0.15s;
    }
    #wd-page .wd-history-item:hover { background: #f3f4f6; }
    .dark #wd-page .wd-history-item {
        background: #111827;
        border-color: #374151;
    }
    .dark #wd-page .wd-history-item:hover { background: #1a2332; }

    #wd-page .wd-history-amount {
        font-size: 0.88rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 0.2rem;
    }
    .dark #wd-page .wd-history-amount { color: #f9fafb; }
    #wd-page .wd-history-meta {
        font-size: 0.68rem;
        color: #9ca3af;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        margin-top: 0.15rem;
    }

    /* ── Status badges ── */
    #wd-page .wd-badge {
        display: inline-block;
        font-size: 0.67rem;
        font-weight: 700;
        padding: 0.28em 0.7em;
        border-radius: 999px;
        white-space: nowrap;
        flex-shrink: 0;
    }
    #wd-page .wd-badge-pending  { background: #fef3c7; color: #92400e; }
    #wd-page .wd-badge-approved { background: #d1fae5; color: #065f46; }
    #wd-page .wd-badge-rejected { background: #fee2e2; color: #991b1b; }
    #wd-page .wd-badge-default  { background: #f3f4f6; color: #6b7280; }

    /* ── Empty state ── */
    #wd-page .wd-empty {
        text-align: center;
        padding: 1.5rem 0;
        color: #9ca3af;
    }
    #wd-page .wd-empty-icon {
        font-size: 2rem;
        display: block;
        margin-bottom: 0.5rem;
        opacity: 0.45;
    }
    #wd-page .wd-empty-text { font-size: 0.78rem; }

    /* ── Section heading ── */
    #wd-page .wd-section-heading {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.78rem;
        font-weight: 700;
        color: #6b7280;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 0.75rem;
    }
    #wd-page .wd-section-heading-icon {
        font-size: 0.95rem;
        color: #10b981;
    }
</style>

<div id="wd-page">

    {{-- ── Notice Banner ── --}}
    <div class="wd-notice">
        <span class="wd-notice-icon bi-info-circle-fill"></span>
        <div>
            <div class="wd-notice-title">Withdrawal Processing Schedule</div>
            <div class="wd-notice-body">
                Requests are processed every <strong>Friday</strong>. Ensure your details are correct before submitting.
            </div>
        </div>
    </div>

    {{-- ── Balance Card ── --}}
    <div class="wd-balance-card">
        <div class="wd-balance-inner">
            <div class="wd-balance-icon">
                <span class="bi-wallet2"></span>
            </div>
            <div>
                <div class="wd-balance-label">Available Balance</div>
                <div class="wd-balance-amount">GHS {{ number_format($availableToWithdraw, 2) }}</div>
            </div>
        </div>
    </div>


    <div class="wd-card">
    <div class="wd-card-body">
        <div class="wd-section-heading">
            🎁 Recent Gifts
        </div>

        <div class="wd-history-list">
            @forelse($giftHistory as $gift)
                <div class="wd-history-item">
                    <div>
                        <div class="wd-history-amount text-green-600">
                            + GHS {{ number_format($gift->amount, 2) }}
                        </div>
                        <div class="wd-history-meta">
                            {{ $gift->note ?? 'Admin Gift' }}
                        </div>
                        <div class="wd-history-meta">
                            {{ $gift->created_at->format('d M, Y') }}
                        </div>
                    </div>
                    <span class="wd-badge wd-badge-approved">Gift</span>
                </div>
            @empty
                <div class="wd-empty">
                    No gifts yet
                </div>
            @endforelse
        </div>
    </div>
</div>

    {{-- ── Main 2-col Grid ── --}}
    <div class="wd-row">

        {{-- Form Card --}}
        <div class="wd-card">
            <div class="wd-card-header">
                <span class="wd-card-header-icon bi-cash-stack"></span>
                Request Payout
            </div>
            <div class="wd-card-body">
                <form wire:submit="submit">
    {{ $this->form }}

    {{-- Live Charge Breakdown --}}
    @if($this->chargeAmount > 0)
    <div style="background:#fff8e1; border:1.5px solid #fde68a; border-radius:0.75rem; padding:1rem 1.2rem; margin-top:1rem;">
        <div style="font-size:0.78rem; font-weight:700; color:#92400e; margin-bottom:0.6rem; display:flex; align-items:center; gap:0.4rem;">
            <i class="fas fa-calculator" style="color:#f59e0b;"></i>
            Withdrawal Breakdown
        </div>
        <div style="display:flex; flex-direction:column; gap:0.4rem; font-size:0.82rem;">
            <div style="display:flex; justify-content:space-between; color:#374151;">
                <span>Amount Requested</span>
                <span style="font-weight:600;">GHS {{ number_format((float)($this->data['amount'] ?? 0), 2) }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; color:#dc2626;">
                <span><i class="fas fa-minus-circle me-1"></i> Service Charge (10%)</span>
                <span style="font-weight:600;">− GHS {{ number_format($this->chargeAmount, 2) }}</span>
            </div>
            <div style="border-top:1px dashed #fde68a; margin:0.3rem 0;"></div>
            <div style="display:flex; justify-content:space-between; color:#059669;">
                <span style="font-weight:700;"><i class="fas fa-wallet me-1"></i> You Will Receive</span>
                <span style="font-weight:800; font-size:0.95rem;">GHS {{ number_format($this->netAmount, 2) }}</span>
            </div>
        </div>
    </div>
    @endif

    <button type="submit" class="wd-submit-btn">
        <span class="wd-btn-icon bi-send-fill"></span>Confirm &amp; Submit
    </button>
</form>
            </div>
        </div>

        {{-- History Card --}}
        {{-- History Card --}}
<div class="wd-card">
    <div class="wd-card-body">
        <div class="wd-section-heading">
            <span class="wd-section-heading-icon bi-clock-history"></span>
            Recent Activity
        </div>
        <div class="wd-history-list">
            @forelse($history as $item)
                @php
                    $badgeClass = match($item->status) {
                        'pending'  => 'wd-badge-pending',
                        'approved' => 'wd-badge-approved',
                        'rejected' => 'wd-badge-rejected',
                        default    => 'wd-badge-default',
                    };
                @endphp
                <div class="wd-history-item">
                    <div>
                        <div class="wd-history-amount">GHS {{ number_format($item->amount, 2) }}</div>
                        @if($item->net_amount)
                        <div class="wd-history-meta" style="color:#16a34a;">
                            <i class="fas fa-wallet" style="font-size:0.65rem;"></i>
                            Receive: GHS {{ number_format($item->net_amount, 2) }}
                        </div>
                        @endif
                        <div class="wd-history-meta">
                            <span class="bi-phone"></span>{{ $item->mobile_number }}
                        </div>
                        <div class="wd-history-meta">
                            <span class="bi-calendar3"></span>{{ $item->created_at->format('d M, Y') }}
                        </div>
                    </div>
                    <div style="display:flex; flex-direction:column; align-items:flex-end; gap:0.5rem;">
                        <span class="wd-badge {{ $badgeClass }}">{{ ucfirst($item->status) }}</span>
                        <a href="{{ route('filament.agent.pages.view-withdrawal-detail', ['id' => $item->id]) }}"
                           style="font-size:0.7rem; color:#6b7280; display:flex; align-items:center; gap:0.25rem;
                                  background:#f3f4f6; padding:0.25rem 0.6rem; border-radius:0.4rem; text-decoration:none;">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </div>
                </div>
            @empty
                <div class="wd-empty">
                    <span class="wd-empty-icon bi-inbox"></span>
                    <span class="wd-empty-text">No withdrawal history yet.</span>
                </div>
            @endforelse
        </div>
    </div>
</div>

    </div>{{-- /.wd-row --}}

</div>{{-- /#wd-page --}}

</x-filament-panels::page>
