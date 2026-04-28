<!DOCTYPE html>
<html>
<head>
    <title>Vendor Account Approved</title>
</head>
<body>
    <h2>Congratulations! Your Vendor Account Has Been Approved</h2>
    
    <p>Dear {{ $vendor->name }},</p>
    
    <p>We are pleased to inform you that your vendor account has been approved. You can now log in to your vendor dashboard and start offering your services.</p>
    
    <a href="{{ route('vendor.login') }}" style="background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
        Login to Vendor Dashboard
    </a>
    
    <p>If you have any questions, please contact our support team.</p>
    
    <p>Best regards,<br>
    House of Gig Team</p>
</body>
</html>