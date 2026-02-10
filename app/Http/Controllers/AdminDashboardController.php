<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Restaurant;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Payment::query()
            ->where('status', 'paid')
            ->sum('amount');

        $bookingVolume = Reservation::query()->count();
        $confirmedReservations = Reservation::query()
            ->where('status', 'confirmed')
            ->count();

        $topRestaurants = Reservation::query()
            ->select('restaurant_id', DB::raw('COUNT(*) as total_reservations'))
            ->where('status', 'confirmed')
            ->groupBy('restaurant_id')
            ->orderByDesc('total_reservations')
            ->with('restaurant')
            ->take(5)
            ->get();

        $recentTransactions = Payment::query()
            ->with(['reservation.restaurant'])
            ->latest()
            ->take(5)
            ->get();

        $totalRestaurants = Restaurant::query()->count();

        $restaurantsByCity = DB::table('restaurants')
            ->select('city', DB::raw('COUNT(*) as total'))
            ->groupBy('city')
            ->orderByDesc('total')
            ->get();

        return view('dashboard', [
            'totalRevenue' => $totalRevenue,
            'bookingVolume' => $bookingVolume,
            'confirmedReservations' => $confirmedReservations,
            'topRestaurants' => $topRestaurants,
            'recentTransactions' => $recentTransactions,
            'totalRestaurants' => $totalRestaurants,
            'restaurantsByCity' => $restaurantsByCity,
        ]);
    }
}
