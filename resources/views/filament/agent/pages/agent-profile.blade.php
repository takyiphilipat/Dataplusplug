@php
    $data = $this->getAgentData();
@endphp

<x-filament-panels::page>
    <div class="space-y-6" id="agent-profile-page">
        <style>
            /* Scoped to this page only */
            #agent-profile-page svg {
                width: 1rem !important;
                height: 1rem !important;
                vertical-align: middle;
            }

            /* Slightly larger for stat icons */
            #agent-profile-page .stats-icon svg {
                width: 1.125rem !important;
                height: 1.125rem !important;
            }

            /* Tighter gaps */
            #agent-profile-page .flex.items-center.gap-2,
            #agent-profile-page .flex.items-center.gap-3 {
                gap: 0.5rem !important;
            }

            /* Buttons and header actions */
            #agent-profile-page .filament-button svg,
            #agent-profile-page .filament-actions svg,
            #agent-profile-page .filament-page-header svg {
                width: 1rem !important;
                height: 1rem !important;
            }

            /* Truncate long referral URL and keep input height consistent */
            #agent-profile-page input[readonly] {
                max-width: 100%;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            /* Card styling (optional, keeps things compact and consistent) */
            #agent-profile-page .card {
                background: var(--color-bg, #0681ed);
                color: var(--color-text, #1556e3);
                padding: 1rem;
                border-radius: 0.5rem;
                box-shadow: 0 1px 2px rgba(7, 73, 242, 0.04);
            }

            @media (prefers-color-scheme: dark) {
                #agent-profile-page .card {
                    background: #0e54b6;
                    color: #f9fafb;
                    box-shadow: none;
                }
            }
        </style>

        <!-- Agent Information Card -->
        <x-filament::section>
            <x-slot name="heading">
                <div class="flex items-center gap-2">
                    <x-heroicon-s-user class="w-4 h-4 text-gray-500" aria-hidden="true" />
                    <span class="text-sm font-medium">Agent Information</span>
                </div>
            </x-slot>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="card">
                    <x-filament::section.description>
                        <strong class="text-gray-700 dark:text-gray-300 text-sm">Full Name</strong>
                    </x-filament::section.description>
                    <p class="mt-1 text-sm font-semibold flex items-center gap-2 leading-tight">
                        <x-heroicon-s-user class="w-4 h-4 text-gray-400" aria-hidden="true" />
                        <span class="text-gray-900 dark:text-white">{{ $data['name'] }}</span>
                    </p>
                </div>

                <div class="card">
                    <x-filament::section.description>
                        <strong class="text-gray-700 dark:text-gray-300 text-sm">Email Address</strong>
                    </x-filament::section.description>
                    <p class="mt-1 text-sm font-semibold flex items-center gap-2 leading-tight">
                        <x-heroicon-s-envelope class="w-4 h-4 text-gray-400" aria-hidden="true" />
                        <span class="text-gray-900 dark:text-white">{{ $data['email'] }}</span>
                    </p>
                </div>

                <div class="card">
                    <x-filament::section.description>
                        <strong class="text-gray-700 dark:text-gray-300 text-sm">Mobile Number</strong>
                    </x-filament::section.description>
                    <p class="mt-1 text-sm font-semibold flex items-center gap-2 leading-tight">
                        <x-heroicon-s-phone class="w-4 h-4 text-gray-400" aria-hidden="true" />
                        <span class="text-gray-900 dark:text-white">{{ $data['mobile'] }}</span>
                    </p>
                </div>

                <div class="card">
                    <x-filament::section.description>
                        <strong class="text-gray-700 dark:text-gray-300 text-sm">Account Status</strong>
                    </x-filament::section.description>
                    <p class="mt-1">
                        <x-filament::badge color="{{ $data['is_active'] ? 'success' : 'danger' }}">
                            {{ $data['is_active'] ? 'Active' : 'Inactive' }}
                        </x-filament::badge>
                    </p>
                </div>
            </div>
        </x-filament::section>

        <!-- Referral Information Card -->
        <x-filament::section>
            <x-slot name="heading">
                <div class="flex items-center gap-2">
                    <x-heroicon-s-link class="w-4 h-4 text-gray-500" aria-hidden="true" />
                    <span class="text-sm font-medium">Referral Information</span>
                </div>
            </x-slot>

            <x-slot name="description">
                Share your referral link with customers to earn commission
            </x-slot>

            <div class="space-y-4">
                <!-- Referral Code -->
                <div class="card">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Referral Code
                    </label>
                    <div class="flex items-center gap-2">
                        <x-filament::input.wrapper class="flex-1">
                            <x-filament::input
                                type="text"
                                readonly
                                value="{{ $data['referral_code'] }}"
                                class="font-mono text-base font-bold text-center"
                            />
                        </x-filament::input.wrapper>
                        <x-filament::button
                            color="gray"
                            icon="heroicon-s-clipboard-document"
                            onclick="copyToClipboard('{{ $data['referral_code'] }}', 'Referral code')"
                            class="px-3 py-1"
                        >
                            Copy
                        </x-filament::button>
                    </div>
                </div>

                <!-- Referral URL -->
                <div class="card">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Referral URL
                    </label>
                    <div class="flex items-center gap-2">
                        <x-filament::input.wrapper class="flex-1">
                            <x-filament::input
                                type="text"
                                readonly
                                value="{{ $data['referral_url'] }}"
                                class="font-mono text-sm truncate max-w-full"
                            />
                        </x-filament::input.wrapper>
                        <x-filament::button
                            color="primary"
                            icon="heroicon-s-clipboard-document"
                            onclick="copyToClipboard('{{ $data['referral_url'] }}', 'Referral URL')"
                            class="px-3 py-1"
                        >
                            Copy Link
                        </x-filament::button>
                    </div>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        <x-heroicon-s-information-circle class="w-4 h-4 inline text-gray-400" aria-hidden="true" />
                        Share this link with customers. When they purchase through your link, you earn commission.
                    </p>
                </div>
            </div>
        </x-filament::section>

        <!-- Statistics Grid -->
        <div class="grid md:grid-cols-4 gap-4">
            <!-- Total Orders -->
            <div class="card text-center">
                <div class="flex flex-col items-center">
                    <div class="stats-icon mb-2">
                        <x-heroicon-s-shopping-bag class="text-primary-500" />
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Orders</p>
                    <p class="text-2xl font-bold mt-1">
                        {{ number_format($data['total_orders']) }}
                    </p>
                </div>
            </div>

            <!-- Total Customers -->
            <div class="card text-center">
                <div class="flex flex-col items-center">
                    <div class="stats-icon mb-2">
                        <x-heroicon-s-user-group class="text-success-500" />
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Customers</p>
                    <p class="text-2xl font-bold mt-1">
                        {{ number_format($data['total_customers']) }}
                    </p>
                </div>
            </div>

            <!-- Total Earnings -->
            <div class="card text-center">
                <div class="flex flex-col items-center">
                    <div class="stats-icon mb-2">
                        <x-heroicon-s-currency-dollar class="text-warning-500" />
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Earnings</p>
                    <p class="text-2xl font-bold mt-1">
                        GHS {{ number_format($data['total_earnings'], 2) }}
                    </p>
                </div>
            </div>

            <!-- Monthly Earnings -->
            <div class="card text-center">
                <div class="flex flex-col items-center">
                    <div class="stats-icon mb-2">
                        <x-heroicon-s-calendar class="text-info-500" />
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">This Month</p>
                    <p class="text-2xl font-bold mt-1">
                        GHS {{ number_format($data['monthly_earnings'], 2) }}
                    </p>
                </div>
            </div>
        </div>

        <script>
            function copyToClipboard(text, label) {
                navigator.clipboard.writeText(text).then(function() {
                    new FilamentNotification()
                        .title(label + ' copied!')
                        .success()
                        .send();
                }).catch(function(err) {
                    console.error('Could not copy text: ', err);
                });
            }
        </script>
    </div>
</x-filament-panels::page>
