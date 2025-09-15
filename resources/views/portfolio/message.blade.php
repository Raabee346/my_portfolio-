<!DOCTYPE html>
<html>
<head>
    <title>New Portfolio Message</title>
</head>
<body>
    <h2>You have received a new message from your portfolio</h2>
    
    <p><strong>Name:</strong> {{ $message->name }}</p>
    <p><strong>Email:</strong> {{ $message->email }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $message->message }}</p>
    
    <p>Received at: {{ $message->created_at->format('Y-m-d H:i') }}</p>
</body>
</html>