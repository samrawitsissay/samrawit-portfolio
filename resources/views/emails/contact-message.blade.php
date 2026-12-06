<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Portfolio Message</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #F4F0E9; padding: 30px; color: #171717;">

    <div style="max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 12px;">

        <h2 style="color: #171717;">New Portfolio Contact Message</h2>

        <p>You have received a new message through your portfolio website.</p>

        <hr style="border: 0; border-top: 1px solid #DCD6CC;">

        <p><strong>Name:</strong> {{ $contactMessage->name }}</p>

        <p><strong>Email:</strong> {{ $contactMessage->email }}</p>

        <p><strong>Subject:</strong> {{ $contactMessage->subject }}</p>

        <p><strong>Message:</strong></p>

        <div style="background: #F4F0E9; padding: 15px; border-radius: 8px;">
            {{ $contactMessage->message }}
        </div>

        <p style="margin-top: 25px;">
            You can reply directly to this email to contact the sender.
        </p>

        <hr style="border: 0; border-top: 1px solid #DCD6CC;">

        <p style="font-size: 12px; color: #77736E;">
            Sent from Samrawit Sissay's Portfolio Website
        </p>

    </div>

</body>
</html>