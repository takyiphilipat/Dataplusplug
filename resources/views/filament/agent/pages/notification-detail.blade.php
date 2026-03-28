<x-filament-panels::page>
<div id="notif-detail-page" style="max-width:680px; margin:0 auto;">

    {{-- Back button --}}
    <a href="{{ route('filament.agent.pages.my-notifications') }}"
       style="display:inline-flex; align-items:center; gap:0.4rem; font-size:0.8rem; color:#6b7280; margin-bottom:1.25rem; text-decoration:none; font-weight:600;">
        &#8592; Back to Notifications
    </a>

    @php
        $data       = $this->notification->data;
        $title      = $data['title'] ?? 'Notification';
        $body       = $data['body'] ?? '';
        $isApproved = str_contains($title, 'Approved');
        $isRejected = str_contains($title, 'Rejected');
        $color      = $isApproved ? '#10b981' : ($isRejected ? '#ef4444' : '#f59e0b');
        $bg         = $isApproved ? '#f0fdf4' : ($isRejected ? '#fef2f2' : '#fffbeb');
        $icon       = $isApproved ? '✅' : ($isRejected ? '❌' : '⏳');
    @endphp

    <div style="background:#fff; border:1px solid #e5e7eb; border-radius:1rem; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

        {{-- Colored top bar --}}
        <div style="background:{{ $color }}; height:5px;"></div>

        <div style="padding:1.75rem;">

            {{-- Icon + Title --}}
            <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1.25rem;">
                <div style="width:3rem; height:3rem; background:{{ $bg }}; border-radius:0.75rem; display:flex; align-items:center; justify-content:center; font-size:1.4rem;">
                    {{ $icon }}
                </div>
                <div>
                    <div style="font-weight:800; font-size:1.05rem; color:#111827;">{{ $title }}</div>
                    <div style="font-size:0.72rem; color:#9ca3af; margin-top:0.1rem;">
                        {{ $this->notification->created_at->format('d M, Y · h:i A') }}
                    </div>
                </div>
            </div>

            {{-- Divider --}}
            <div style="border-top:1px solid #f3f4f6; margin-bottom:1.25rem;"></div>

            {{-- Body --}}
            <div style="font-size:0.88rem; color:#374151; line-height:1.65; margin-bottom:1.25rem;">
                {{ $body }}
            </div>

            {{-- Rejection reason block --}}
            @if($isRejected && $body)
                <div style="background:#fef2f2; border:1px solid #fecaca; border-left:4px solid #ef4444; border-radius:0 0.5rem 0.5rem 0; padding:0.875rem 1rem; margin-bottom:1.25rem;">
                    <div style="font-size:0.72rem; font-weight:700; color:#991b1b; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.3rem;">
                        Rejection Reason
                    </div>
                    <div style="font-size:0.85rem; color:#7f1d1d;">{{ $body }}</div>
                </div>
            @endif

            {{-- Status badge --}}
            <span style="display:inline-block; font-size:0.7rem; font-weight:700; padding:0.3em 0.9em; border-radius:999px; background:{{ $bg }}; color:{{ $color }};">
                {{ $isApproved ? 'Approved' : ($isRejected ? 'Rejected' : 'Pending') }}
            </span>

        </div>
    </div>

</div>
</x-filament-panels::page>
