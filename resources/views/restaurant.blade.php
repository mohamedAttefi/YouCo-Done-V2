<x-app-layout>
    <main class="max-w-[1200px] mx-auto px-4 md:px-10 lg:px-40 py-6">
        <!-- Breadcrumbs -->
        <nav class="flex flex-wrap gap-2 mb-4">
            <a class="text-[#4c739a] dark:text-slate-400 text-sm font-medium leading-normal hover:text-primary" href="#">Home</a>
            <span class="text-[#4c739a] dark:text-slate-400 text-sm font-medium leading-normal">/</span>
            <a class="text-[#4c739a] dark:text-slate-400 text-sm font-medium leading-normal" href="#">Explore</a>
            <span class="text-[#4c739a] dark:text-slate-400 text-sm font-medium leading-normal">/</span>
            <span class="text-[#0d141b] dark:text-white text-sm font-medium leading-normal">{{ $restaurant->name }}</span>
        </nav>
        <!-- Image Gallery Grid -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-8">
            <div class="md:col-span-2 h-[400px]">
                <div
                    class="w-full h-full bg-center bg-no-repeat bg-cover rounded-lg"
                    data-alt="Interior view of a cozy French bistro"
                    style="background-image: url('{{ $restaurant->photos->isNotEmpty() ? asset($restaurant->photos->first()->url) : 'https://i.pinimg.com/1200x/81/21/30/812130b173f9dc492872ec5a6fce4889.jpg' }}');"></div>
            </div>
            <div class="flex flex-col gap-3 h-[400px]">
                <div
                    class="flex-1 bg-center bg-no-repeat bg-cover rounded-lg relative group cursor-pointer"
                    data-alt="Selection of French desserts"
                    style="background-image: url('{{ $restaurant->photos->count() > 1 ? asset($restaurant->photos[1]->url) : 'https://i.pinimg.com/1200x/81/21/30/812130b173f9dc492872ec5a6fce4889.jpg' }}');">
                </div>
                <div
                    class="flex-1 bg-center bg-no-repeat bg-cover rounded-lg relative group cursor-pointer"
                    data-alt="Selection of French desserts"
                    style="background-image: url('{{ $restaurant->photos->count() > 2 ? asset($restaurant->photos[2]->url) : 'https://i.pinimg.com/1200x/81/21/30/812130b173f9dc492872ec5a6fce4889.jpg' }}');">
                </div>
            </div>
            </div>
        </section>
        <div class="flex flex-col lg:flex-row gap-10">
            <div class="flex-1 min-w-0">
                <!-- Page Heading -->
                <div class="flex flex-wrap justify-between items-start gap-3 mb-6">
                    <div class="flex flex-col gap-2">
                        <h1 class="text-[#0d141b] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">{{ $restaurant->name }}</h1>
                        <p class="text-[#4c739a] dark:text-slate-400 text-lg font-normal leading-normal">{{ $restaurant->city }} • {{ $restaurant->address }}</p>
                        <div class="flex items-center gap-2 mt-1">
                            <button class="flex items-center justify-center rounded-lg h-10 px-4 bg-[#e7edf3] dark:bg-slate-800 text-[#0d141b] dark:text-white text-sm font-bold leading-normal hover:bg-[#d0dbe7] transition-colors">
                                <span class="material-symbols-outlined text-lg mr-2">favorite</span>
                                Save
                            </button>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-[#0d141b] dark:text-white text-2xl font-bold mb-6">Main Courses</h3>
                    <div class="grid grid-cols-1 gap-6">

                        @forelse($menuItems as $Item)
                        <div class="flex flex-col gap-1 pb-4 border-b border-dashed border-slate-300 dark:border-slate-700">
                            <div class="flex justify-between font-bold text-lg">
                                <span class="dark:text-white">{{ $Item->title }}</span>
                                <span class="text-primary">${{ $Item->price }}</span>
                            </div>
                            <p class="text-[#4c739a] dark:text-slate-400">{{ $Item->description }}</p>
                        </div>
                        @empty
                        <div class="flex flex-col items-center justify-center gap-3 py-10 text-center border border-dashed border-slate-300 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-800/40">
                            <span class="material-symbols-outlined text-4xl text-slate-400">restaurant_menu</span>
                            <p class="text-slate-600 dark:text-slate-300 font-semibold">
                                No menu items yet
                            </p>
                        </div>
                        @endforelse
                    </div>
                </div>


            </div>

            <div class="bg-white dark:bg-slate-800/50 w-[50%] h-fit rounded-xl p-8 mb-12">
                <div>
                    <h3 class="text-[#0d141b] dark:text-white text-2xl font-bold mb-6">Opening Hours</h3>
                    <div class="grid grid-cols-1 gap-6">
                        <div class="flex flex-col gap-1 pb-4 border-b border-dashed border-slate-300 dark:border-slate-700">
                            <div class="flex justify-between font-bold text-lg">
                                <span class="dark:text-white">Open at:</span>
                                <span class="text-primary">{{ (new DateTime($restaurant->opening_time))->format('H:i')." AM" }}</span>
                            </div>
                            <div class="flex justify-between font-bold text-lg">
                                <span class="dark:text-white">Close at:</span>
                                <span class="text-primary">{{ (new DateTime($restaurant->closing_time))->format('H:i')." PM" }}</span>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('reservation.create', $restaurant->id) }}" class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-4 rounded-lg transition-all shadow-lg shadow-primary/20 mt-4">
                        Reserve a Table
                    </a>
                </div>
            </div>
        </div>
    </main>
</x-app-layout>
