<x-app-layout>
        <div class="relative flex h-auto min-h-screen w-full flex-col bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 group/design-root overflow-x-hidden">
            <div class="layout-container flex h-full grow flex-col">
                <!-- Header / Navigation -->
                <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-primary/10 px-10 py-3 bg-white dark:bg-background-dark">
                    <div class="flex items-center gap-8">
                        <div class="flex items-center gap-4 text-primary">
                            <div class="size-6">
                                <svg fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                    <path clip-rule="evenodd" d="M12.0799 24L4 19.2479L9.95537 8.75216L18.04 13.4961L18.0446 4H29.9554L29.96 13.4961L38.0446 8.75216L44 19.2479L35.92 24L44 28.7521L38.0446 39.2479L29.96 34.5039L29.9554 44H18.0446L18.04 34.5039L9.95537 39.2479L4 28.7521L12.0799 24Z" fill="currentColor" fill-rule="evenodd"></path>
                                </svg>
                            </div>
                            <h2 class="text-slate-900 dark:text-white text-lg font-bold leading-tight tracking-[-0.015em]">BookMyTable</h2>
                        </div>
                        <nav class="flex items-center gap-9">
                            <a class="text-slate-600 dark:text-slate-300 text-sm font-medium leading-normal hover:text-primary transition-colors" href="{{ url('/') }}">Home</a>
                            <a class="text-slate-600 dark:text-slate-300 text-sm font-medium leading-normal hover:text-primary transition-colors" href="{{ route('show.restaurants') }}">Explore</a>
                            <a class="text-primary text-sm font-bold leading-normal" href="{{ route('client.reservations') }}">My Reservations</a>
                            <a class="text-slate-600 dark:text-slate-300 text-sm font-medium leading-normal hover:text-primary transition-colors" href="{{ route('client.profile') }}">Profile</a>
                        </nav>
                    </div>
                    <div class="flex flex-1 justify-end gap-8">
                        <label class="flex flex-col min-w-40 !h-10 max-w-64">
                            <div class="flex w-full flex-1 items-stretch rounded-lg h-full overflow-hidden border border-slate-200 dark:border-slate-700">
                                <div class="text-slate-400 flex bg-white dark:bg-slate-800 items-center justify-center pl-4">
                                    <span class="material-symbols-outlined">search</span>
                                </div>
                                <input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden text-slate-900 dark:text-white focus:outline-0 focus:ring-0 border-none bg-white dark:bg-slate-800 h-full placeholder:text-slate-400 px-4 pl-2 text-base font-normal leading-normal" placeholder="Search reservations" value="" />
                            </div>
                        </label>
                        <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10 border-2 border-primary/20" data-alt="Client profile avatar" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDYR3L9Lf3UIJ6m81qoam5pfSfGEgf2lMfPChJp2J_rOzyDvrsxNG4iNWRXQ_Um4iUEqvmds9S4jsfHn-fXp2qxkhZY1N8eY5DrMyE4wNlzs09zjOs8qfHkp7WaBOHNg3Fh67SMKa7ADEQBblL3eQBOtUZ6BA53xZBvRrjz-e_3ic5XkuqmD4lf1SQZ94SMe6dP_S4rHu4ND60FEMvh_enzKVPgC3FLEtTkubJEM-vUOJjRANWjoxuDtzpDrZp2lJBVlI0ow_-EDGHa");'></div>
                    </div>
                </header>
                <div class="flex flex-1 px-10 py-8 gap-8">
                    <!-- Sidebar Navigation -->
                    <aside class="flex w-64 flex-col gap-4 shrink-0">
                        <div class="flex flex-col">
                            <h1 class="text-slate-900 dark:text-white text-base font-bold leading-normal">Client Dashboard</h1>
                            <p class="text-slate-500 dark:text-slate-400 text-sm font-normal leading-normal">Manage your dining history</p>
                        </div>
                        <nav class="flex flex-col gap-2 mt-4">
                            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-primary/5 transition-all" href="{{ route('client.profile') }}">
                                <span class="material-symbols-outlined">grid_view</span>
                                <p class="text-sm font-medium">Dashboard</p>
                            </a>
                            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary/10 text-primary transition-all" href="{{ route('client.reservations') }}">
                                <span class="material-symbols-outlined">calendar_month</span>
                                <p class="text-sm font-bold">My Reservations</p>
                            </a>
                            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-primary/5 transition-all" href="#">
                                <span class="material-symbols-outlined">favorite</span>
                                <p class="text-sm font-medium">Favorites</p>
                            </a>
                            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-primary/5 transition-all" href="{{ route('client.reservations') }}">
                                <span class="material-symbols-outlined">payments</span>
                                <p class="text-sm font-medium">Payment History</p>
                            </a>
                            <div class="h-px bg-slate-200 dark:bg-slate-800 my-2"></div>
                            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-primary/5 transition-all" href="#">
                                <span class="material-symbols-outlined">settings</span>
                                <p class="text-sm font-medium">Settings</p>
                            </a>
                        </nav>
                    </aside>
                    <!-- Main Content Area -->
                    <main class="flex-1 flex flex-col gap-6">
                        @if (session('success'))
                            <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                                {{ session('success') }}
                            </div>
                        @endif
                        <!-- Breadcrumbs & Header -->
                        <div class="flex flex-col gap-4">
                            <div class="flex items-center gap-2 text-slate-500 text-sm">
                                <a class="hover:text-primary" href="{{ url('/') }}">Home</a>
                                <span class="material-symbols-outlined text-xs">chevron_right</span>
                                <span class="text-slate-900 dark:text-white font-medium">My Reservations</span>
                            </div>
                            <div class="flex justify-between items-end">
                                <div class="flex flex-col gap-1">
                                    <h2 class="text-slate-900 dark:text-white text-3xl font-black leading-tight tracking-[-0.033em]">My Reservations</h2>
                                    <p class="text-slate-500 dark:text-slate-400 text-base font-normal">You have 3 upcoming bookings for this month.</p>
                                </div>
                                <a class="flex items-center gap-2 rounded-lg bg-primary px-6 py-2.5 text-white text-sm font-bold shadow-lg shadow-primary/20 hover:brightness-110 transition-all" href="{{ route('show.restaurants') }}">
                                    <span class="material-symbols-outlined text-lg">add</span>
                                    <span>Book a New Table</span>
                                </a>
                            </div>
                        </div>
                        <!-- Filters -->
                        <div class="flex items-center justify-between gap-3 bg-white dark:bg-background-dark p-1 rounded-xl border border-slate-200 dark:border-slate-800">
                            <div class="flex gap-1">
                                <button class="px-5 py-2 rounded-lg bg-primary text-white text-sm font-bold">All</button>
                                <button class="px-5 py-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm font-medium transition-all">Upcoming</button>
                                <button class="px-5 py-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm font-medium transition-all">Past</button>
                                <button class="px-5 py-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm font-medium transition-all">Cancelled</button>
                            </div>
                            <div class="flex items-center gap-2 pr-4">
                                <span class="text-slate-400 text-xs font-bold uppercase tracking-wider">Sort by:</span>
                                <select class="border-none bg-transparent text-sm font-medium text-slate-900 dark:text-white focus:ring-0 cursor-pointer">
                                    <option>Newest First</option>
                                    <option>Oldest First</option>
                                </select>
                            </div>
                        </div>
                        <!-- Reservation Cards Grid -->
                        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                            @forelse ($reservations as $reservation)
                                @php
                                    $status = $reservation->status ?? 'pending';
                                    $statusStyles = [
                                        'confirmed' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'dot' => 'bg-green-500'],
                                        'pending' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'dot' => 'bg-amber-500'],
                                        'cancelled' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'dot' => 'bg-red-500'],
                                    ];
                                    $style = $statusStyles[$status] ?? $statusStyles['pending'];
                                    $image = $reservation->restaurant->photos->first()
                                        ? asset($reservation->restaurant->photos->first()->url)
                                        : 'https://i.pinimg.com/1200x/81/21/30/812130b173f9dc492872ec5a6fce4889.jpg';
                                @endphp
                                <div class="flex bg-white dark:bg-slate-900 rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 hover:shadow-xl hover:shadow-primary/5 transition-all group {{ $status === 'cancelled' ? 'opacity-75 grayscale hover:grayscale-0 hover:opacity-100' : '' }}">
                                    <div class="w-40 h-full overflow-hidden shrink-0 relative">
                                        <div class="absolute inset-0 bg-cover bg-center group-hover:scale-105 transition-transform duration-500" style="background-image: url('{{ $image }}');"></div>
                                    </div>
                                    <div class="flex-1 p-5 flex flex-col justify-between">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $reservation->restaurant->name }}</h3>
                                                <p class="text-slate-500 text-sm">{{ $reservation->restaurant->city }}, {{ $reservation->restaurant->address }}</p>
                                            </div>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $style['bg'] }} {{ $style['text'] }}">
                                                <span class="size-1.5 rounded-full {{ $style['dot'] }} mr-1.5"></span>
                                                {{ ucfirst($status) }}
                                            </span>
                                        </div>
                                        <div class="mt-4 grid grid-cols-3 gap-4 border-y border-slate-100 dark:border-slate-800 py-3">
                                            <div class="flex flex-col">
                                                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Date</span>
                                                <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('M d, Y') }}</span>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Time</span>
                                                <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }}</span>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Guests</span>
                                                <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $reservation->nb_personnes }} People</span>
                                            </div>
                                        </div>
                                        <div class="mt-4 flex items-center justify-between">
                                            <a href="{{ route('show.restaurant', $reservation->restaurant->id) }}" class="text-primary text-sm font-bold hover:underline flex items-center gap-1">
                                                View Details <span class="material-symbols-outlined text-sm">arrow_outward</span>
                                            </a>
                                            <button class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                                                <span class="material-symbols-outlined">more_vert</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full rounded-xl border border-dashed border-slate-200 bg-white p-8 text-center text-slate-500">
                                    No reservations yet. Start by booking a table.
                                </div>
                            @endforelse
                        </div>
                        <!-- Footer / Help Section -->
                        <div class="mt-8 p-6 bg-primary/5 rounded-xl border border-primary/10 flex flex-col md:flex-row justify-between items-center gap-4">
                            <div class="flex items-center gap-4">
                                <div class="size-10 rounded-full bg-primary/20 flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined">help_outline</span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">Need to modify a reservation?</p>
                                    <p class="text-xs text-slate-500">Changes can be made up to 24 hours before your booking time.</p>
                                </div>
                            </div>
                            <a class="text-sm font-bold text-primary hover:text-primary/80 transition-colors" href="#">Contact Support</a>
                        </div>
                    </main>
                </div>
            </div>
        </div>
</x-app-layout>
