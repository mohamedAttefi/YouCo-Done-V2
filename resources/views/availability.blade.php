<x-app-layout>
        <div class="relative flex h-auto min-h-screen w-full flex-col overflow-x-hidden bg-background-light dark:bg-background-dark text-[#0d0d1b] dark:text-[#f8f8fc]">
            <div class="layout-container flex h-full grow flex-col">
                <!-- Header Section -->
                <div class="px-6 lg:px-20 flex flex-1 justify-center py-5">
                    <div class="layout-content-container flex flex-col max-w-[1280px] flex-1">
                        <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-[#e7e7f3] dark:border-[#2a2a4a] px-4 py-3">
                            <div class="flex items-center gap-8">
                                <div class="flex items-center gap-4 text-[#0d0d1b] dark:text-[#f8f8fc]">
                                    <div class="size-6 text-primary">
                                        <svg fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                            <path clip-rule="evenodd" d="M12.0799 24L4 19.2479L9.95537 8.75216L18.04 13.4961L18.0446 4H29.9554L29.96 13.4961L38.0446 8.75216L44 19.2479L35.92 24L44 28.7521L38.0446 39.2479L29.96 34.5039L29.9554 44H18.0446L18.04 34.5039L9.95537 39.2479L4 28.7521L12.0799 24Z" fill="currentColor" fill-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <h2 class="text-lg font-bold leading-tight tracking-[-0.015em]">BookMyTable</h2>
                                </div>
                                <nav class="hidden md:flex items-center gap-9">
                                    <a class="text-sm font-medium leading-normal hover:text-primary transition-colors" href="{{ route('restaurateur.dashboard') }}">Dashboard</a>
                                    <a class="text-sm font-medium leading-normal hover:text-primary transition-colors" href="{{ route('restaurateur.bookings') }}">Bookings</a>
                                    <a class="text-sm font-bold leading-normal text-primary" href="{{ route('restaurateur.availability') }}">Availability</a>
                                    <a class="text-sm font-medium leading-normal hover:text-primary transition-colors" href="#">Menu</a>
                                    <a class="text-sm font-medium leading-normal hover:text-primary transition-colors" href="#">Settings</a>
                                </nav>
                            </div>
                            <div class="flex flex-1 justify-end gap-6 items-center">
                                <label class="flex flex-col min-w-40 !h-10 max-w-64">
                                    <div class="flex w-full flex-1 items-stretch rounded-lg h-full overflow-hidden bg-[#e7e7f3] dark:bg-[#1e1e3a]">
                                        <div class="text-[#4c4c9a] flex items-center justify-center pl-4">
                                            <span class="material-symbols-outlined">search</span>
                                        </div>
                                        <input class="form-input flex w-full min-w-0 flex-1 border-none bg-transparent focus:ring-0 h-full placeholder:text-[#4c4c9a] px-4 pl-2 text-base font-normal leading-normal" placeholder="Search shifts..." />
                                    </div>
                                </label>
                                <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10 border-2 border-primary/20" data-alt="User profile avatar photo" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuARNt0UfqP7bR2RIdQ4XQHIDMruyFuisWFzupB7bTrWZ7jugnqZrTbxwhNx-Ae6eAVmcQQfN3WnDbkR9TyPy8tL9lsWuUw8ZJjYRdU_IRQQVUth4nrTFyTiOFgvvKrrpzXd98yx7HIW63dPfPYQsFtUYlz5QGDspF402E0wm2funWY3H_l_KFEW3Bt_eljswbImQlAR4P1j1KTxeyFeAVoB7x6mPfdJNx5FveORCsgtgodjaNU_vwzOkT5vJ7SsrnY1V_TyRJRNBy8Z");'></div>
                            </div>
                        </header>
                        <!-- Breadcrumbs & Title -->
                        <div class="flex flex-wrap gap-2 px-4 py-4">
                            <a class="text-[#4c4c9a] text-sm font-medium" href="#">Version 2</a>
                            <span class="text-[#4c4c9a] text-sm font-medium">/</span>
                            <span class="text-[#0d0d1b] dark:text-[#f8f8fc] text-sm font-medium">Settings</span>
                            <span class="text-[#4c4c9a] text-sm font-medium">/</span>
                            <span class="text-[#0d0d1b] dark:text-[#f8f8fc] text-sm font-medium">Availability</span>
                        </div>
                        <div class="flex flex-wrap justify-between items-end gap-3 px-4 pb-6">
                            <div class="flex flex-col gap-2">
                                <h1 class="text-[#0d0d1b] dark:text-[#f8f8fc] text-4xl font-black leading-tight tracking-[-0.033em]">Availability &amp; Capacity Manager</h1>
                                <p class="text-[#4c4c9a] text-base font-normal">Manage your weekly shifts and maximum guest limits for the online booking engine.</p>
                            </div>
                            <div class="flex gap-3">
                                <button class="flex min-w-[84px] cursor-pointer items-center justify-center rounded-lg h-11 px-6 bg-[#e7e7f3] dark:bg-[#1e1e3a] text-[#0d0d1b] dark:text-[#f8f8fc] text-sm font-bold border border-primary/10">
                                    <span class="material-symbols-outlined mr-2 text-lg">history</span>
                                    <span>Draft History</span>
                                </button>
                                <button class="flex min-w-[84px] cursor-pointer items-center justify-center rounded-lg h-11 px-8 bg-primary text-white text-sm font-bold shadow-lg shadow-primary/30">
                                    <span class="truncate">Publish Changes</span>
                                </button>
                            </div>
                        </div>
                        <div class="px-4 pb-6">
                            <div class="bg-white dark:bg-[#16162d] rounded-xl border border-[#e7e7f3] dark:border-[#2a2a4a] p-6 shadow-sm">
                                <div class="flex flex-wrap items-center justify-between gap-4">
                                    <div>
                                        <h3 class="text-lg font-bold">Availability Management</h3>
                                        <p class="text-xs text-[#4c4c9a]">Manage hours, closures, and full slots for your restaurant.</p>
                                    </div>
                                    <form method="GET" action="{{ route('restaurateur.availability') }}" class="flex items-center gap-2">
                                        <select name="restaurant_id" class="rounded-lg border border-[#e7e7f3] dark:border-[#2a2a4a] bg-white dark:bg-[#1e1e3a] p-2 text-sm">
                                            @foreach ($restaurants as $item)
                                                <option value="{{ $item->id }}" {{ $restaurant && $restaurant->id === $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                        <button class="rounded-lg bg-primary px-4 py-2 text-xs font-bold text-white">Load</button>
                                    </form>
                                </div>
                                @if (!$restaurant)
                                    <div class="mt-4 rounded-lg border border-dashed border-slate-200 p-4 text-sm text-slate-500">
                                        No restaurant available. Add a restaurant to manage availability.
                                    </div>
                                @else
                                    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
                                        <form method="POST" action="{{ route('restaurateur.availability.hours.store') }}" class="space-y-4">
                                            @csrf
                                            <input type="hidden" name="restaurant_id" value="{{ $restaurant->id }}" />
                                            <h4 class="text-sm font-bold uppercase tracking-wider text-[#4c4c9a]">Add Weekly Hours</h4>
                                            <div class="grid grid-cols-2 gap-3">
                                                <div>
                                                    <label class="text-xs font-semibold text-[#4c4c9a]">Day</label>
                                                    <select name="day_of_week" class="w-full rounded-lg border border-[#e7e7f3] dark:border-[#2a2a4a] p-2 text-sm">
                                                        <option value="0">Sunday</option>
                                                        <option value="1">Monday</option>
                                                        <option value="2">Tuesday</option>
                                                        <option value="3">Wednesday</option>
                                                        <option value="4">Thursday</option>
                                                        <option value="5">Friday</option>
                                                        <option value="6">Saturday</option>
                                                    </select>
                                                </div>
                                                <div class="flex items-end gap-2">
                                                    <label class="flex items-center gap-2 text-xs text-[#4c4c9a]">
                                                        <input type="checkbox" name="is_closed" value="1" class="rounded" /> Closed
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-3">
                                                <div>
                                                    <label class="text-xs font-semibold text-[#4c4c9a]">Start</label>
                                                    <input type="time" name="start_time" class="w-full rounded-lg border border-[#e7e7f3] dark:border-[#2a2a4a] p-2 text-sm" />
                                                </div>
                                                <div>
                                                    <label class="text-xs font-semibold text-[#4c4c9a]">End</label>
                                                    <input type="time" name="end_time" class="w-full rounded-lg border border-[#e7e7f3] dark:border-[#2a2a4a] p-2 text-sm" />
                                                </div>
                                            </div>
                                            <button class="rounded-lg bg-primary px-4 py-2 text-xs font-bold text-white">Save Hours</button>
                                        </form>
                                        <form method="POST" action="{{ route('restaurateur.availability.closures.store') }}" class="space-y-4">
                                            @csrf
                                            <input type="hidden" name="restaurant_id" value="{{ $restaurant->id }}" />
                                            <h4 class="text-sm font-bold uppercase tracking-wider text-[#4c4c9a]">Add Closure</h4>
                                            <div class="grid grid-cols-2 gap-3">
                                                <div>
                                                    <label class="text-xs font-semibold text-[#4c4c9a]">Date</label>
                                                    <input type="date" name="date" class="w-full rounded-lg border border-[#e7e7f3] dark:border-[#2a2a4a] p-2 text-sm" />
                                                </div>
                                                <div class="flex items-end gap-2">
                                                    <label class="flex items-center gap-2 text-xs text-[#4c4c9a]">
                                                        <input type="checkbox" name="is_full_day" value="1" class="rounded" /> Full day
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-3">
                                                <div>
                                                    <label class="text-xs font-semibold text-[#4c4c9a]">Start</label>
                                                    <input type="time" name="start_time" class="w-full rounded-lg border border-[#e7e7f3] dark:border-[#2a2a4a] p-2 text-sm" />
                                                </div>
                                                <div>
                                                    <label class="text-xs font-semibold text-[#4c4c9a]">End</label>
                                                    <input type="time" name="end_time" class="w-full rounded-lg border border-[#e7e7f3] dark:border-[#2a2a4a] p-2 text-sm" />
                                                </div>
                                            </div>
                                            <div>
                                                <label class="text-xs font-semibold text-[#4c4c9a]">Reason</label>
                                                <input type="text" name="reason" class="w-full rounded-lg border border-[#e7e7f3] dark:border-[#2a2a4a] p-2 text-sm" placeholder="Holiday, private event, etc." />
                                            </div>
                                            <button class="rounded-lg bg-primary px-4 py-2 text-xs font-bold text-white">Save Closure</button>
                                        </form>
                                    </div>
                                    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
                                        <div class="rounded-xl border border-[#e7e7f3] dark:border-[#2a2a4a]">
                                            <div class="border-b border-[#e7e7f3] dark:border-[#2a2a4a] p-4">
                                                <h4 class="text-sm font-bold">Weekly Hours</h4>
                                            </div>
                                            <div class="divide-y divide-[#e7e7f3] dark:divide-[#2a2a4a]">
                                                @php
                                                    $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                                                @endphp
                                                @forelse ($hours as $hour)
                                                    <div class="flex items-center justify-between p-3 text-xs">
                                                        <span>{{ $dayNames[$hour->day_of_week] ?? 'Day ' . $hour->day_of_week }}</span>
                                                        <span>{{ $hour->is_closed ? 'Closed' : $hour->start_time . ' - ' . $hour->end_time }}</span>
                                                    </div>
                                                @empty
                                                    <div class="p-3 text-xs text-slate-500">No hours configured.</div>
                                                @endforelse
                                            </div>
                                        </div>
                                        <div class="rounded-xl border border-[#e7e7f3] dark:border-[#2a2a4a]">
                                            <div class="border-b border-[#e7e7f3] dark:border-[#2a2a4a] p-4">
                                                <h4 class="text-sm font-bold">Closures</h4>
                                            </div>
                                            <div class="divide-y divide-[#e7e7f3] dark:divide-[#2a2a4a]">
                                                @forelse ($closures as $closure)
                                                    <div class="flex items-center justify-between p-3 text-xs">
                                                        <span>{{ \Carbon\Carbon::parse($closure->date)->format('M d, Y') }}</span>
                                                        <span>{{ $closure->is_full_day ? 'Full Day' : $closure->start_time . ' - ' . $closure->end_time }}</span>
                                                    </div>
                                                @empty
                                                    <div class="p-3 text-xs text-slate-500">No closures configured.</div>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
<!-- Actions & Builder Controls -->
                        <div class="bg-white dark:bg-[#16162d] rounded-xl border border-[#e7e7f3] dark:border-[#2a2a4a] p-1 mb-8 shadow-sm">
                            <div class="flex flex-wrap justify-between items-center p-4 gap-4">
                                <div class="flex items-center gap-3">
                                    <h3 class="text-lg font-bold">Weekly Schedule Builder</h3>
                                    <div class="bg-primary/10 text-primary px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Live View</div>
                                </div>
                                <div class="flex flex-wrap gap-3">
                                    <button class="flex items-center justify-center rounded-lg h-10 px-4 bg-primary/10 text-primary text-sm font-bold hover:bg-primary/20 transition-all">
                                        <span class="material-symbols-outlined mr-2 text-lg">auto_awesome_motion</span>
                                        <span class="truncate">Apply Template</span>
                                    </button>
                                    <button class="flex items-center justify-center rounded-lg h-10 px-4 bg-primary/10 text-primary text-sm font-bold hover:bg-primary/20 transition-all">
                                        <span class="material-symbols-outlined mr-2 text-lg">content_copy</span>
                                        <span class="truncate">Copy Monday to Weekdays</span>
                                    </button>
                                    <button class="flex items-center justify-center rounded-lg h-10 px-5 bg-primary text-white text-sm font-bold hover:shadow-md transition-all">
                                        <span class="material-symbols-outlined mr-2 text-lg">add_circle</span>
                                        <span class="truncate">Add New Shift</span>
                                    </button>
                                </div>
                            </div>
                            <!-- Weekly Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-7 border-t border-[#e7e7f3] dark:border-[#2a2a4a] overflow-x-auto min-w-[800px]">
                                <!-- Day Column: Monday -->
                                <div class="flex flex-col border-r border-[#e7e7f3] dark:border-[#2a2a4a] min-h-[400px]">
                                    <div class="p-3 text-center border-b border-[#e7e7f3] dark:border-[#2a2a4a] bg-background-light dark:bg-background-dark/50">
                                        <p class="font-bold text-sm">MON</p>
                                        <p class="text-[10px] text-[#4c4c9a]">3 Shifts Active</p>
                                    </div>
                                    <div class="p-2 space-y-2 grow">
                                        <!-- Shift Card -->
                                        <div class="bg-primary/5 border-l-4 border-primary p-3 rounded-lg cursor-pointer hover:bg-primary/10 transition-colors group">
                                            <div class="flex justify-between items-start mb-1">
                                                <span class="text-xs font-bold text-primary uppercase">Breakfast</span>
                                                <span class="material-symbols-outlined text-xs text-[#4c4c9a] opacity-0 group-hover:opacity-100 transition-opacity">edit</span>
                                            </div>
                                            <p class="text-xs font-medium">07:00 - 10:30</p>
                                            <div class="mt-2 flex items-center justify-between">
                                                <span class="text-[10px] bg-primary/10 text-primary px-1.5 py-0.5 rounded">Cap: 40</span>
                                            </div>
                                        </div>
                                        <div class="bg-primary/5 border-l-4 border-primary p-3 rounded-lg cursor-pointer hover:bg-primary/10 transition-colors group">
                                            <div class="flex justify-between items-start mb-1">
                                                <span class="text-xs font-bold text-primary uppercase">Lunch</span>
                                                <span class="material-symbols-outlined text-xs text-[#4c4c9a] opacity-0 group-hover:opacity-100 transition-opacity">edit</span>
                                            </div>
                                            <p class="text-xs font-medium">12:00 - 15:00</p>
                                            <div class="mt-2 flex items-center justify-between">
                                                <span class="text-[10px] bg-primary/10 text-primary px-1.5 py-0.5 rounded">Cap: 60</span>
                                            </div>
                                        </div>
                                        <div class="bg-primary/5 border-l-4 border-primary p-3 rounded-lg cursor-pointer hover:bg-primary/10 transition-colors group">
                                            <div class="flex justify-between items-start mb-1">
                                                <span class="text-xs font-bold text-primary uppercase">Dinner</span>
                                                <span class="material-symbols-outlined text-xs text-[#4c4c9a] opacity-0 group-hover:opacity-100 transition-opacity">edit</span>
                                            </div>
                                            <p class="text-xs font-medium">18:00 - 23:00</p>
                                            <div class="mt-2 flex items-center justify-between">
                                                <span class="text-[10px] bg-primary/10 text-primary px-1.5 py-0.5 rounded">Cap: 80</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Day Column: Tuesday -->
                                <div class="flex flex-col border-r border-[#e7e7f3] dark:border-[#2a2a4a]">
                                    <div class="p-3 text-center border-b border-[#e7e7f3] dark:border-[#2a2a4a] bg-background-light dark:bg-background-dark/50">
                                        <p class="font-bold text-sm">TUE</p>
                                        <p class="text-[10px] text-[#4c4c9a]">3 Shifts Active</p>
                                    </div>
                                    <div class="p-2 space-y-2 grow">
                                        <!-- Identical to MON for visual sample -->
                                        <div class="bg-primary/5 border-l-4 border-primary p-3 rounded-lg cursor-pointer hover:bg-primary/10 transition-colors group opacity-70">
                                            <p class="text-xs font-bold text-primary uppercase mb-1">Breakfast</p>
                                            <p class="text-xs font-medium">07:00 - 10:30</p>
                                            <span class="inline-block mt-2 text-[10px] bg-primary/10 text-primary px-1.5 py-0.5 rounded">Cap: 40</span>
                                        </div>
                                        <div class="bg-primary/5 border-l-4 border-primary p-3 rounded-lg cursor-pointer hover:bg-primary/10 transition-colors group">
                                            <p class="text-xs font-bold text-primary uppercase mb-1">Lunch</p>
                                            <p class="text-xs font-medium">12:00 - 15:00</p>
                                            <span class="inline-block mt-2 text-[10px] bg-primary/10 text-primary px-1.5 py-0.5 rounded">Cap: 60</span>
                                        </div>
                                        <div class="bg-primary/5 border-l-4 border-primary p-3 rounded-lg cursor-pointer hover:bg-primary/10 transition-colors group">
                                            <p class="text-xs font-bold text-primary uppercase mb-1">Dinner</p>
                                            <p class="text-xs font-medium">18:00 - 23:00</p>
                                            <span class="inline-block mt-2 text-[10px] bg-primary/10 text-primary px-1.5 py-0.5 rounded">Cap: 80</span>
                                        </div>
                                    </div>
                                </div>
                                <!-- Day Column: Wednesday (Conflict Example) -->
                                <div class="flex flex-col border-r border-[#e7e7f3] dark:border-[#2a2a4a]">
                                    <div class="p-3 text-center border-b border-[#e7e7f3] dark:border-[#2a2a4a] bg-background-light dark:bg-background-dark/50">
                                        <p class="font-bold text-sm">WED</p>
                                        <p class="text-[10px] text-red-500 font-bold">CONFLICT DETECTED</p>
                                    </div>
                                    <div class="p-2 space-y-2 grow">
                                        <div class="bg-amber-50 dark:bg-amber-900/20 border-l-4 border-amber-500 p-3 rounded-lg cursor-pointer group">
                                            <div class="flex justify-between items-start mb-1">
                                                <span class="text-xs font-bold text-amber-600 uppercase">Lunch</span>
                                                <span class="material-symbols-outlined text-xs text-amber-600">warning</span>
                                            </div>
                                            <p class="text-xs font-medium">12:00 - 15:30</p>
                                            <span class="inline-block mt-2 text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded">Overlap</span>
                                        </div>
                                        <div class="bg-amber-50 dark:bg-amber-900/20 border-l-4 border-amber-500 p-3 rounded-lg cursor-pointer group">
                                            <div class="flex justify-between items-start mb-1">
                                                <span class="text-xs font-bold text-amber-600 uppercase">Matinee</span>
                                                <span class="material-symbols-outlined text-xs text-amber-600">warning</span>
                                            </div>
                                            <p class="text-xs font-medium">15:00 - 17:00</p>
                                            <span class="inline-block mt-2 text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded">Overlap</span>
                                        </div>
                                    </div>
                                </div>
                                <!-- Day Column: Thursday -->
                                <div class="flex flex-col border-r border-[#e7e7f3] dark:border-[#2a2a4a]">
                                    <div class="p-3 text-center border-b border-[#e7e7f3] dark:border-[#2a2a4a] bg-background-light dark:bg-background-dark/50">
                                        <p class="font-bold text-sm">THU</p>
                                        <p class="text-[10px] text-[#4c4c9a]">2 Shifts Active</p>
                                    </div>
                                    <div class="p-2 space-y-2 grow">
                                        <div class="bg-primary/5 border-l-4 border-primary p-3 rounded-lg cursor-pointer">
                                            <p class="text-xs font-bold text-primary uppercase mb-1">Lunch</p>
                                            <p class="text-xs font-medium">12:00 - 15:00</p>
                                            <span class="inline-block mt-2 text-[10px] bg-primary/10 text-primary px-1.5 py-0.5 rounded">Cap: 60</span>
                                        </div>
                                        <div class="bg-primary/5 border-l-4 border-primary p-3 rounded-lg cursor-pointer">
                                            <p class="text-xs font-bold text-primary uppercase mb-1">Dinner</p>
                                            <p class="text-xs font-medium">18:00 - 23:00</p>
                                            <span class="inline-block mt-2 text-[10px] bg-primary/10 text-primary px-1.5 py-0.5 rounded">Cap: 100</span>
                                        </div>
                                    </div>
                                </div>
                                <!-- Day Column: Friday -->
                                <div class="flex flex-col border-r border-[#e7e7f3] dark:border-[#2a2a4a]">
                                    <div class="p-3 text-center border-b border-[#e7e7f3] dark:border-[#2a2a4a] bg-background-light dark:bg-background-dark/50">
                                        <p class="font-bold text-sm">FRI</p>
                                        <p class="text-[10px] text-[#4c4c9a]">3 Shifts Active</p>
                                    </div>
                                    <div class="p-2 space-y-2 grow">
                                        <div class="bg-primary/5 border-l-4 border-primary p-3 rounded-lg cursor-pointer">
                                            <p class="text-xs font-bold text-primary uppercase mb-1">Lunch</p>
                                            <p class="text-xs font-medium">12:00 - 15:00</p>
                                            <span class="inline-block mt-2 text-[10px] bg-primary/10 text-primary px-1.5 py-0.5 rounded">Cap: 60</span>
                                        </div>
                                        <div class="bg-primary/5 border-l-4 border-primary p-3 rounded-lg cursor-pointer">
                                            <p class="text-xs font-bold text-primary uppercase mb-1">Happy Hour</p>
                                            <p class="text-xs font-medium">16:00 - 18:00</p>
                                            <span class="inline-block mt-2 text-[10px] bg-primary/10 text-primary px-1.5 py-0.5 rounded">Cap: 120</span>
                                        </div>
                                        <div class="bg-primary/5 border-l-4 border-primary p-3 rounded-lg cursor-pointer">
                                            <p class="text-xs font-bold text-primary uppercase mb-1">Dinner</p>
                                            <p class="text-xs font-medium">18:30 - 00:00</p>
                                            <span class="inline-block mt-2 text-[10px] bg-primary/10 text-primary px-1.5 py-0.5 rounded">Cap: 120</span>
                                        </div>
                                    </div>
                                </div>
                                <!-- Day Column: Sat (Empty State Sample) -->
                                <div class="flex flex-col border-r border-[#e7e7f3] dark:border-[#2a2a4a]">
                                    <div class="p-3 text-center border-b border-[#e7e7f3] dark:border-[#2a2a4a] bg-background-light dark:bg-background-dark/50">
                                        <p class="font-bold text-sm">SAT</p>
                                        <p class="text-[10px] text-red-400">CLOSED</p>
                                    </div>
                                    <div class="p-4 flex flex-col items-center justify-center h-full text-center space-y-3 opacity-40">
                                        <span class="material-symbols-outlined text-3xl">event_busy</span>
                                        <p class="text-[10px] font-medium leading-tight">No shifts scheduled</p>
                                        <button class="text-[10px] text-primary font-bold hover:underline">Add Shift</button>
                                    </div>
                                </div>
                                <!-- Day Column: Sunday -->
                                <div class="flex flex-col">
                                    <div class="p-3 text-center border-b border-[#e7e7f3] dark:border-[#2a2a4a] bg-background-light dark:bg-background-dark/50">
                                        <p class="font-bold text-sm">SUN</p>
                                        <p class="text-[10px] text-[#4c4c9a]">1 Shift Active</p>
                                    </div>
                                    <div class="p-2 space-y-2 grow">
                                        <div class="bg-primary/5 border-l-4 border-primary p-3 rounded-lg cursor-pointer">
                                            <p class="text-xs font-bold text-primary uppercase mb-1">Sunday Roast</p>
                                            <p class="text-xs font-medium">12:00 - 21:00</p>
                                            <span class="inline-block mt-2 text-[10px] bg-primary/10 text-primary px-1.5 py-0.5 rounded">Cap: 150</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- CRUD Table Section -->
                        <div class="mb-12">
                            <div class="flex justify-between items-center mb-4 px-4">
                                <h2 class="text-[#0d0d1b] dark:text-[#f8f8fc] text-[22px] font-bold leading-tight">Capacity Rules List</h2>
                                <div class="flex gap-2">
                                    <button class="p-2 text-[#4c4c9a] hover:bg-white dark:hover:bg-[#1e1e3a] rounded-lg transition-colors">
                                        <span class="material-symbols-outlined">filter_list</span>
                                    </button>
                                    <button class="p-2 text-[#4c4c9a] hover:bg-white dark:hover:bg-[#1e1e3a] rounded-lg transition-colors">
                                        <span class="material-symbols-outlined">download</span>
                                    </button>
                                </div>
                            </div>
                            <div class="bg-white dark:bg-[#16162d] rounded-xl border border-[#e7e7f3] dark:border-[#2a2a4a] overflow-hidden shadow-sm">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-background-light dark:bg-background-dark/50 border-b border-[#e7e7f3] dark:border-[#2a2a4a]">
                                            <th class="px-6 py-4 text-sm font-bold text-[#4c4c9a] uppercase tracking-wider">Day</th>
                                            <th class="px-6 py-4 text-sm font-bold text-[#4c4c9a] uppercase tracking-wider">Shift Name</th>
                                            <th class="px-6 py-4 text-sm font-bold text-[#4c4c9a] uppercase tracking-wider">Time Range</th>
                                            <th class="px-6 py-4 text-sm font-bold text-[#4c4c9a] uppercase tracking-wider">Capacity</th>
                                            <th class="px-6 py-4 text-sm font-bold text-[#4c4c9a] uppercase tracking-wider">Status</th>
                                            <th class="px-6 py-4 text-sm font-bold text-[#4c4c9a] uppercase tracking-wider text-right">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#e7e7f3] dark:divide-[#2a2a4a]">
                                        <tr class="hover:bg-primary/5 transition-colors group">
                                            <td class="px-6 py-4 text-sm font-medium">Monday</td>
                                            <td class="px-6 py-4 text-sm">Breakfast</td>
                                            <td class="px-6 py-4 text-sm">07:00 AM - 10:30 AM</td>
                                            <td class="px-6 py-4 text-sm">40 guests</td>
                                            <td class="px-6 py-4 text-sm">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">Active</span>
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                <div class="flex justify-end gap-2">
                                                    <button class="p-1.5 text-primary hover:bg-primary/10 rounded-lg transition-colors">
                                                        <span class="material-symbols-outlined text-xl">edit</span>
                                                    </button>
                                                    <button class="p-1.5 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                                                        <span class="material-symbols-outlined text-xl">delete</span>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="hover:bg-primary/5 transition-colors group">
                                            <td class="px-6 py-4 text-sm font-medium">Monday</td>
                                            <td class="px-6 py-4 text-sm">Lunch</td>
                                            <td class="px-6 py-4 text-sm">12:00 PM - 03:00 PM</td>
                                            <td class="px-6 py-4 text-sm">60 guests</td>
                                            <td class="px-6 py-4 text-sm">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">Active</span>
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                <div class="flex justify-end gap-2">
                                                    <button class="p-1.5 text-primary hover:bg-primary/10 rounded-lg transition-colors">
                                                        <span class="material-symbols-outlined text-xl">edit</span>
                                                    </button>
                                                    <button class="p-1.5 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                                                        <span class="material-symbols-outlined text-xl">delete</span>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="hover:bg-primary/5 transition-colors group border-2 border-transparent hover:border-primary/20">
                                            <td class="px-6 py-4 text-sm font-medium">Wednesday</td>
                                            <td class="px-6 py-4 text-sm">Matinee</td>
                                            <td class="px-6 py-4 text-sm text-red-500 font-bold">15:00 PM - 05:00 PM</td>
                                            <td class="px-6 py-4 text-sm">25 guests</td>
                                            <td class="px-6 py-4 text-sm">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">Conflict</span>
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                <div class="flex justify-end gap-2">
                                                    <button class="p-1.5 text-primary hover:bg-primary/10 rounded-lg transition-colors">
                                                        <span class="material-symbols-outlined text-xl">edit</span>
                                                    </button>
                                                    <button class="p-1.5 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                                                        <span class="material-symbols-outlined text-xl">delete</span>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="hover:bg-primary/5 transition-colors group">
                                            <td class="px-6 py-4 text-sm font-medium">Sunday</td>
                                            <td class="px-6 py-4 text-sm">Sunday Roast</td>
                                            <td class="px-6 py-4 text-sm">12:00 PM - 09:00 PM</td>
                                            <td class="px-6 py-4 text-sm">150 guests</td>
                                            <td class="px-6 py-4 text-sm">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">Active</span>
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                <div class="flex justify-end gap-2">
                                                    <button class="p-1.5 text-primary hover:bg-primary/10 rounded-lg transition-colors">
                                                        <span class="material-symbols-outlined text-xl">edit</span>
                                                    </button>
                                                    <button class="p-1.5 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                                                        <span class="material-symbols-outlined text-xl">delete</span>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="p-4 bg-background-light dark:bg-background-dark/50 flex justify-between items-center text-xs text-[#4c4c9a]">
                                    <p>Showing 12 capacity rules</p>
                                    <div class="flex gap-4">
                                        <button class="hover:text-primary disabled:opacity-50" disabled="">Previous</button>
                                        <button class="hover:text-primary font-bold">1</button>
                                        <button class="hover:text-primary">2</button>
                                        <button class="hover:text-primary">Next</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Shift Detail Side Drawer (UI Preview only) -->
                        <div class="fixed top-0 right-0 h-full w-96 bg-white dark:bg-[#101022] shadow-2xl border-l border-[#e7e7f3] dark:border-[#2a2a4a] z-50 transform translate-x-full transition-transform duration-300 pointer-events-none opacity-0">
                            <div class="p-6">
                                <div class="flex justify-between items-center mb-8">
                                    <h2 class="text-xl font-bold">Edit Shift</h2>
                                    <button class="p-2 hover:bg-background-light dark:hover:bg-background-dark rounded-full">
                                        <span class="material-symbols-outlined">close</span>
                                    </button>
                                </div>
                                <form class="space-y-6">
                                    <div class="space-y-2">
                                        <label class="text-sm font-bold uppercase tracking-tight text-[#4c4c9a]">Shift Name</label>
                                        <input class="w-full rounded-lg border-[#e7e7f3] dark:border-[#2a2a4a] dark:bg-[#1e1e3a] p-3 focus:ring-primary focus:border-primary" type="text" value="Dinner" />
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="space-y-2">
                                            <label class="text-sm font-bold uppercase tracking-tight text-[#4c4c9a]">Start Time</label>
                                            <input class="w-full rounded-lg border-[#e7e7f3] dark:border-[#2a2a4a] dark:bg-[#1e1e3a] p-3 focus:ring-primary focus:border-primary" type="time" value="18:00" />
                                        </div>
                                        <div class="space-y-2">
                                            <label class="text-sm font-bold uppercase tracking-tight text-[#4c4c9a]">End Time</label>
                                            <input class="w-full rounded-lg border-[#e7e7f3] dark:border-[#2a2a4a] dark:bg-[#1e1e3a] p-3 focus:ring-primary focus:border-primary" type="time" value="23:00" />
                                        </div>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-bold uppercase tracking-tight text-[#4c4c9a]">Max Capacity (Guests)</label>
                                        <div class="flex items-center gap-4">
                                            <input class="flex-1 rounded-lg border-[#e7e7f3] dark:border-[#2a2a4a] dark:bg-[#1e1e3a] p-3 focus:ring-primary focus:border-primary" type="number" value="80" />
                                            <span class="material-symbols-outlined text-primary">group</span>
                                        </div>
                                        <p class="text-[11px] text-[#4c4c9a]">Limits total simultaneous bookings across all table types.</p>
                                    </div>
                                    <div class="pt-6 flex gap-3 border-t border-[#e7e7f3] dark:border-[#2a2a4a]">
                                        <button class="flex-1 h-11 bg-primary text-white font-bold rounded-lg" type="button">Save Shift</button>
                                        <button class="px-6 h-11 bg-red-50 text-red-600 font-bold rounded-lg border border-red-100" type="button">Delete</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Sticky Bottom Conflict Warning (Conditional UI) -->
        <div class="fixed bottom-6 left-1/2 transform -translate-x-1/2 bg-amber-500 text-white px-6 py-3 rounded-full shadow-2xl flex items-center gap-3 border border-amber-400 z-40">
            <span class="material-symbols-outlined">warning</span>
            <span class="text-sm font-bold">Shift overlaps detected on Wednesday. Please resolve before publishing.</span>
            <button class="ml-4 text-xs bg-white text-amber-500 px-3 py-1 rounded-full font-black uppercase">Resolve</button>
        </div>
</x-app-layout>
