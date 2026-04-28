<!DOCTYPE html>
<html>
<head>
    <title>New Vendor Registration</title>
</head>
<body>
    <h2>New Vendor Registration</h2>
    
    <p>A new vendor has registered and requires your approval:</p>
    
    <ul>
        <li><strong>Name:</strong> {{ $user->name }}</li>
        <li><strong>Email:</strong> {{ $user->email }}</li>
        <li><strong>Phone:</strong> {{ $user->phone }}</li>
        <li><strong>Registration Date:</strong> {{ $user->created_at->format('F d, Y H:i') }}</li>
    </ul>
    
    <p>Please log in to the admin panel to review and approve/reject this vendor:</p>
    
    <a href="{{ route('admin.vendors.pending') }}" style="background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
        Review Pending Vendors
    </a>
    
    <p>Thank you!</p>
</body>
</html>