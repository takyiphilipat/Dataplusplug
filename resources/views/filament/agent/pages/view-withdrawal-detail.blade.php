<x-filament-panels::page>

<style>
    #vwd-page {
        max-width: 680px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    /* ── Status banner ── */
    #vwd-page .vwd-status-banner {
        border-radius: 1rem;
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    #vwd-page .vwd-status-banner.pending  { background: linear-gradient(135deg,#fef3c7,#fffde7); border: 1.5px solid #fde68a; }
    #vwd-page .vwd-status-banner.approved { background: linear-gradient(135deg,#d1fae5,#ecfdf5); border: 1.5px solid #6ee7b7; }
    #vwd-page .vwd-status-banner.rejected { background: linear-gradient(135deg,#fee2e2,#fff1f2); border: 1.5px solid #fca5a5; }

    #vwd-page .vwd-status-icon { font-size: 2rem; }
    #vwd-page .vwd-status-label {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        opacity: 0.7;
        margin-bottom: 0.2rem;
    }
    #vwd-page .vwd-status-value {
        font-size: 1.4rem;
        font-weight: 800;
    }
    #vwd-page .vwd-status-banner.pending  .vwd-status-value { color: #92400e; }
    #vwd-page .vwd-status-banner.approved .vwd-status-value { color: #065f46; }
    #vwd-page .vwd-status-banner.rejected .vwd-status-value { color: #991b1b; }

    /* ── Amount cards row ── */
    #vwd-page .vwd-amounts {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
    }
    @media (max-width: 580px) {
        #vwd-page .vwd-amounts { grid-template-columns: 1fr; }
    }
    #vwd-page .vwd-amount-card {
        border-radius: 0.875rem;
        padding: 1rem 1.1rem;
        text-align: center;
    }
    #vwd-page .vwd-amount-card.requested { background:#eff6ff; border:1.5px solid #bfdbfe; }
    #vwd-page .vwd-amount-card.charge    { background:#fff1f2; border:1.5px solid #fecdd3; }
    #vwd-page .vwd-amount-card.net       { background:#f0fdf4; border:1.5px solid #bbf7d0; }

    #vwd-page .vwd-amount-label {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 0.4rem;
    }
    #vwd-page .vwd-amount-card.requested .vwd-amount-label { color: #1d4ed8; }
    #vwd-page .vwd-amount-card.charge    .vwd-amount-label { color: #be123c; }
    #vwd-page .vwd-amount-card.net       .vwd-amount-label { color: #15803d; }

    #vwd-page .vwd-amount-value {
        font-size: 1.3rem;
        font-weight: 800;
        line-height: 1.1;
    }
    #vwd-page .vwd-amount-card.requested .vwd-amount-value { color: #1e40af; }
    #vwd-page .vwd-amount-card.charge    .vwd-amount-value { color: #dc2626; }
    #vwd-page .vwd-amount-card.net       .vwd-amount-value { color: #16a34a; }

    /* ── Details card ── */
    #vwd-page .vwd-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        overflow: hidden;
    }
    .dark #vwd-page .vwd-card {
        background: #1f2937;
        border-color: #374151;
    }
    #vwd-page .vwd-card-header {
        padding: 0.9rem 1.3rem;
        border-bottom: 1px solid #f3f4f6;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .dark #vwd-page .vwd-card-header {
        border-color: #374151;
        color: #9ca3af;
    }

    /* ── Detail rows ── */
    #vwd-page .vwd-detail-list {
        display: flex;
        flex-direction: column;
    }
    #vwd-page .vwd-detail-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.8rem 1.3rem;
        border-bottom: 1px solid #f9fafb;
        gap: 1rem;
    }
    .dark #vwd-page .vwd-detail-row { border-color: #374151; }
    #vwd-page .vwd-detail-row:last-child { border-bottom: none; }

    #vwd-page .vwd-detail-label {
        font-size: 0.75rem;
        color: #9ca3af;
        font-weight: 600;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    #vwd-page .vwd-detail-value {
        font-size: 0.82rem;
        font-weight: 600;
        color: #111827;
        text-align: right;
        word-break: break-word;
    }
    .dark #vwd-page .vwd-detail-value { color: #f9fafb; }

    /* ── Notes box ── */
    #vwd-page .vwd-notes {
        background: #fffbeb;
        border: 1.5px solid #fde68a;
        border-radius: 0.75rem;
        padding: 1rem 1.2rem;
    }
    .dark #vwd-page .vwd-notes {
        background: rgba(120,53,15,0.1);
        border-color: #78350f;
    }
    #vwd-page .vwd-notes-label {
        font-size: 0.7rem;
        font-weight: 700;
        color: #92400e;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 0.4rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    #vwd-page .vwd-notes-body {
        font-size: 0.82rem;
        color: #78350f;
        line-height: 1.5;
    }

    /* ── Back button ── */
    #vwd-page .vwd-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.82rem;
        font-weight: 600;
        color: #6b7280;
        text-decoration: none;
        padding: 0.5rem 0.9rem;
        border-radius: 0.5rem;
        background: #f3f4f6;
        transition: background 0.15s, color 0.15s;
        border: none;
        cursor: pointer;
    }
    #vwd-page .vwd-back-btn:hover { background: #e5e7eb; color: #111827; }
    .dark #vwd-page .vwd-back-btn { background: #374151; color: #d1d5db; }
    .dark #vwd-page .vwd-back-btn:hover { background: #4b5563; }

    /* Badge */
    #vwd-page .vwd-badge {
        display: inline-block;
        font-size: 0.67rem;
        font-weight: 700;
        padding: 0.3em 0.8em;
        border-radius: 999px;
    }
    #vwd-page .vwd-badge-pending  { background:#fef3c7; color:#92400e; }
    #vwd-page .vwd-badge-approved { background:#d1fae5; color:#065f46; }
    #vwd-page .vwd-badge-rejected { background:#fee2e2; color:#991b1b; }
