<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden;">
        <div style="background-color: #2563eb; padding: 20px; text-align: center;">
            <h1 style="color: #ffffff; margin: 0;">Kerege Travel</h1>
        </div>

        <div style="padding: 30px;">
            <h2 style="color: #16a34a; margin-top: 0;">✓ Payment Successful!</h2>

            <p style="color: #374151; font-size: 16px;">Dear {{ $payment->first_name }} {{ $payment->last_name }},</p>

            <p style="color: #374151; font-size: 16px;">Thank you for your payment. Your transaction has been completed successfully.</p>

            <div style="background-color: #f9fafb; border-radius: 8px; padding: 20px; margin: 20px 0;">
                <h3 style="margin-top: 0; color: #374151;">Payment Details</h3>
                <table style="width: 100%; font-size: 14px; color: #374151;">
                    <tr>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;"><strong>Invoice Number:</strong></td>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb; text-align: right;">{{ $payment->invoice_no }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;"><strong>Amount:</strong></td>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb; text-align: right;">${{ number_format($payment->amount, 2) }} USD</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;"><strong>Status:</strong></td>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb; text-align: right; color: #16a34a; font-weight: bold;">{{ $payment->status }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;"><strong>Name:</strong></td>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb; text-align: right;">{{ $payment->first_name }} {{ $payment->last_name }}</td>
                    </tr>
                    @if($payment->product)
                    <tr>
                        <td style="padding: 8px 0;"><strong>Tour Package:</strong></td>
                        <td style="padding: 8px 0; text-align: right;">{{ $payment->product->title }}</td>
                    </tr>
                    @endif
                </table>
            </div>

            <p style="color: #6b7280; font-size: 14px;">If you have any questions, please don't hesitate to contact us.</p>

            <p style="color: #374151; font-size: 14px;">Best regards,<br>Kerege Travel Team</p>
        </div>

        <div style="background-color: #f9fafb; padding: 15px; text-align: center; font-size: 12px; color: #9ca3af;">
            Powered by Golomt Bank | Secured Payment Gateway
        </div>
    </div>
</body>
</html>
