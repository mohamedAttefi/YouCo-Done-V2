<?php

namespace App\Http\Controllers;

use App\Mail\ReservationConfirmed;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentAttempt;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Stripe;

class PaymentController extends Controller
{
    public function show(Reservation $reservation)
    {
        $this->authorizeReservation($reservation);
        if ($reservation->status === 'confirmed') {
            return redirect()
                ->route('client.reservations')
                ->with('success', 'Reservation already confirmed.');
        }

        $deposit = $this->depositAmount($reservation);
        $full = $this->fullAmount($reservation);

        return view('payment', [
            'reservation' => $reservation->load('restaurant.photos'),
            'depositAmount' => $deposit,
            'fullAmount' => $full,
        ]);
    }

    public function checkout(Reservation $reservation, Request $request)
    {
        $this->authorizeReservation($reservation);

        $validated = $request->validate([
            'payment_type' => 'required|in:deposit,full',
        ]);

        $amount = $validated['payment_type'] === 'full'
            ? $this->fullAmount($reservation)
            : $this->depositAmount($reservation);

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = StripeSession::create([
            'mode' => 'payment',
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Table Reservation - ' . $reservation->restaurant->name,
                    ],
                    'unit_amount' => (int) round($amount * 100),
                ],
                'quantity' => 1,
            ]],
            'success_url' => route('reservation.payment.success', $reservation) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('reservation.payment.cancel', $reservation),
            'metadata' => [
                'reservation_id' => (string) $reservation->id,
                'payment_type' => $validated['payment_type'],
            ],
        ]);

        PaymentAttempt::create([
            'reservation_id' => $reservation->id,
            'type' => $validated['payment_type'],
            'provider' => 'stripe',
            'provider_payment_id' => $session->id,
            'amount' => $amount,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        return redirect()->away($session->url);
    }

    public function success(Reservation $reservation, Request $request)
    {
        $this->authorizeReservation($reservation);

        $request->validate([
            'session_id' => 'required|string',
        ]);

        Stripe::setApiKey(config('services.stripe.secret'));
        $session = StripeSession::retrieve($request->query('session_id'));

        if (!isset($session->metadata['reservation_id']) || (int) $session->metadata['reservation_id'] !== (int) $reservation->id) {
            abort(403);
        }

        if ($session->payment_status !== 'paid') {
            return redirect()
                ->route('reservation.payment', $reservation)
                ->withErrors(['payment' => 'Payment not completed.']);
        }

        $paymentType = $session->metadata['payment_type'] ?? 'deposit';
        $amount = $paymentType === 'full'
            ? $this->fullAmount($reservation)
            : $this->depositAmount($reservation);

        $attempt = PaymentAttempt::query()
            ->where('provider_payment_id', $session->id)
            ->first();

        if ($attempt && $attempt->status !== 'paid') {
            $attempt->update([
                'status' => 'paid',
                'paid_at' => Carbon::now(),
            ]);
        }

        Payment::updateOrCreate(
            ['reservation_id' => $reservation->id],
            [
                'amount' => $amount,
                'type' => $paymentType,
                'currency' => 'USD',
                'provider' => 'stripe',
                'transaction_id' => $session->payment_intent,
                'status' => 'paid',
                'paid_at' => Carbon::now(),
            ]
        );

        $reservation->update(['status' => 'confirmed']);

        $invoice = Invoice::firstOrCreate(
            ['reservation_id' => $reservation->id],
            [
                'invoice_number' => strtoupper(Str::random(10)),
                'total' => $amount,
                'currency' => 'USD',
                'issued_at' => Carbon::now(),
            ]
        );

        Mail::to($reservation->user->email)->send(new ReservationConfirmed($reservation, $invoice));

        return redirect()
            ->route('client.reservations')
            ->with('success', 'Payment successful. Confirmation email sent.');
    }

    public function cancel(Reservation $reservation)
    {
        $this->authorizeReservation($reservation);

        return redirect()
            ->route('reservation.payment', $reservation)
            ->withErrors(['payment' => 'Payment was cancelled.']);
    }

    private function authorizeReservation(Reservation $reservation): void
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }
    }

    private function depositAmount(Reservation $reservation): float
    {
        $perPerson = (float) config('reservations.deposit_per_person', 10);
        return $reservation->nb_personnes * $perPerson;
    }

    private function fullAmount(Reservation $reservation): float
    {
        $perPerson = (float) config('reservations.full_per_person', 70);
        return $reservation->nb_personnes * $perPerson;
    }
}
