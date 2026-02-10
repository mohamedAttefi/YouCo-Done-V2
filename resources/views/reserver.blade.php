<x-app-layout>
    <main class="flex-1 px-4 md:px-40 py-8">
        <div class="max-w-[1200px] mx-auto">
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('reservation.store', $restaurant->id) }}" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                @csrf
                <input type="hidden" name="reservation_time" id="reservation_time" value="">
                <input type="hidden" name="nb_personnes" id="nb_personnes" value="2">
                <div class="lg:col-span-8 flex flex-col gap-8">
                    <div class="bg-white p-6 rounded-xl border border-slate-200">
                        <div class="flex items-center justify-between mb-4">
                            <h1 class="text-2xl font-bold text-slate-900">Reservation Details</h1>
                            <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Step 1 of 3</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-primary h-full w-[33%] transition-all duration-500"></div>
                        </div>
                        <div class="flex justify-between mt-3 text-xs font-semibold text-slate-400">
                            <span class="text-primary">GUESTS &amp; TIME</span>
                            <span>PAYMENT DETAILS</span>
                            <span>CONFIRMATION</span>
                        </div>
                    </div>
                    <section class="bg-white p-8 rounded-xl border border-slate-200">
                        <div class="flex items-center gap-2 mb-6">
                            <span class="material-symbols-outlined text-primary">group</span>
                            <h2 class="text-xl font-bold">Number of Guests</h2>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3" id="guest-buttons">
                            @for ($i = 1; $i <= 6; $i++)
                                <button type="button" data-guests="{{ $i }}" class="guest-btn py-4 px-4 rounded-lg border border-slate-200 hover:border-primary/50 transition-all text-slate-600 font-medium text-sm {{ $i === 2 ? 'border-2 border-primary bg-primary/5 text-primary font-bold' : '' }}">
                                    {{ $i }} {{ $i === 1 ? 'Guest' : 'Guests' }}
                                </button>
                            @endfor
                        </div>
                    </section>
                    <section class="bg-white p-8 rounded-xl border border-slate-200">
                        <div class="flex items-center gap-2 mb-6">
                            <span class="material-symbols-outlined text-primary">event_available</span>
                            <h2 class="text-xl font-bold">Choose Date &amp; Time</h2>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-3">Reservation Date</label>
                                <input
                                    type="date"
                                    id="reservation_date"
                                    name="reservation_date"
                                    value="{{ $selectedDate }}"
                                    min="{{ now()->toDateString() }}"
                                    class="w-full rounded-lg border border-slate-200 p-3 text-sm focus:border-primary focus:ring-primary"
                                />
                                <p class="mt-3 text-xs text-slate-500">Select a date to load available time slots.</p>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800 mb-4 uppercase tracking-wider">Available Times</p>
                                <div class="grid grid-cols-2 gap-3" id="slot-buttons">
                                    @forelse ($slots as $slot)
                                        @php
                                            $label = \Carbon\Carbon::parse($slot->start_time)->format('H:i');
                                            $disabled = $slot->status !== 'available' || $slot->remaining_capacity <= 0;
                                        @endphp
                                        <button type="button" data-time="{{ $label }}" class="slot-btn py-3 border {{ $disabled ? 'border-slate-200 text-slate-300 cursor-not-allowed' : 'border-slate-200 hover:border-primary text-slate-600' }} rounded-lg text-sm font-medium transition-all" {{ $disabled ? 'disabled' : '' }}>
                                            {{ $label }}
                                        </button>
                                    @empty
                                        <div class="col-span-2 rounded-lg border border-dashed border-slate-200 p-4 text-center text-xs text-slate-500">
                                            No slots available for this date.
                                        </div>
                                    @endforelse
                                </div>
                                <div class="mt-6 p-4 bg-slate-50 rounded-lg border border-slate-100 flex gap-3">
                                    <span class="material-symbols-outlined text-slate-400">info</span>
                                    <p class="text-xs text-slate-500 leading-relaxed">Bookings are held for 15 minutes after the reservation time. Please contact the restaurant if you are running late.</p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="lg:col-span-4">
                    <div class="sticky top-24 space-y-6">
                        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="h-48 bg-slate-200 relative">
                                <img class="w-full h-full object-cover" data-alt="Restaurant image" src="{{ $restaurant->photos->first() ? asset($restaurant->photos->first()->url) : 'https://i.pinimg.com/1200x/81/21/30/812130b173f9dc492872ec5a6fce4889.jpg' }}" />
                                <div class="absolute top-4 right-4 bg-white px-3 py-1.5 rounded-lg text-xs font-bold shadow-lg flex items-center gap-1">
                                    <span class="text-orange-400 material-symbols-outlined text-[14px] fill-current">star</span>
                                    4.8
                                </div>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-slate-900 mb-1">{{ $restaurant->name }}</h3>
                                <p class="text-sm text-slate-500 mb-6">{{ $restaurant->city }} • {{ $restaurant->address }}</p>
                                <div class="space-y-4">
                                    <div class="flex items-center gap-3 text-sm text-slate-700">
                                        <div class="size-8 rounded-full bg-slate-50 flex items-center justify-center">
                                            <span class="material-symbols-outlined text-primary text-[18px]">calendar_today</span>
                                        </div>
                                        <span class="font-medium" id="summary-date">{{ $selectedDate }}</span>
                                    </div>
                                    <div class="flex items-center gap-3 text-sm text-slate-700">
                                        <div class="size-8 rounded-full bg-slate-50 flex items-center justify-center">
                                            <span class="material-symbols-outlined text-primary text-[18px]">schedule</span>
                                        </div>
                                        <span class="font-medium" id="summary-time">Select a time</span>
                                    </div>
                                    <div class="flex items-center gap-3 text-sm text-slate-700">
                                        <div class="size-8 rounded-full bg-slate-50 flex items-center justify-center">
                                            <span class="material-symbols-outlined text-primary text-[18px]">person</span>
                                        </div>
                                        <span class="font-medium" id="summary-guests">2 Guests</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-4">
                            <button type="submit" class="w-full bg-primary text-white font-bold py-5 rounded-xl shadow-xl shadow-primary/20 hover:bg-blue-700 hover:translate-y-[-2px] transition-all flex items-center justify-center gap-2 group text-lg">
                                Proceed to Payment
                                <span class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
                            </button>
                            <p class="text-xs text-center text-slate-400">Next Step: Payment &amp; Confirmation</p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>
    <script>
        const dateInput = document.getElementById('reservation_date');
        const slotButtons = document.getElementById('slot-buttons');
        const timeInput = document.getElementById('reservation_time');
        const summaryDate = document.getElementById('summary-date');
        const summaryTime = document.getElementById('summary-time');
        const summaryGuests = document.getElementById('summary-guests');
        const guestsInput = document.getElementById('nb_personnes');

        const availabilityUrl = "{{ route('reservation.availability', $restaurant->id) }}";

        function renderSlots(slots) {
            slotButtons.innerHTML = '';
            let firstAvailable = null;

            slots.forEach(slot => {
                const label = slot.start_time.substring(0,5);
                const disabled = slot.status !== 'available' || slot.remaining_capacity <= 0;
                if (!disabled && !firstAvailable) {
                    firstAvailable = label;
                }

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.dataset.time = label;
                btn.className = `slot-btn py-3 border rounded-lg text-sm font-medium transition-all ${disabled ? 'border-slate-200 text-slate-300 cursor-not-allowed' : 'border-slate-200 hover:border-primary text-slate-600'}`;
                btn.textContent = label;
                if (disabled) {
                    btn.disabled = true;
                } else {
                    btn.addEventListener('click', () => selectTime(label));
                }
                slotButtons.appendChild(btn);
            });

            if (firstAvailable) {
                selectTime(firstAvailable);
            } else {
                timeInput.value = '';
                summaryTime.textContent = 'No slots available';
            }
        }

        function selectTime(time) {
            timeInput.value = time;
            summaryTime.textContent = time;

            document.querySelectorAll('.slot-btn').forEach(btn => {
                btn.classList.remove('border-2', 'border-primary', 'bg-primary/5', 'text-primary', 'font-bold');
                if (!btn.disabled) {
                    btn.classList.add('border-slate-200', 'text-slate-600');
                }
            });

            const active = document.querySelector(`.slot-btn[data-time="${time}"]`);
            if (active) {
                active.classList.add('border-2', 'border-primary', 'bg-primary/5', 'text-primary', 'font-bold');
            }
        }

        async function loadSlots(date) {
            summaryDate.textContent = date;
            const response = await fetch(`${availabilityUrl}?date=${date}`);
            const slots = await response.json();
            renderSlots(slots);
        }

        dateInput.addEventListener('change', () => {
            if (dateInput.value) {
                loadSlots(dateInput.value);
            }
        });

        document.querySelectorAll('.guest-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const guests = btn.dataset.guests;
                guestsInput.value = guests;
                summaryGuests.textContent = guests + (guests === '1' ? ' Guest' : ' Guests');

                document.querySelectorAll('.guest-btn').forEach(b => {
                    b.classList.remove('border-2', 'border-primary', 'bg-primary/5', 'text-primary', 'font-bold');
                    b.classList.add('border', 'border-slate-200', 'text-slate-600', 'font-medium');
                });

                btn.classList.add('border-2', 'border-primary', 'bg-primary/5', 'text-primary', 'font-bold');
            });
        });

        if (dateInput.value) {
            loadSlots(dateInput.value);
        }
    </script>
</x-app-layout>
