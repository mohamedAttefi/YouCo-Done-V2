<?php

namespace App\Http\Controllers;

use App\Models\AvailabilitySlot;
use App\Models\Restaurant;
use App\Models\RestaurantClosure;
use App\Models\RestaurantHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvailabilityController extends Controller
{
    public function index(Request $request)
    {
        $restaurants = Auth::user()->asRestaurateur()->restaurants()->where('is_deleted', false)->get();
        $restaurant = $restaurants->firstWhere('id', $request->query('restaurant_id')) ?? $restaurants->first();

        if (!$restaurant) {
            return view('availability', [
                'restaurants' => $restaurants,
                'restaurant' => null,
                'hours' => collect(),
                'closures' => collect(),
            ]);
        }

        $hours = RestaurantHour::query()
            ->where('restaurant_id', $restaurant->id)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $closures = RestaurantClosure::query()
            ->where('restaurant_id', $restaurant->id)
            ->orderByDesc('date')
            ->get();

        return view('availability', [
            'restaurants' => $restaurants,
            'restaurant' => $restaurant,
            'hours' => $hours,
            'closures' => $closures,
        ]);
    }

    public function storeHours(Request $request)
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'day_of_week' => 'required|integer|min:0|max:6',
            'start_time' => 'required_unless:is_closed,1|date_format:H:i',
            'end_time' => 'required_unless:is_closed,1|date_format:H:i|after:start_time',
            'is_closed' => 'nullable|boolean',
        ]);

        $restaurant = $this->ownedRestaurant($validated['restaurant_id']);

        RestaurantHour::create([
            'restaurant_id' => $restaurant->id,
            'day_of_week' => $validated['day_of_week'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'is_closed' => (bool) ($validated['is_closed'] ?? false),
        ]);

        return redirect()->route('restaurateur.availability', ['restaurant_id' => $restaurant->id]);
    }

    public function storeClosure(Request $request)
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'date' => 'required|date',
            'start_time' => 'required_unless:is_full_day,1|date_format:H:i',
            'end_time' => 'required_unless:is_full_day,1|date_format:H:i|after:start_time',
            'is_full_day' => 'nullable|boolean',
            'reason' => 'nullable|string|max:255',
        ]);

        $restaurant = $this->ownedRestaurant($validated['restaurant_id']);

        RestaurantClosure::create([
            'restaurant_id' => $restaurant->id,
            'date' => $validated['date'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'is_full_day' => (bool) ($validated['is_full_day'] ?? false),
            'reason' => $validated['reason'] ?? null,
        ]);

        return redirect()->route('restaurateur.availability', ['restaurant_id' => $restaurant->id]);
    }

    public function closeSlot(AvailabilitySlot $slot)
    {
        $restaurant = $this->ownedRestaurant($slot->restaurant_id);

        $slot->update([
            'status' => 'closed',
            'remaining_capacity' => 0,
        ]);

        return redirect()->route('restaurateur.availability', ['restaurant_id' => $restaurant->id]);
    }

    private function ownedRestaurant(int $restaurantId): Restaurant
    {
        $restaurant = Restaurant::query()
            ->where('id', $restaurantId)
            ->where('user_id', Auth::id())
            ->first();

        if (!$restaurant) {
            abort(403);
        }

        return $restaurant;
    }
}
