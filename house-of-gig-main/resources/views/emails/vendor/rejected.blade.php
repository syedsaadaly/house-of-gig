<!DOCTYPE html>
<html>
<head>
    <title>Vendor Application Status</title>
</head>
<body>
    <h2>Vendor Application Update</h2>
    
    <p>Dear {{ $vendor->name }},</p>
    
    <p>Thank you for your interest in becoming a vendor on House of Gigs. After reviewing your application, we regret to inform you that we are unable to approve it at this time.</p>
    
    <p><strong>Reason for Rejection:</strong></p>
    <p>{{ $reason }}</p>
    
    <p>If you have any questions or would like to discuss this further, please contact our support team.</p>
    
    <p>We encourage you to review our vendor guidelines and reapply in the future if your circumstances change.</p>
    
    <p>Best regards,<br>
    House of Gig Team</p>
</body>
</html>