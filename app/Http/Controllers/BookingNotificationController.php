<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\RestaurantNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BookingNotificationController extends Controller
{
    public function index()
    {
        $restaurantIds = Auth::user()
            ->asRestaurateur()
            ->restaurants()
            ->where('is_deleted', false)
            ->pluck('id');

        $notifications = RestaurantNotification::query()
            ->whereIn('restaurant_id', $restaurantIds)
            ->with('restaurant')
            ->latest()
            ->take(20)
            ->get();

        $today = Carbon::today();
        $totalCovers = Reservation::query()
            ->whereIn('restaurant_id', $restaurantIds)
            ->whereDate('reservation_date', $today)
            ->sum('nb_personnes');

        $arrived = Reservation::query()
            ->whereIn('restaurant_id', $restaurantIds)
            ->whereDate('reservation_date', $today)
            ->where('status', 'confirmed')
            ->count();

        $expectedNext = Reservation::query()
            ->whereIn('restaurant_id', $restaurantIds)
            ->whereBetween('reservation_time', [Carbon::now()->format('H:i:s'), Carbon::now()->addHours(2)->format('H:i:s')])
            ->whereDate('reservation_date', $today)
            ->count();

        return view('bookingNotifications', [
            'notifications' => $notifications,
            'totalCovers' => $totalCovers,
            'arrived' => $arrived,
            'expectedNext' => $expectedNext,
        ]);
    }
}
