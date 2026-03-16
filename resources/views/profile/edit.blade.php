<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('My Profile') }}
    </h2>
</x-slot>

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@600&display=swap');

    .profile-root {
        font-family: 'DM Sans', sans-serif;
        background: #f0ede8;
        min-height: 100vh;
        padding: 2.5rem 1rem;
    }

    .profile-container {
        max-width: 1100px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 1.5rem;
        align-items: start;
    }

    /* ── LEFT SIDEBAR ── */
    .sidebar {
        background: #1a1a2e;
        border-radius: 20px;
        padding: 2rem 1.5rem;
        color: #fff;
        margin-top: 70px;
        position: sticky;
        top: 2rem;
        box-shadow: 0 20px 60px rgba(26,26,46,.35);
    }

    .sidebar-avatar-wrap {
        position: relative;
        width: 100px;
        height: 100px;
        margin: 0 auto 1.25rem;
    }

    .sidebar-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e8c97e;
    }

    .sidebar-avatar-placeholder {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg,#2d2d5e,#3d3d7e);
        border: 3px solid #e8c97e;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        color: #e8c97e;
        font-family: 'Playfair Display', serif;
    }

    .sidebar-name {
        font-family: 'Playfair Display', serif;
        font-size: 1.2rem;
        text-align: center;
        color: #fff;
        margin-bottom: 0.25rem;
    }

    .sidebar-email {
        text-align: center;
        font-size: 0.78rem;
        color: #9090b8;
        margin-bottom: 1.75rem;
        word-break: break-all;
    }

    .sidebar-divider {
        border: none;
        border-top: 1px solid #2d2d4e;
        margin-bottom: 1.5rem;
    }

    .sidebar-label {
        font-size: 0.68rem;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: #5a5a7a;
        margin-bottom: 0.65rem;
    }

    .sidebar-info-row {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        margin-bottom: 0.85rem;
    }

    .sidebar-info-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #23234a;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sidebar-info-icon svg {
        width: 16px;
        height: 16px;
        stroke: #e8c97e;
        fill: none;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .sidebar-info-text {
        font-size: 0.82rem;
        color: #c8c8e8;
        word-break: break-all;
    }

    .dashboard-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        width: 100%;
        margin-top: 2rem;
        padding: 0.8rem 1rem;
        border-radius: 12px;
        background: linear-gradient(135deg, #e8c97e, #d4a843);
        color: #1a1a2e;
        font-weight: 600;
        font-size: 0.88rem;
        text-decoration: none;
        letter-spacing: .02em;
        transition: transform .15s, box-shadow .15s;
        box-shadow: 0 4px 18px rgba(232,201,126,.3);
    }

    .dashboard-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(232,201,126,.45);
    }

    .dashboard-btn svg {
        width: 16px;
        height: 16px;
        fill: none;
        stroke: #1a1a2e;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* ── MAIN CONTENT ── */
    .main-col {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .card {
        background: #fff;
        margin-top: 70px;
        border-radius: 20px;
        padding: 2rem 2rem 2.25rem;
        box-shadow: 0 4px 24px rgba(0,0,0,.07);
    }

    .card-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.1rem;
        color: #1a1a2e;
        margin-bottom: 0.25rem;
    }

    .card-subtitle {
        font-size: 0.8rem;
        color: #9090b0;
        margin-bottom: 1.75rem;
    }

    /* avatar upload area */
    .avatar-upload-row {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        margin-bottom: 1.75rem;
    }

    .avatar-preview {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e8c97e;
        flex-shrink: 0;
    }

    .avatar-placeholder-sm {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: #f0ede8;
        border: 2px solid #e8c97e;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #d4a843;
        font-family: 'Playfair Display', serif;
        flex-shrink: 0;
    }

    .avatar-upload-info p {
        font-size: 0.8rem;
        color: #9090b0;
        margin-top: 0.25rem;
    }

    .btn-upload {
        display: inline-block;
        padding: 0.45rem 1rem;
        border-radius: 8px;
        background: #f0ede8;
        color: #1a1a2e;
        font-size: 0.8rem;
        font-weight: 500;
        cursor: pointer;
        border: 1px solid #ddd8d0;
        transition: background .15s;
    }

    .btn-upload:hover { background: #e5e0d8; }

    /* form grid */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem 1.25rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }

    .form-group.full { grid-column: 1 / -1; }

    .form-label {
        font-size: 0.78rem;
        font-weight: 500;
        color: #5a5a7a;
        letter-spacing: .02em;
    }

    .form-input {
        padding: 0.65rem 0.9rem;
        border: 1.5px solid #e4e0d8;
        border-radius: 10px;
        font-size: 0.88rem;
        font-family: 'DM Sans', sans-serif;
        color: #1a1a2e;
        background: #faf9f7;
        transition: border .15s, box-shadow .15s;
        outline: none;
    }

    .form-input:focus {
        border-color: #d4a843;
        box-shadow: 0 0 0 3px rgba(212,168,67,.12);
        background: #fff;
    }

    .form-input.disabled-input {
        background: #f5f3f0;
        color: #9090b0;
        cursor: not-allowed;
    }

    .input-hint {
        font-size: 0.72rem;
        color: #b0aac0;
    }

    .form-error {
        font-size: 0.72rem;
        color: #e05252;
    }

    /* status alert */
    .alert-success {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        background: #f0faf4;
        border: 1px solid #86efac;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 0.82rem;
        color: #166534;
        margin-bottom: 1.25rem;
    }

    .alert-success svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        stroke: #22c55e;
        fill: none;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* save button */
    .btn-save {
        margin-top: 1.5rem;
        padding: 0.75rem 2rem;
        border-radius: 12px;
        background: #1a1a2e;
        color: #e8c97e;
        font-weight: 600;
        font-size: 0.88rem;
        font-family: 'DM Sans', sans-serif;
        border: none;
        cursor: pointer;
        transition: background .15s, transform .15s;
        letter-spacing: .02em;
    }

    .btn-save:hover {
        background: #2d2d5e;
        transform: translateY(-1px);
    }

    /* password section */
    .btn-save-secondary {
        margin-top: 1.5rem;
        padding: 0.75rem 2rem;
        border-radius: 12px;
        background: #f0ede8;
        color: #1a1a2e;
        font-weight: 600;
        font-size: 0.88rem;
        font-family: 'DM Sans', sans-serif;
        border: 1.5px solid #ddd8d0;
        cursor: pointer;
        transition: background .15s;
    }

    .btn-save-secondary:hover { background: #e5e0d8; }

    /* danger zone */
    .danger-card {
        border: 1.5px solid #fecaca;
        background: #fff9f9;
    }

    .danger-card .card-title { color: #b91c1c; }

    .btn-danger {
        margin-top: 1.25rem;
        padding: 0.7rem 1.75rem;
        border-radius: 12px;
        background: #fff;
        color: #b91c1c;
        font-weight: 600;
        font-size: 0.85rem;
        font-family: 'DM Sans', sans-serif;
        border: 1.5px solid #fca5a5;
        cursor: pointer;
        transition: background .15s, color .15s;
    }

    .btn-danger:hover { background: #b91c1c; color: #fff; }

    /* modal */
    .modal-overlay {
        display: none;
        position: fixed; inset: 0;
        background: rgba(0,0,0,.45);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }

    .modal-overlay.active { display: flex; }

    .modal-box {
        background: #fff;
        border-radius: 20px;
        padding: 2rem;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 30px 80px rgba(0,0,0,.2);
    }

    .modal-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.1rem;
        color: #b91c1c;
        margin-bottom: 0.5rem;
    }

    .modal-text {
        font-size: 0.85rem;
        color: #6b7280;
        margin-bottom: 1.25rem;
        line-height: 1.6;
    }

    .modal-actions {
        display: flex;
        gap: 0.75rem;
        justify-content: flex-end;
    }

    .btn-cancel {
        padding: 0.65rem 1.25rem;
        border-radius: 10px;
        border: 1.5px solid #e5e7eb;
        background: #fff;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.85rem;
        cursor: pointer;
        color: #374151;
    }

    .btn-cancel:hover { background: #f9fafb; }

    @media (max-width: 768px) {
        .profile-container {
            grid-template-columns: 1fr;
        }
        .sidebar { position: static; }
        .form-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="profile-root">
    <div class="profile-container">

        {{-- ════════════════════════════════════
             SIDEBAR
        ════════════════════════════════════ --}}
        <aside class="sidebar" top margin=-200px>
            <div class="sidebar-avatar-wrap">
                @if(Auth::user()->avatar)
                    <img src="{{ asset('images/avatars/' . Auth::user()->avatar) }}"
                         alt="avatar"
                         class="sidebar-avatar">
                @else
                    <div class="sidebar-avatar-placeholder">
                        {{ strtoupper(substr(Auth::user()->first_name ?? Auth::user()->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            <div class="sidebar-name">
                {{ Auth::user()->first_name ?? '' }} {{ Auth::user()->last_name ?? Auth::user()->name }}
            </div>
            <div class="sidebar-email">{{ Auth::user()->email }}</div>

            <hr class="sidebar-divider">

            <div class="sidebar-label">Contact</div>

            <div class="sidebar-info-row">
                <div class="sidebar-info-icon">
                    <svg viewBox="0 0 24 24" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.86 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.77 1h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.69 2.81a2 2 0 0 1-.45 2.11L8.09 8.91a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.91.33 1.85.56 2.81.69A2 2 0 0 1 22 16.92z"/></svg>
                </div>
                <span class="sidebar-info-text">{{ Auth::user()->mobile ?? '—' }}</span>
            </div>

            <div class="sidebar-info-row">
                <div class="sidebar-info-icon">
                    <svg viewBox="0 0 24 24" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </div>
                <span class="sidebar-info-text">{{ Auth::user()->email }}</span>
            </div>

            <hr class="sidebar-divider" style="margin-top:.75rem">


@if(Auth::user()->is_admin)
    <a href="{{ route('filament.admin.pages.dashboard') }}" class="dashboard-btn">
        <svg viewBox="0 0 24 24" stroke-width="2.5">
                <rect x="3" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="14" width="7" height="7" rx="1"/>
                <rect x="3" y="14" width="7" height="7" rx="1"/>
            </svg>
            Go to Admin Dashboard
        </a>
    @elseif(Auth::user()->is_agent)
        <a href="{{ route('filament.agent.pages.dashboard') }}" class="dashboard-btn">
            <svg viewBox="0 0 24 24" stroke-width="2.5">
                <rect x="3" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="14" width="7" height="7" rx="1"/>
                <rect x="3" y="14" width="7" height="7" rx="1"/>
            </svg>
            Go to Agent Dashboard
        </a>
    @endif
        </aside>

        {{-- ════════════════════════════════════
             MAIN CONTENT
        ════════════════════════════════════ --}}
        <div class="main-col">

            {{-- ── UPDATE PROFILE INFO ── --}}
            <div class="card">
                <div class="card-title">Profile Information</div>
                <div class="card-subtitle">Update your personal details and profile photo.</div>

                @if (session('status') === 'profile-updated')
                    <div class="alert-success">
                        <svg viewBox="0 0 24 24" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Your profile has been updated successfully.
                    </div>
                @endif

                <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('patch')

                    {{-- Avatar upload --}}
                    <div class="avatar-upload-row">
                        @if(Auth::user()->avatar)
                            <img src="{{ asset('images/avatars/' . Auth::user()->avatar) }}"
                                 alt="avatar"
                                 class="avatar-preview"
                                 id="avatar-preview-img">
                        @else
                            <div class="avatar-placeholder-sm" id="avatar-placeholder">
                                {{ strtoupper(substr(Auth::user()->first_name ?? Auth::user()->name, 0, 1)) }}
                            </div>
                            <img src="" alt="avatar" class="avatar-preview" id="avatar-preview-img" style="display:none">
                        @endif

                        <div class="avatar-upload-info">
                            <label for="avatar" class="btn-upload">
                                📷 &nbsp;Change Photo
                            </label>
                            <input type="file" id="avatar" name="avatar" accept="image/*" style="display:none"
                                   onchange="previewAvatar(event)">
                            <p>JPG, PNG or GIF · Max 2 MB</p>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label" for="first_name">First Name</label>
                            <input class="form-input @error('first_name') border-red-400 @enderror"
                                   type="text" id="first_name" name="first_name"
                                   value="{{ old('first_name', $user->first_name) }}" required>
                            @error('first_name')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="last_name">Last Name</label>
                            <input class="form-input @error('last_name') border-red-400 @enderror"
                                   type="text" id="last_name" name="last_name"
                                   value="{{ old('last_name', $user->last_name) }}" required>
                            @error('last_name')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label class="form-label" for="name">Link Name</label>
                            <input class="form-input @error('name') border-red-400 @enderror"
                                   type="text" id="name" name="name"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label class="form-label" for="email">Email Address</label>
                            <input class="form-input disabled-input"
                                   type="email" id="email"
                                   value="{{ $user->email }}" disabled readonly>
                            <span class="input-hint">Email address cannot be changed.</span>
                        </div>

                        <div class="form-group full">
                            <label class="form-label" for="mobile">Mobile Number</label>
                            <input class="form-input @error('mobile') border-red-400 @enderror"
                                   type="tel" id="mobile" name="mobile"
                                   value="{{ old('mobile', $user->mobile) }}"
                                   placeholder="+263 7X XXX XXXX">
                            @error('mobile')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn-save">Save Changes</button>
                </form>
            </div>

            {{-- ── UPDATE PASSWORD ── --}}
            <div class="card">
                <div class="card-title">Change Password</div>
                <div class="card-subtitle">Ensure your account is protected with a strong password.</div>

                @if (session('status') === 'password-updated')
                    <div class="alert-success">
                        <svg viewBox="0 0 24 24" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Password updated successfully.
                    </div>
                @endif

                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="form-grid">
                        <div class="form-group full">
                            <label class="form-label" for="current_password">Current Password</label>
                            <input class="form-input @error('current_password', 'updatePassword') border-red-400 @enderror"
                                   type="password" id="current_password" name="current_password"
                                   autocomplete="current-password">
                            @error('current_password', 'updatePassword')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password">New Password</label>
                            <input class="form-input @error('password', 'updatePassword') border-red-400 @enderror"
                                   type="password" id="password" name="password"
                                   autocomplete="new-password">
                            @error('password', 'updatePassword')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password_confirmation">Confirm New Password</label>
                            <input class="form-input"
                                   type="password" id="password_confirmation"
                                   name="password_confirmation"
                                   autocomplete="new-password">
                        </div>
                    </div>

                    <button type="submit" class="btn-save-secondary">Update Password</button>
                </form>
            </div>

            {{-- ── DELETE ACCOUNT ── --}}
            <div class="card danger-card">
                <div class="card-title">Danger Zone</div>
                <div class="card-subtitle" style="color:#b91c1c;opacity:.75">
                    Permanently delete your account and all associated data. This action cannot be undone.
                </div>

                <button type="button" class="btn-danger" onclick="document.getElementById('deleteModal').classList.add('active')">
                    Delete My Account
                </button>
            </div>

        </div>{{-- /main-col --}}
    </div>{{-- /profile-container --}}
</div>

{{-- ════════════════════════════════════
     DELETE ACCOUNT MODAL
════════════════════════════════════ --}}
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-title">Delete Account</div>
        <p class="modal-text">
            Are you absolutely sure? This will permanently delete your account,
            all your data, and cannot be recovered. Please enter your password to confirm.
        </p>

        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')

            <div class="form-group" style="margin-bottom:1rem">
                <label class="form-label" for="del_password">Your Password</label>
                <input class="form-input @error('password', 'userDeletion') border-red-400 @enderror"
                       type="password"
                       id="del_password"
                       name="password"
                       placeholder="Enter your password">
                @error('password', 'userDeletion')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel"
                        onclick="document.getElementById('deleteModal').classList.remove('active')">
                    Cancel
                </button>
                <button type="submit" class="btn-danger" style="margin-top:0">
                    Yes, Delete Account
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewAvatar(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        const img = document.getElementById('avatar-preview-img');
        const placeholder = document.getElementById('avatar-placeholder');
        img.src = e.target.result;
        img.style.display = 'block';
        if (placeholder) placeholder.style.display = 'none';
    };
    reader.readAsDataURL(file);
}

// Auto-open modal if there's a deletion error
@if ($errors->userDeletion->isNotEmpty())
    document.getElementById('deleteModal').classList.add('active');
@endif
</script>

</x-app-layout>
