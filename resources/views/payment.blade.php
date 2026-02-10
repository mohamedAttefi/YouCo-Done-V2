<x-app-layout>
    <div class="relative flex h-auto min-h-screen w-full flex-col overflow-x-hidden">
        <div class="layout-container flex h-full grow flex-col">
            <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-slate-200 bg-white px-6 md:px-40 py-3 sticky top-0 z-50">
                <div class="flex items-center gap-4 text-primary">
                    <div class="size-8">
                        <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <path clip-rule="evenodd" d="M24 18.4228L42 11.475V34.3663C42 34.7796 41.7457 35.1504 41.3601 35.2992L24 42V18.4228Z" fill="currentColor" fill-rule="evenodd"></path>
                            <path clip-rule="evenodd" d="M24 8.18819L33.4123 11.574L24 15.2071L14.5877 11.574L24 8.18819ZM9 15.8487L21 20.4805V37.6263L9 32.9945V15.8487ZM27 37.6263V20.4805L39 15.8487V32.9945L27 37.6263ZM25.354 2.29885C24.4788 1.98402 23.5212 1.98402 22.646 2.29885L4.98454 8.65208C3.7939 9.08038 3 10.2097 3 11.475V34.3663C3 36.0196 4.01719 37.5026 5.55962 38.098L22.9197 44.7987C23.6149 45.0671 24.3851 45.0671 25.0803 44.7987L42.4404 38.098C43.9828 37.5026 45 36.0196 45 34.3663V11.475C45 10.2097 44.2061 9.08038 43.0155 8.65208L25.354 2.29885Z" fill="currentColor" fill-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h2 class="text-slate-900 text-lg font-bold leading-tight tracking-tight">BookMyTable V2</h2>
                </div>
                <div class="hidden md:flex flex-1 justify-end gap-8">
                    <div class="flex items-center gap-9">
                        <a class="text-slate-600 hover:text-primary text-sm font-medium transition-colors" href="{{ route('show.restaurants') }}">Find Tables</a>
                        <a class="text-slate-600 hover:text-primary text-sm font-medium transition-colors" href="{{ route('client.reservations') }}">My Bookings</a>
                        <a class="text-slate-600 hover:text-primary text-sm font-medium transition-colors" href="#">Support</a>
                    </div>
                    <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10 border border-slate-200" data-alt="User profile avatar" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCj2U2YT5XTIZ2o-dptuQ_VeluuLY7GJ6Y2KIM1asD186IRI7xC24OSndRuptoD2eVU4sJ5yD0SSabq4Eori5l8vOEyiOFyHXoZkCUUJmZg_2Ck8EMNuFvKX0lDFtsrkdon01z8UQ8q3Oh4_IkmKn5nHAQPPZ55TCqaYsn8GgTVTycddVMwvqQOr20Knhtd7lwap0eCS_sMQjhfjNULgHsu0XBI6DLNWSZLWJxA-L-AAQ9aFUogEGs5NUGJjdvtZyAWWttrJbAu70U_");'></div>
                </div>
            </header>
            <main class="flex-1 px-4 md:px-40 py-8">
                <div class="max-w-[1200px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <div class="lg:col-span-8 flex flex-col gap-6">
                        @if ($errors->any())
                            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                                <ul class="list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="bg-white p-6 rounded-xl border border-slate-200">
                            <div class="flex items-center justify-between mb-4">
                                <h1 class="text-2xl font-bold text-slate-900">Payment &amp; Checkout</h1>
                                <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Step 2 of 3</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                <div class="bg-primary h-full w-[66%] transition-all duration-500"></div>
                            </div>
                            <div class="flex justify-between mt-3 text-xs font-semibold text-slate-500">
                                <span class="text-slate-400">GUESTS &amp; TIME</span>
                                <span class="text-primary font-bold">PAYMENT DETAILS</span>
                                <span>CONFIRMATION</span>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('reservation.payment.checkout', $reservation) }}" class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                            @csrf
                            <input type="hidden" name="payment_type" id="payment_type" value="deposit">
                            <div class="p-6 border-b border-slate-100">
                                <h2 class="text-lg font-bold text-slate-900 mb-3">Choose Payment Option</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <button type="button" data-type="deposit" class="payment-type border-2 border-primary bg-primary/5 text-primary rounded-xl p-4 text-left">
                                        <p class="text-sm font-bold">Pay Deposit Only</p>
                                        <p class="text-xs text-slate-500">${{ number_format($depositAmount, 2) }} total</p>
                                    </button>
                                    <button type="button" data-type="full" class="payment-type border border-slate-200 rounded-xl p-4 text-left">
                                        <p class="text-sm font-bold">Pay Full Amount</p>
                                        <p class="text-xs text-slate-500">${{ number_format($fullAmount, 2) }} total</p>
                                    </button>
                                </div>
                                <p class="mt-4 text-sm text-slate-500 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-amber-500 text-lg">info</span>
                                    You will be redirected to Stripe test checkout to complete the payment.
                                </p>
                            </div>
                            <div class="p-6 flex flex-col gap-4">
                                <div class="flex items-center gap-2 text-xs text-slate-500">
                                    <span class="material-symbols-outlined text-emerald-500">verified_user</span>
                                    Secure payment powered by Stripe (test mode).
                                </div>
                                <button type="submit" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/30 hover:bg-blue-700 transition-all flex items-center justify-center gap-2 group">
                                    Pay &amp; Confirm Reservation
                                    <span class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="lg:col-span-4">
                        <div class="sticky top-24 space-y-4">
                            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-md">
                                <div class="h-40 bg-slate-200 relative">
                                    <img class="w-full h-full object-cover" data-alt="Restaurant" src="{{ $reservation->restaurant->photos->first() ? asset($reservation->restaurant->photos->first()->url) : 'https://i.pinimg.com/1200x/81/21/30/812130b173f9dc492872ec5a6fce4889.jpg' }}" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                    <div class="absolute bottom-4 left-4 text-white">
                                        <h3 class="text-xl font-bold">{{ $reservation->restaurant->name }}</h3>
                                        <p class="text-xs opacity-90">{{ $reservation->restaurant->city }}, {{ $reservation->restaurant->address }}</p>
                                    </div>
                                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-2 py-1 rounded text-[10px] font-bold flex items-center gap-1">
                                        <span class="text-primary">?</span> 4.8
                                    </div>
                                </div>
                                <div class="p-6">
                                    <div class="space-y-4">
                                        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                                            <div class="flex items-center gap-3">
                                                <span class="material-symbols-outlined text-primary">calendar_today</span>
                                                <div class="flex flex-col">
                                                    <span class="text-[10px] font-bold text-slate-400 uppercase">Date</span>
                                                    <span class="text-sm font-semibold">{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('M d, Y') }}</span>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-3 border-l border-slate-200 pl-4">
                                                <span class="material-symbols-outlined text-primary text-[20px]">schedule</span>
                                                <div class="flex flex-col">
                                                    <span class="text-[10px] font-bold text-slate-400 uppercase">Time</span>
                                                    <span class="text-sm font-semibold">{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg">
                                            <span class="material-symbols-outlined text-primary">person</span>
                                            <div class="flex flex-col">
                                                <span class="text-[10px] font-bold text-slate-400 uppercase">Guests</span>
                                                <span class="text-sm font-semibold">{{ $reservation->nb_personnes }} Guests</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-6 pt-6 border-t border-slate-100">
                                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Pricing Breakdown</h4>
                                        <div class="space-y-3">
                                            <div class="flex justify-between text-sm">
                                                <span class="text-slate-600">Deposit (${{ number_format(config('reservations.deposit_per_person'), 2) }}/person)</span>
                                                <span class="font-medium">${{ number_format($depositAmount, 2) }}</span>
                                            </div>
                                            <div class="flex justify-between text-sm">
                                                <span class="text-slate-600">Full amount (${{ number_format(config('reservations.full_per_person'), 2) }}/person)</span>
                                                <span class="font-medium">${{ number_format($fullAmount, 2) }}</span>
                                            </div>
                                            <div class="pt-3 mt-3 border-t border-dashed border-slate-200">
                                                <div class="flex justify-between items-end">
                                                    <div>
                                                        <p class="text-[10px] font-bold text-slate-900 uppercase">Amount due now</p>
                                                        <p class="text-[10px] text-slate-400">Based on selected payment option</p>
                                                    </div>
                                                    <span class="text-3xl font-black text-primary" id="amount-due">${{ number_format($depositAmount, 2) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script>
        const paymentTypeInput = document.getElementById('payment_type');
        const amountDue = document.getElementById('amount-due');
        const depositAmount = {{ json_encode(number_format($depositAmount, 2, '.', '')) }};
        const fullAmount = {{ json_encode(number_format($fullAmount, 2, '.', '')) }};

        document.querySelectorAll('.payment-type').forEach(btn => {
            btn.addEventListener('click', () => {
                const type = btn.dataset.type;
                paymentTypeInput.value = type;
                amountDue.textContent = type === 'full' ? `$${fullAmount}` : `$${depositAmount}`;

                document.querySelectorAll('.payment-type').forEach(other => {
                    other.classList.remove('border-2', 'border-primary', 'bg-primary/5', 'text-primary');
                    other.classList.add('border', 'border-slate-200');
                });

                btn.classList.add('border-2', 'border-primary', 'bg-primary/5', 'text-primary');
            });
        });
    </script>
</x-app-layout>
