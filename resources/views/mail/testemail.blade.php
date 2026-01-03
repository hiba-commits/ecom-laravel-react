{{-- <<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Email</title>
</head>
<body>

    <h2>{{ $data['title'] }}</h2>

    <p>{{ $data['body'] }}</p>
    <p>Hope you like your items🤗</p>
    Order id: <p>{{ $data['id'] }}</p>
    Price: <p>{{ $data['price'] }}</p>Dh
    Date: <p>{{ $data['date'] }}</p>
    <br>
    <p>Thanks,<br>{{ config('app.name') }}</p>
    
</body>
</html> --}}

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Confirmation</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family: Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
        <tr>
            <td align="center">

                <!-- Card -->
                <table width="600" cellpadding="0" cellspacing="0" 
                       style="background:#ffffff; border-radius:10px; padding:30px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">

                    <!-- Header -->
                    <tr>
                        <td align="center" style="padding-bottom:20px;">
                            <h2 style="color:#2c7be5; margin:0;">
                                {{ $data['title'] }}
                            </h2>
                        </td>
                    </tr>

                    <!-- Message -->
                    <tr>
                        <td style="color:#555; font-size:15px; line-height:1.6; padding-bottom:20px;">
                            <p style="margin:0;">
                                {{ $data['body'] }}
                            </p>
                            <p style="margin-top:10px;">
                                Hope you like your items 🤗
                            </p>
                        </td>
                    </tr>

                    <!-- Order Info -->
                    <tr>
                        <td style="padding:20px; background:#f8f9fc; border-radius:8px;">
                            <table width="100%" cellpadding="5" cellspacing="0">
                                <tr>
                                    <td style="color:#666;"><strong>Order ID:</strong></td>
                                    <td style="color:#333;">{{ $data['id'] }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#666;"><strong>Total Price:</strong></td>
                                    <td style="color:#333;">{{ $data['price'] }} DH</td>
                                </tr>
                                <tr>
                                    <td style="color:#666;"><strong>Date:</strong></td>
                                    <td style="color:#333;">{{ $data['date'] }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="padding-top:30px; color:#888; font-size:13px;">
                            <p style="margin:0;">
                                Thanks for shopping with us 
                            </p>
                            <p style="margin:5px 0 0 0;">
                                {{ config('app.name') }}
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>

