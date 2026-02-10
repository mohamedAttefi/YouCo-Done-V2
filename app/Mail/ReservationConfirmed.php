<?php

namespace App\Mail;

use App\Models\Invoice;
use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public Reservation $reservation;
    public Invoice $invoice;

    /**
     * Create a new message instance.
     */
    public function __construct(Reservation $reservation, Invoice $invoice)
    {
        $this->reservation = $reservation->load('restaurant', 'user');
        $this->invoice = $invoice;
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        return $this->subject('Your Reservation is Confirmed')
            ->view('emails.reservation-confirmed');
    }
}
