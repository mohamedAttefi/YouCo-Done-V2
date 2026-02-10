<x-app-layout>
    <main class="flex flex-1 overflow-hidden">
        <!-- Left Sidebar Navigation -->
        <aside class="flex w-20 flex-col items-center gap-4 border-r border-slate-200 bg-white py-6 dark:border-slate-800 dark:bg-background-dark">
            <button class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary/20 text-primary">
                <span class="material-symbols-outlined">calendar_today</span>
            </button>
            <button class="flex h-12 w-12 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800">
                <span class="material-symbols-outlined">groups</span>
            </button>
            <button class="flex h-12 w-12 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800">
                <span class="material-symbols-outlined">table_restaurant</span>
            </button>
            <button class="flex h-12 w-12 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800">
                <span class="material-symbols-outlined">history</span>
            </button>
            <div class="mt-auto">
                <button class="flex h-12 w-12 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800">
                    <span class="material-symbols-outlined">help</span>
                </button>
            </div>
        </aside>
        <!-- Main Content Area -->
        <section class="flex flex-1 flex-col overflow-hidden">
            <!-- Status Strip -->
            <div class="grid grid-cols-4 gap-4 border-b border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-background-dark/50">
                <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Covers Today</p>
                    <div class="mt-1 flex items-end gap-2">
                        <span class="text-2xl font-black text-slate-900 dark:text-white">{{ $totalCovers }}</span>
                        <span class="mb-1 text-xs font-bold text-primary">Updated today</span>
                    </div>
                </div>
                <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Arrived (Confirmed)</p>
                    <div class="mt-1 flex items-end gap-2">
                        <span class="text-2xl font-black text-slate-900 dark:text-white">{{ $arrived }}</span>
                        <div class="h-2 w-24 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                            <div class="h-full w-2/5 bg-primary"></div>
                        </div>
                    </div>
                </div>
                <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Expected (Next 2h)</p>
                    <div class="mt-1 flex items-end gap-2">
                        <span class="text-2xl font-black text-slate-900 dark:text-white">{{ $expectedNext }}</span>
                        <span class="mb-1 text-xs font-bold text-amber-500">Upcoming</span>
                    </div>
                </div>
                <div class="flex items-center justify-end">
                    <a class="flex h-12 items-center gap-2 rounded-xl bg-primary px-6 font-bold text-background-dark shadow-lg shadow-primary/20 hover:brightness-110" href="{{ route('restaurateur.availability') }}">
                        <span class="material-symbols-outlined">tune</span>
                        Manage Availability
                    </a>
                </div>
            </div>
            <!-- Timeline View -->
            <div class="flex-1 overflow-auto bg-slate-50 p-6 dark:bg-background-dark">
                <div class="mb-4 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">Today's Timeline</h3>
                        <div class="flex gap-1 rounded-lg bg-white p-1 shadow-sm dark:bg-slate-800">
                            <button class="rounded-md bg-slate-100 px-3 py-1 text-xs font-bold text-slate-900 dark:bg-slate-700 dark:text-white">Morning</button>
                            <button class="rounded-md px-3 py-1 text-xs font-bold text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-900">Afternoon</button>
                            <button class="rounded-md px-3 py-1 text-xs font-bold text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-900">Evening</button>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-slate-500">
                        <span class="material-symbols-outlined text-base">schedule</span>
                        <span class="font-medium">Current Time: 12:45 PM</span>
                    </div>
                </div>
                <!-- Timeline Grid Wrapper -->
                <div class="relative min-w-[1200px] rounded-2xl bg-white shadow-sm dark:bg-slate-900">
                    <!-- Time Headers -->
                    <div class="sticky top-0 z-10 flex border-b border-slate-100 bg-white/80 backdrop-blur-md dark:border-slate-800 dark:bg-slate-900/80">
                        <div class="w-24 shrink-0 border-r border-slate-100 p-4 dark:border-slate-800"></div>
                        <div class="flex flex-1">
                            <div class="w-[120px] p-4 text-center text-xs font-bold uppercase text-slate-400">11:00</div>
                            <div class="w-[120px] p-4 text-center text-xs font-bold uppercase text-slate-400">12:00</div>
                            <div class="w-[120px] p-4 text-center text-xs font-bold uppercase text-slate-400">13:00</div>
                            <div class="w-[120px] p-4 text-center text-xs font-bold uppercase text-slate-400">14:00</div>
                            <div class="w-[120px] p-4 text-center text-xs font-bold uppercase text-slate-400">15:00</div>
                            <div class="w-[120px] p-4 text-center text-xs font-bold uppercase text-slate-400">16:00</div>
                            <div class="w-[120px] p-4 text-center text-xs font-bold uppercase text-slate-400">17:00</div>
                            <div class="w-[120px] p-4 text-center text-xs font-bold uppercase text-slate-400">18:00</div>
                        </div>
                    </div>
                    <!-- Grid Rows -->
                    <div class="timeline-grid">
                        <!-- Table 01 Row -->
                        <div class="flex border-b border-slate-100 dark:border-slate-800">
                            <div class="w-24 shrink-0 border-r border-slate-100 bg-slate-50/50 p-4 text-center dark:border-slate-800 dark:bg-slate-800/30">
                                <span class="text-sm font-bold text-slate-900 dark:text-white">T-01</span>
                                <p class="text-[10px] text-slate-400">4 Seats</p>
                            </div>
                            <div class="relative flex-1 py-4">
                                <!-- Booking Marker: Checked In -->
                                <div class="absolute left-[120px] top-4 z-20 w-[240px] cursor-pointer rounded-lg border-l-4 border-primary bg-primary/10 p-2 shadow-sm transition hover:shadow-md">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-slate-900 dark:text-white">Thompson, Julia</span>
                                        <span class="flex items-center gap-1 text-[10px] font-bold text-primary">
                                            <span class="material-symbols-outlined text-xs">check_circle</span> ARRIVED
                                        </span>
                                    </div>
                                    <p class="text-[10px] text-slate-500">Party of 4 • 12:00 - 14:00</p>
                                </div>
                            </div>
                        </div>
                        <!-- Table 02 Row -->
                        <div class="flex border-b border-slate-100 dark:border-slate-800">
                            <div class="w-24 shrink-0 border-r border-slate-100 bg-slate-50/50 p-4 text-center dark:border-slate-800 dark:bg-slate-800/30">
                                <span class="text-sm font-bold text-slate-900 dark:text-white">T-02</span>
                                <p class="text-[10px] text-slate-400">2 Seats</p>
                            </div>
                            <div class="relative flex-1 py-4">
                                <!-- Booking Marker: Upcoming -->
                                <div class="absolute left-[280px] top-4 z-20 w-[120px] cursor-pointer rounded-lg border-l-4 border-slate-300 bg-white p-2 shadow-sm transition hover:shadow-md dark:bg-slate-800">
                                    <div class="flex flex-col">
                                        <span class="text-xs font-bold text-slate-900 dark:text-white">Lee, Steve</span>
                                        <p class="text-[10px] text-slate-500">2p • 13:15</p>
                                    </div>
                                    <button class="mt-2 w-full rounded bg-primary py-1 text-[10px] font-bold text-background-dark">Check-in</button>
                                </div>
                            </div>
                        </div>
                        <!-- Table 03 Row -->
                        <div class="flex border-b border-slate-100 dark:border-slate-800">
                            <div class="w-24 shrink-0 border-r border-slate-100 bg-slate-50/50 p-4 text-center dark:border-slate-800 dark:bg-slate-800/30">
                                <span class="text-sm font-bold text-slate-900 dark:text-white">T-03</span>
                                <p class="text-[10px] text-slate-400">6 Seats</p>
                            </div>
                            <div class="relative flex-1 py-4">
                                <!-- Booking Marker: Late -->
                                <div class="absolute left-[360px] top-4 z-20 w-[180px] cursor-pointer rounded-lg border-l-4 border-red-400 bg-red-50 p-2 shadow-sm transition hover:shadow-md dark:bg-red-900/20">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-slate-900 dark:text-white">Rodriguez, M.</span>
                                        <span class="rounded bg-red-100 px-1 text-[9px] font-bold text-red-600 dark:bg-red-900/40">15 MIN LATE</span>
                                    </div>
                                    <p class="text-[10px] text-slate-500">6p • 14:00 - 15:30</p>
                                </div>
                            </div>
                        </div>
                        <!-- More Empty Rows -->
                        <div class="flex border-b border-slate-100 dark:border-slate-800 h-16">
                            <div class="w-24 shrink-0 border-r border-slate-100 bg-slate-50/50 p-4 text-center dark:border-slate-800 dark:bg-slate-800/30">
                                <span class="text-sm font-bold text-slate-900 dark:text-white">T-04</span>
                                <p class="text-[10px] text-slate-400">4 Seats</p>
                            </div>
                            <div class="flex-1"></div>
                        </div>
                        <div class="flex border-b border-slate-100 dark:border-slate-800 h-16">
                            <div class="w-24 shrink-0 border-r border-slate-100 bg-slate-50/50 p-4 text-center dark:border-slate-800 dark:bg-slate-800/30">
                                <span class="text-sm font-bold text-slate-900 dark:text-white">T-05</span>
                                <p class="text-[10px] text-slate-400">2 Seats</p>
                            </div>
                            <div class="flex-1"></div>
                        </div>
                    </div>
                    <!-- Current Time Indicator -->
                    <div class="absolute top-0 bottom-0 left-[210px] z-30 w-[2px] bg-primary">
                        <div class="absolute -left-[5px] top-0 h-3 w-3 rounded-full bg-primary ring-2 ring-white dark:ring-slate-900"></div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Notification Sidebar -->
        <aside class="flex w-80 flex-col border-l border-slate-200 bg-white dark:border-slate-800 dark:bg-background-dark/80 backdrop-blur-md">
            <div class="border-b border-slate-200 p-6 dark:border-slate-800">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-slate-900 dark:text-white">Recent Activity</h3>
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-primary text-[10px] font-bold text-background-dark">{{ $notifications->count() }}</span>
                </div>
            </div>
            <div class="flex-1 overflow-y-auto p-4">
                <div class="space-y-4">
                    @forelse ($notifications as $notification)
                        @php
                            $payload = $notification->payload ?? [];
                            $title = $notification->type === 'reservation_created' ? 'New Booking' : ucfirst(str_replace('_', ' ', $notification->type));
                            $subtitle = ($payload['guest_name'] ?? 'Guest') . ' - ' . ($payload['date'] ?? '') . ' ' . ($payload['time'] ?? '');
                            $timeAgo = $notification->created_at?->diffForHumans() ?? '';
                        @endphp
                        <div class="group relative rounded-xl border border-slate-100 bg-slate-50 p-4 transition hover:border-primary/50 dark:border-slate-800 dark:bg-slate-800/50">
                            <div class="flex gap-3">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-green-100 text-green-600 dark:bg-green-900/40">
                                    <span class="material-symbols-outlined text-lg">event_available</span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $title }}</p>
                                    <p class="text-xs text-slate-500">{{ $subtitle }}</p>
                                    <p class="mt-2 text-[10px] font-medium text-slate-400">{{ $timeAgo }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-200 bg-white p-6 text-center text-xs text-slate-500">
                            No notifications yet.
                        </div>
                    @endforelse
                </div>
            </div>
            <div class="border-t border-slate-200 p-4 dark:border-slate-800">
                <button class="w-full rounded-lg border border-slate-200 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-400 dark:hover:bg-slate-800">
                    View All Activity
                </button>
            </div>
        </aside>
    </main>
</x-app-layout>
