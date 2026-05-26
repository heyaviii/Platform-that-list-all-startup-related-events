<!DOCTYPE html>
<html>
<head>
    <title>Event Registration Confirmed</title>
</head>
<body style="font-family: sans-serif; line-height: 1.6; color: #333;">
    <h2>Registration Confirmed!</h2>
    <p>Hi {{ $user->name }},</p>
    <p>You have successfully registered for <strong>{{ $event->title }}</strong>.</p>
    
    <h3>Event Details:</h3>
    <ul>
        <li><strong>Date:</strong> {{ $event->date->format('M d, Y h:i A') }}</li>
        <li><strong>Location:</strong> {{ $event->location }}</li>
        <li><strong>Organizer:</strong> {{ $event->organizer }}</li>
    </ul>

    <p>We look forward to seeing you there!</p>

    <br>
    <p>Best regards,<br>StartupSphere Team</p>
</body>
</html>
