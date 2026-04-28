<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Subscription Activated</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f8f9fa; padding:20px;">
    <div style="max-width:600px; margin:auto; background:#ffffff; padding:20px; border-radius:6px;">

        <h2 style="color:#333;">Hello {{ $userName }},</h2>

        <p>Your subscription has been successfully activated. Below are your subscription details:</p>

        <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse;">
            <tr>
                <td><strong>Membership Plan</strong></td>
                <td>{{ $membershipName }}</td>
            </tr>

            <tr>
                <td><strong>Amount</strong></td>
                <td>{{ strtoupper($currency) }} {{ number_format($amount, 2) }}</td>
            </tr>

            <tr>
                <td><strong>Status</strong></td>
                <td style="color:green;">Active</td>
            </tr>

            <tr>
                <td><strong>Start Date</strong></td>
                <td>{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}</td>
            </tr>

            <tr>
                <td><strong>End Date</strong></td>
                <td>{{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</td>
            </tr>

            <tr>
                <td><strong>Subscription ID</strong></td>
                <td>{{ $subscriptionId }}</td>
            </tr>
        </table>

        <p style="margin-top:20px;">
            If you have any questions, feel free to contact our support team.
        </p>

        <p>
            Thanks,<br>
            <strong>{{ config('app.name') }}</strong>
        </p>

    </div>
</body>

</html>