</style>

@php
    $record   = $this->record;
    $status   = $record->status;
    $statusIcon = match($status) {
        'approved' => '✅',
        'rejected' => '❌',
        default    => '⏳',
    };
@endphp

<div id="vwd-page">

    {{-- Back button --}}
    <div>
        <a href="{{ \Filament\Facades\Filament::getPanel('agent')->getUrl() }}/request-withdrawal"
           class="vwd-back-btn">
            <i class="fas fa-arrow-left"></i> Back to Withdrawals
        </a>
    </div>

    {{-- Status Banner --}}
    <div class="vwd-status-banner {{ $status }}">
        <div>
            <div class="vwd-status-label">Request Status</div>
            <div class="vwd-status-value">{{ ucfirst($status) }}</div>
            <div style="font-size:0.72rem; margin-top:0.3rem; opacity:0.7;">
                ID #{{ $record->id }} &bull; {{ $record->created_at->format('d M Y, h:i A') }}
            </div>
        </div>
        <div class="vwd-status-icon">{{ $statusIcon }}</div>
    </div>

    {{-- Amount Breakdown --}}
    <div class="vwd-amounts">
        <div class="vwd-amount-card requested">
            <div class="vwd-amount-label"><i class="fas fa-hand-holding-usd me-1"></i> Requested</div>
            <div class="vwd-amount-value">GHS {{ number_format($record->amount, 2) }}</div>
        </div>
        <div class="vwd-amount-card charge">
            <div class="vwd-amount-label"><i class="fas fa-minus-circle me-1"></i> Charge (10%)</div>
            <div class="vwd-amount-value">GHS {{ number_format($record->charge_amount ?? 0, 2) }}</div>
        </div>
        <div class="vwd-amount-card net">
            <div class="vwd-amount-label"><i class="fas fa-wallet me-1"></i> You Receive</div>
            <div class="vwd-amount-value">GHS {{ number_format($record->net_amount ?? 0, 2) }}</div>
        </div>
    </div>

    {{-- Details Card --}}
    <div class="vwd-card">
        <div class="vwd-card-header">
            <i class="fas fa-info-circle"></i> Request Details
        </div>
        <div class="vwd-detail-list">
            <div class="vwd-detail-row">
                <span class="vwd-detail-label"><i class="fas fa-hashtag"></i> Reference ID</span>
                <span class="vwd-detail-value">#{{ $record->id }}</span>
            </div>
            <div class="vwd-detail-row">
                <span class="vwd-detail-label"><i class="fas fa-mobile-alt"></i> MoMo Number</span>
                <span class="vwd-detail-value">{{ $record->mobile_number }}</span>
            </div>
            <div class="vwd-detail-row">
                <span class="vwd-detail-label"><i class="fas fa-tag"></i> Status</span>
                <span class="vwd-detail-value">
                    <span class="vwd-badge vwd-badge-{{ $status }}">{{ ucfirst($status) }}</span>
                </span>
            </div>
            <div class="vwd-detail-row">
                <span class="vwd-detail-label"><i class="fas fa-calendar-plus"></i> Requested At</span>
                <span class="vwd-detail-value">
                    {{ $record->requested_at ? \Carbon\Carbon::parse($record->requested_at)->format('d M Y, h:i A') : '—' }}
                </span>
            </div>
            <div class="vwd-detail-row">
                <span class="vwd-detail-label"><i class="fas fa-calendar-check"></i> Processed At</span>
                <span class="vwd-detail-value">
                    {{ $record->processed_at ? \Carbon\Carbon::parse($record->processed_at)->format('d M Y, h:i A') : 'Not yet processed' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Notes (only if present) --}}
    @if($record->notes)
    <div class="vwd-notes">
        <div class="vwd-notes-label">
            <i class="fas fa-sticky-note"></i> Reason 
        </div>
        <div class="vwd-notes-body">{{ $record->notes }}</div>
    </div>
    @endif

</div>

</x-filament-panels::page>
