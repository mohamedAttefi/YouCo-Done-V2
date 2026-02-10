<?php

namespace App\Services;

use App\Models\AvailabilitySlot;
use App\Models\Reservation;
use App\Models\Restaurant;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AvailabilityService
{
    public function getSlotsForDate(Restaurant $restaurant, Carbon $date): Collection
    {
        $this->ensureSlotsGenerated($restaurant, $date);
        $this->refreshRemainingCapacity($restaurant, $date);

        $slots = AvailabilitySlot::query()
            ->where('restaurant_id', $restaurant->id)
            ->whereDate('date', $date->toDateString())
            ->orderBy('start_time')
            ->get();

        $closures = $restaurant->closures()
            ->whereDate('date', $date->toDateString())
            ->get();

        if ($closures->isEmpty()) {
            return $slots;
        }

        $filtered = $slots->reject(function ($slot) use ($date, $closures) {
            $slotStart = Carbon::parse($date->toDateString() . ' ' . $slot->start_time);
            $slotEnd = Carbon::parse($date->toDateString() . ' ' . $slot->end_time);

            foreach ($closures as $closure) {
                if ($closure->is_full_day) {
                    return true;
                }

                if (!$closure->start_time || !$closure->end_time) {
                    continue;
                }

                $closureStart = Carbon::parse($date->toDateString() . ' ' . $closure->start_time);
                $closureEnd = Carbon::parse($date->toDateString() . ' ' . $closure->end_time);

                if ($slotStart->lt($closureEnd) && $slotEnd->gt($closureStart)) {
                    return true;
                }
            }

            return false;
        });

        return $filtered->values();
    }

    public function ensureSlotsGenerated(Restaurant $restaurant, Carbon $date): void
    {
        $existingCount = AvailabilitySlot::query()
            ->where('restaurant_id', $restaurant->id)
            ->whereDate('date', $date->toDateString())
            ->count();

        if ($existingCount > 0) {
            return;
        }

        $dayOfWeek = (int) $date->format('w'); // 0 (Sun) -> 6 (Sat)
        $hours = $restaurant->hours()
            ->where('day_of_week', $dayOfWeek)
            ->orderBy('start_time')
            ->get();

        if ($hours->isEmpty()) {
            $hours = collect([[
                'start_time' => $restaurant->opening_time,
                'end_time' => $restaurant->closing_time,
                'is_closed' => false,
            ]]);
        }

        $slotMinutes = (int) config('reservations.slot_minutes', 30);

        foreach ($hours as $hour) {
            if ($hour['is_closed']) {
                continue;
            }

            $start = Carbon::parse($date->toDateString() . ' ' . $hour['start_time']);
            $end = Carbon::parse($date->toDateString() . ' ' . $hour['end_time']);

            while ($start->lt($end)) {
                $slotEnd = $start->copy()->addMinutes($slotMinutes);
                if ($slotEnd->gt($end)) {
                    break;
                }

                AvailabilitySlot::create([
                    'restaurant_id' => $restaurant->id,
                    'date' => $date->toDateString(),
                    'start_time' => $start->format('H:i:s'),
                    'end_time' => $slotEnd->format('H:i:s'),
                    'capacity' => $restaurant->capacity,
                    'remaining_capacity' => $restaurant->capacity,
                    'status' => 'available',
                ]);

                $start = $slotEnd;
            }
        }
    }

    public function refreshRemainingCapacity(Restaurant $restaurant, Carbon $date): void
    {
        $reservations = Reservation::query()
            ->where('restaurant_id', $restaurant->id)
            ->whereDate('reservation_date', $date->toDateString())
            ->whereIn('status', ['pending', 'confirmed'])
            ->selectRaw('reservation_time, SUM(nb_personnes) as total_guests')
            ->groupBy('reservation_time')
            ->get()
            ->keyBy('reservation_time');

        $slots = AvailabilitySlot::query()
            ->where('restaurant_id', $restaurant->id)
            ->whereDate('date', $date->toDateString())
            ->get();

        foreach ($slots as $slot) {
            if ($slot->status === 'closed') {
                continue;
            }

            $reserved = (int) ($reservations[$slot->start_time]->total_guests ?? 0);
            $remaining = max(0, $slot->capacity - $reserved);

            if ($slot->remaining_capacity !== $remaining) {
                $slot->remaining_capacity = $remaining;
                $slot->save();
            }
        }
    }
}
