<?php

namespace App\Http\Controllers;

use App\Models\AvailabilitySlot;
use App\Models\Reservation;
use App\Models\Restaurant;
use App\Models\RestaurantNotification;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    public function myReservations()
    {
        $reservations = Reservation::query()
            ->with('restaurant.photos')
            ->where('user_id', Auth::id())
            ->orderByDesc('reservation_date')
            ->orderByDesc('reservation_time')
            ->get();

        return view('MyReservations', [
            'reservations' => $reservations,
        ]);
    }
    public function create(Restaurant $restaurant, Request $request, AvailabilityService $availability): \Illuminate\View\View
    {
        $date = $request->query('date')
            ? Carbon::parse($request->query('date'))
            : Carbon::today();

        $slots = $availability->getSlotsForDate($restaurant, $date);

        return view('reserver', [
            'restaurant' => $restaurant,
            'selectedDate' => $date->toDateString(),
            'slots' => $slots,
        ]);
    }

    public function availability(Restaurant $restaurant, Request $request, AvailabilityService $availability): JsonResponse
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $date = Carbon::parse($request->query('date'));
        $slots = $availability->getSlotsForDate($restaurant, $date);

        return response()->json($slots->map(function ($slot) {
            return [
                'id' => $slot->id,
                'start_time' => $slot->start_time,
                'end_time' => $slot->end_time,
                'remaining_capacity' => $slot->remaining_capacity,
                'status' => $slot->status,
            ];
        }));
    }

    public function store(Restaurant $restaurant, Request $request, AvailabilityService $availability)
    {
        $validated = $request->validate([
            'reservation_date' => 'required|date',
            'reservation_time' => 'required|date_format:H:i',
            'nb_personnes' => 'required|integer|min:1',
        ]);

        $date = Carbon::parse($validated['reservation_date']);
        $availability->ensureSlotsGenerated($restaurant, $date);
        $availability->refreshRemainingCapacity($restaurant, $date);

        $slot = AvailabilitySlot::query()
            ->where('restaurant_id', $restaurant->id)
            ->whereDate('date', $date->toDateString())
            ->whereTime('start_time', $validated['reservation_time'])
            ->first();

        if (!$slot || $slot->status === 'closed') {
            return back()->withErrors(['reservation_time' => 'Selected time is not available.'])->withInput();
        }

        $closures = $restaurant->closures()
            ->whereDate('date', $date->toDateString())
            ->get();

        if ($closures->isNotEmpty()) {
            $slotStart = Carbon::parse($date->toDateString() . ' ' . $validated['reservation_time']);
            $slotEnd = $slotStart->copy()->addMinutes((int) config('reservations.slot_minutes', 30));

            foreach ($closures as $closure) {
                if ($closure->is_full_day) {
                    return back()->withErrors(['reservation_time' => 'Selected time is not available.'])->withInput();
                }
                if ($closure->start_time && $closure->end_time) {
                    $closureStart = Carbon::parse($date->toDateString() . ' ' . $closure->start_time);
                    $closureEnd = Carbon::parse($date->toDateString() . ' ' . $closure->end_time);
                    if ($slotStart->lt($closureEnd) && $slotEnd->gt($closureStart)) {
                        return back()->withErrors(['reservation_time' => 'Selected time is not available.'])->withInput();
                    }
                }
            }
        }

        $reservation = null;

        try {
            DB::transaction(function () use ($slot, $validated, $restaurant, &$reservation) {
                $lockedSlot = AvailabilitySlot::query()
                    ->whereKey($slot->id)
                    ->lockForUpdate()
                    ->first();

                if (!$lockedSlot || $lockedSlot->remaining_capacity < (int) $validated['nb_personnes']) {
                    throw new \RuntimeException('Not enough capacity for this slot.');
                }

                $reservation = Reservation::create([
                    'user_id' => Auth::id(),
                    'restaurant_id' => $restaurant->id,
                    'availability_slot_id' => $lockedSlot->id,
                    'reservation_date' => $validated['reservation_date'],
                    'reservation_time' => $validated['reservation_time'],
                    'nb_personnes' => $validated['nb_personnes'],
                    'status' => 'pending',
                ]);

                $lockedSlot->remaining_capacity = max(0, $lockedSlot->remaining_capacity - (int) $validated['nb_personnes']);
                $lockedSlot->save();

                RestaurantNotification::create([
                    'restaurant_id' => $restaurant->id,
                    'reservation_id' => $reservation->id,
                    'type' => 'reservation_created',
                    'payload' => [
                        'guest_name' => Auth::user()->name,
                        'date' => $validated['reservation_date'],
                        'time' => $validated['reservation_time'],
                        'guests' => $validated['nb_personnes'],
                    ],
                ]);
            });
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['reservation_time' => $exception->getMessage()])->withInput();
        }

        return redirect()->route('reservation.payment', $reservation);
    }
}
