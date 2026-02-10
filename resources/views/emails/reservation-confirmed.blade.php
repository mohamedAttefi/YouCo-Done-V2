<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reservation Confirmed</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f7f7fb; padding: 24px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e6e6f0;">
        <tr>
            <td style="padding: 24px; background: #137fec; color: #ffffff;">
                <h1 style="margin: 0; font-size: 20px;">Reservation Confirmed</h1>
                <p style="margin: 6px 0 0; font-size: 14px;">Thanks for booking with us!</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 24px;">
                <p style="margin: 0 0 16px; font-size: 14px;">Hi {{ $reservation->user->name }},</p>
                <p style="margin: 0 0 16px; font-size: 14px;">
                    Your reservation at <strong>{{ $reservation->restaurant->name }}</strong> has been confirmed.
                </p>
                <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 14px; margin-bottom: 16px;">
                    <tr>
                        <td style="padding: 8px 0; color: #555;">Date</td>
                        <td style="padding: 8px 0; text-align: right;">{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #555;">Time</td>
                        <td style="padding: 8px 0; text-align: right;">{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #555;">Guests</td>
                        <td style="padding: 8px 0; text-align: right;">{{ $reservation->nb_personnes }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #555;">Invoice</td>
                        <td style="padding: 8px 0; text-align: right;">{{ $invoice->invoice_number }}</td>
                    </tr>
                </table>
                <h3 style="margin: 16px 0 8px; font-size: 14px;">Restaurant Details</h3>
                <p style="margin: 0; font-size: 14px;">{{ $reservation->restaurant->name }}</p>
                <p style="margin: 4px 0 0; font-size: 14px; color: #555;">{{ $reservation->restaurant->address }}, {{ $reservation->restaurant->city }}</p>
                <p style="margin: 16px 0 0; font-size: 12px; color: #888;">If you need to modify your booking, please contact the restaurant directly.</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 16px; background: #f0f2f7; text-align: center; font-size: 12px; color: #888;">
                Thank you for choosing BookMyTable.
            </td>
        </tr>
    </table>
</body>
</html>
