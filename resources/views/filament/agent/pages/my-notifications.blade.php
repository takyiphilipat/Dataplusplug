<x-filament-panels::page>
<div id="notif-page">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
        <h2 style="font-weight:700; font-size:1rem;">Your Notifications</h2>
        <button wire:click="markAllRead" style="font-size:0.78rem; color:#10b981; background:none; border:none; cursor:pointer;">
            Mark all as read
        </button>
    </div>

    @forelse($this->getNotifications() as $notif)
        @php
            $isRead     = $notif->read_at !== null;
            $isApproved = str_contains($notif->data['title'] ?? '', 'Approved');
            $isRejected = str_contains($notif->data['title'] ?? '', 'Rejected');
            $detailUrl  = route('filament.agent.pages.notification-detail') . '?id=' . $notif->id;
        @endphp

        <a href="{{ $detailUrl }}" style="text-decoration:none; color:inherit; display:block; margin-bottom:0.65rem;">
            <div style="
                padding: 1rem 1.25rem;
                border-radius: 0.75rem;
                border: 1px solid {{ $isRead ? '#e5e7eb' : '#a7f3d0' }};
                background: {{ $isRead ? '#fff' : '#f0fdf4' }};
                border-left: 4px solid {{ $isApproved ? '#10b981' : ($isRejected ? '#ef4444' : '#f59e0b') }};
                transition: box-shadow 0.15s;
            " onmouseover="this.style.boxShadow='0 4px 12px rgba(0,0,0,0.08)'"
               onmouseout="this.style.boxShadow='none'">

                <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                    <div>
                        <div style="font-weight:700; font-size:0.88rem; color:#111827;">
                            {{ $notif->data['title'] ?? 'Notification' }}
                        </div>
                        <div style="font-size:0.78rem; color:#6b7280; margin-top:0.25rem;">
                            {{ $notif->data['body'] ?? '' }}
                        </div>
                    </div>
                    <div style="display:flex; flex-direction:column; align-items:flex-end; gap:0.4rem; margin-left:1rem; flex-shrink:0;">
                        <span style="font-size:0.65rem; color:#9ca3af; white-space:nowrap;">
                            {{ $notif->created_at->diffForHumans() }}
                        </span>
                        @if(!$isRead)
                            <span style="font-size:0.65rem; background:#d1fae5; color:#065f46; padding:0.2em 0.6em; border-radius:999px; font-weight:700;">
                                NEW
                            </span>
                        @endif
                    </div>
                </div>

            </div>
        </a>
    @empty
        <div style="text-align:center; padding:3rem 0; color:#9ca3af;">
            <div style="font-size:2rem; margin-bottom:0.5rem;">🔔</div>
            <div style="font-size:0.82rem;">No notifications yet.</div>
        </div>
    @endforelse

</div>
</x-filament-panels::page>
