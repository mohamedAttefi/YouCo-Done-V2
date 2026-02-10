<x-app-layout>
    <div class="flex flex-1">
        <!-- Sidebar Navigation -->
        <aside class="flex w-64 flex-col border-r border-[#e7e7f3] bg-white p-4">
            <nav class="space-y-1">
                <a class="flex items-center gap-3 rounded-lg bg-primary/10 px-3 py-2.5 text-primary" href="{{ route('admin.dashboard') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="text-sm font-semibold">Dashboard</span>
                </a>
                <a class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-gray-500 hover:bg-gray-50 hover:text-primary transition-all" href="#">
                    <span class="material-symbols-outlined">analytics</span>
                    <span class="text-sm font-medium">Deep Analytics</span>
                </a>
                <a class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-gray-500 hover:bg-gray-50 hover:text-primary transition-all" href="#">
                    <span class="material-symbols-outlined">payments</span>
                    <span class="text-sm font-medium">Payments</span>
                </a>
                <a class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-gray-500 hover:bg-gray-50 hover:text-primary transition-all" href="#">
                    <span class="material-symbols-outlined">storefront</span>
                    <span class="text-sm font-medium">Restaurants</span>
                </a>
                <a class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-gray-500 hover:bg-gray-50 hover:text-primary transition-all" href="#">
                    <span class="material-symbols-outlined">group</span>
                    <span class="text-sm font-medium">Users</span>
                </a>
                <div class="my-4 px-3 text-[10px] font-bold uppercase tracking-widest text-gray-400">Management</div>
                <a class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-gray-500 hover:bg-gray-50 hover:text-primary transition-all" href="#">
                    <span class="material-symbols-outlined">verified_user</span>
                    <span class="text-sm font-medium">Security</span>
                </a>
                <a class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-gray-500 hover:bg-gray-50 hover:text-primary transition-all" href="#">
                    <span class="material-symbols-outlined">settings</span>
                    <span class="text-sm font-medium">System Settings</span>
                </a>
            </nav>
            <div class="mt-auto rounded-xl bg-primary/5 p-4">
                <div class="flex items-center gap-2 text-primary">
                    <span class="material-symbols-outlined text-sm">info</span>
                    <span class="text-xs font-bold uppercase">Pro Tip</span>
                </div>
                <p class="mt-1 text-xs leading-relaxed text-gray-600">Custom reports can now be scheduled for weekly email delivery.</p>
            </div>
        </aside>
        <!-- Main Content Area -->
        <main class="flex-1 bg-background-light p-8">
            <!-- Dashboard Header -->
            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-black tracking-tight text-[#0d0d1b]">Analytics Overview</h1>
                    <p class="text-gray-500">Track restaurant performance and global financial metrics in real-time.</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex overflow-hidden rounded-lg border border-[#cfcfe7] bg-white">
                        <button class="px-4 py-2 text-sm font-medium hover:bg-gray-50 border-r border-[#cfcfe7]">Day</button>
                        <button class="bg-primary/5 px-4 py-2 text-sm font-bold text-primary border-r border-[#cfcfe7]">Week</button>
                        <button class="px-4 py-2 text-sm font-medium hover:bg-gray-50">Month</button>
                    </div>
                    <button class="flex items-center gap-2 rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-primary/20 hover:opacity-90 transition-opacity">
                        <span class="material-symbols-outlined text-lg">download</span>
                        <span>Export Data</span>
                    </button>
                </div>
            </div>
            <!-- KPI Tiles -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-[#cfcfe7] bg-white p-6 transition-shadow hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-gray-500">Total Revenue</span>
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-green-100 text-green-600">
                            <span class="material-symbols-outlined text-lg">trending_up</span>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-2xl font-bold text-[#0d0d1b]">${{ number_format($totalRevenue, 2) }}</h3>
                        <p class="mt-1 text-xs font-medium text-green-600">Paid revenue</p>
                    </div>
                </div>
                <div class="rounded-xl border border-[#cfcfe7] bg-white p-6 transition-shadow hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-gray-500">Booking Volume</span>
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-100 text-blue-600">
                            <span class="material-symbols-outlined text-lg">calendar_today</span>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-2xl font-bold text-[#0d0d1b]">{{ number_format($bookingVolume) }}</h3>
                        <p class="mt-1 text-xs font-medium text-blue-600">All reservations</p>
                    </div>
                </div>
                <div class="rounded-xl border border-[#cfcfe7] bg-white p-6 transition-shadow hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-gray-500">Confirmed Reservations</span>
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-purple-100 text-purple-600">
                            <span class="material-symbols-outlined text-lg">loyalty</span>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-2xl font-bold text-[#0d0d1b]">{{ number_format($confirmedReservations) }}</h3>
                        <p class="mt-1 text-xs font-medium text-green-600">Confirmed bookings</p>
                    </div>
                </div>
                <div class="rounded-xl border border-[#cfcfe7] bg-white p-6 transition-shadow hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-gray-500">Total Restaurants</span>
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-100 text-orange-600">
                            <span class="material-symbols-outlined text-lg">bolt</span>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-2xl font-bold text-[#0d0d1b]">{{ number_format($totalRestaurants) }}</h3>
                        <p class="mt-1 text-xs font-medium text-green-600">Active listings</p>
                    </div>
                </div>
            </div>
            <!-- Main Analytics Section -->
            <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-3">
                <!-- Revenue & Volume Charts Container -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Revenue Area Chart Placeholder -->
                    <div class="rounded-xl border border-[#cfcfe7] bg-white p-6">
                        <div class="mb-6 flex items-center justify-between">
                            <h3 class="text-lg font-bold">Revenue Insights</h3>
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1">
                                    <span class="h-2 w-2 rounded-full bg-primary"></span>
                                    <span class="text-xs text-gray-500">Current</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <span class="h-2 w-2 rounded-full bg-gray-200"></span>
                                    <span class="text-xs text-gray-500">Previous</span>
                                </div>
                            </div>
                        </div>
                        <div class="relative h-64 w-full">
                            <div class="absolute inset-0 flex items-end justify-between gap-2 px-2">
                                <!-- Simple bar visual representation -->
                                <div class="w-full h-24 bg-primary/20 rounded-t"></div>
                                <div class="w-full h-32 bg-primary/20 rounded-t"></div>
                                <div class="w-full h-28 bg-primary/20 rounded-t"></div>
                                <div class="w-full h-48 bg-primary/40 rounded-t"></div>
                                <div class="w-full h-56 bg-primary/60 rounded-t"></div>
                                <div class="w-full h-40 bg-primary/40 rounded-t"></div>
                                <div class="w-full h-36 bg-primary/30 rounded-t"></div>
                                <div class="w-full h-60 bg-primary/80 rounded-t"></div>
                                <div class="w-full h-52 bg-primary/70 rounded-t"></div>
                                <div class="w-full h-44 bg-primary/50 rounded-t"></div>
                                <div class="w-full h-64 bg-primary rounded-t"></div>
                                <div class="w-full h-56 bg-primary/80 rounded-t"></div>
                            </div>
                            <div class="absolute bottom-[-24px] flex w-full justify-between px-2 text-[10px] font-bold text-gray-400">
                                <span>JAN</span><span>FEB</span><span>MAR</span><span>APR</span><span>MAY</span><span>JUN</span><span>JUL</span><span>AUG</span><span>SEP</span><span>OCT</span><span>NOV</span><span>DEC</span>
                            </div>
                        </div>
                    </div>
                    <!-- Recent Payments Table -->
                    <div class="rounded-xl border border-[#cfcfe7] bg-white">
                        <div class="border-b border-[#e7e7f3] p-6">
                            <h3 class="text-lg font-bold">Recent Transactions</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="bg-gray-50/50 text-xs font-bold uppercase tracking-wider text-gray-500">
                                        <th class="px-6 py-4">Transaction ID</th>
                                        <th class="px-6 py-4">Restaurant</th>
                                        <th class="px-6 py-4">Amount</th>
                                        <th class="px-6 py-4">Date</th>
                                        <th class="px-6 py-4 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#e7e7f3] text-sm">
                                    @forelse ($recentTransactions as $payment)
                                        @php
                                            $statusColor = $payment->status === 'paid' ? 'green' : ($payment->status === 'pending' ? 'blue' : 'red');
                                        @endphp
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="whitespace-nowrap px-6 py-4 font-mono text-gray-600">#{{ strtoupper(\Illuminate\Support\Str::limit($payment->transaction_id ?? $payment->id, 8, '')) }}</td>
                                            <td class="px-6 py-4 font-semibold">{{ $payment->reservation->restaurant->name ?? '—' }}</td>
                                            <td class="px-6 py-4 font-bold text-primary">${{ number_format($payment->amount, 2) }}</td>
                                            <td class="px-6 py-4 text-gray-500">{{ optional($payment->paid_at)->format('M d, Y') ?? $payment->created_at->format('M d, Y') }}</td>
                                            <td class="px-6 py-4">
                                                <div class="mx-auto flex w-fit items-center gap-1.5 rounded-full bg-{{ $statusColor }}-100 px-3 py-1 text-xs font-bold text-{{ $statusColor }}-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-{{ $statusColor }}-700"></span>
                                                    {{ ucfirst($payment->status) }}
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-6 text-center text-sm text-gray-500">No transactions yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="flex items-center justify-center border-t border-[#e7e7f3] p-4">
                            <button class="text-sm font-bold text-primary hover:underline">View All Transactions</button>
                        </div>
                    </div>
                </div>
                <!-- Right Column: Leaderboard & Stats -->
                <div class="space-y-8">
                    <!-- Top 5 Restaurants Leaderboard -->
                    <div class="rounded-xl border border-[#cfcfe7] bg-white p-6">
                        <h3 class="mb-6 text-lg font-bold">Top 5 Restaurants</h3>
                        <div class="space-y-6">
                            @forelse ($topRestaurants as $row)
                                <div class="flex items-center gap-4">
                                    <div class="relative flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-gray-50 font-bold text-gray-600">
                                        {{ $loop->iteration }}
                                        @if ($loop->first)
                                            <span class="absolute -right-1 -top-1 material-symbols-outlined text-sm text-yellow-500">stars</span>
                                        @endif
                                    </div>
                                    <div class="flex-1 overflow-hidden">
                                        <h4 class="truncate font-bold text-[#0d0d1b]">{{ $row->restaurant->name ?? 'Unknown' }}</h4>
                                        <p class="text-xs text-gray-500">{{ number_format($row->total_reservations) }} bookings</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-sm font-bold text-primary">{{ $row->restaurant->city ?? '' }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-sm text-gray-500">No restaurant data yet.</div>
                            @endforelse
                        </div>
                        <button class="mt-8 w-full rounded-lg bg-[#f0f0f7] py-2.5 text-sm font-bold text-[#0d0d1b] hover:bg-[#e7e7f3] transition-colors">
                            View Full Leaderboard
                        </button>
                    </div>
                    <div class="rounded-xl border border-[#cfcfe7] bg-white p-6">
                        <h3 class="mb-4 text-lg font-bold">Restaurants by City</h3>
                        <div class="space-y-3 text-sm">
                            @forelse ($restaurantsByCity as $row)
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">{{ $row->city }}</span>
                                    <span class="font-bold text-[#0d0d1b]">{{ $row->total }}</span>
                                </div>
                            @empty
                                <div class="text-gray-500">No data available.</div>
                            @endforelse
                        </div>
                    </div>
                    <!-- System Health / Status Card -->
                    <div class="rounded-xl bg-background-dark p-6 text-white shadow-xl">
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="text-lg font-bold">System Status</h3>
                            <div class="flex items-center gap-1.5 rounded-full bg-green-500/20 px-2.5 py-1 text-[10px] font-bold uppercase tracking-widest text-green-400">
                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-green-400"></span>
                                Live
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <div class="mb-1 flex justify-between text-xs">
                                    <span class="text-gray-400">Server Load</span>
                                    <span class="text-white">42%</span>
                                </div>
                                <div class="h-1.5 w-full rounded-full bg-gray-700">
                                    <div class="h-full w-[42%] rounded-full bg-primary"></div>
                                </div>
                            </div>
                            <div>
                                <div class="mb-1 flex justify-between text-xs">
                                    <span class="text-gray-400">Payment Gateway Response</span>
                                    <span class="text-white">124ms</span>
                                </div>
                                <div class="h-1.5 w-full rounded-full bg-gray-700">
                                    <div class="h-full w-[15%] rounded-full bg-green-400"></div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 border-t border-gray-800 pt-4">
                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-widest mb-3">Recent Logs</p>
                            <div class="space-y-2 text-xs text-gray-300">
                                <div class="flex gap-2">
                                    <span class="text-gray-600">14:22:10</span>
                                    <span>Payout batch #901 processed</span>
                                </div>
                                <div class="flex gap-2">
                                    <span class="text-gray-600">14:18:02</span>
                                    <span>New restaurant onboarded: 'The Loft'</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
