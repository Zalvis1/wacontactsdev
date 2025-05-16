<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to WAContacts!</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background: linear-gradient(lightgreen, white);
        }
        h1 {
            color: #333;
        }
        p {
            color: black;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: black;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome, {{ $username }}!</h1>
        <p>Thank you for registering with WAContacts. We are excited to have you on board!</p>
        <p>WAContacts is a platform designed to help you gain more WhatsApp contacts, customers, and viewers. To get started, check out our <a href="https://youtu.be/hG62Cl1jrLY?si=pCUOgAUgqno9FEM4">guide</a> on how to make the most of our services.</p>
        <p>If you have any questions, feel free to reach out to our support team.</p>
        <div class="footer">
            <p>Best Regards,<br>WAContacts</p>
        </div>
    </div>
</body>
</html>
