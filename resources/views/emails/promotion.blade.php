<!DOCTYPE html>
<html>
<head>
    <title>New Promotion Created</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #ffffff;
            border: 2px solid #4CAF50; /* Added border */
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #4CAF50; /* Changed header color to green */
        }
        p {
            color: #555;
        }
        img {
            max-width: 100%;
            height: auto;
            border-radius: 4px;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #aaa;
            background-color: #4CAF50; /* Added green background */
            padding: 10px; /* Added padding for footer */
            color: white; /* Changed footer text color to white */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>New Promotion Created</h1>
        <p><strong>Name:</strong> {{ $name }}</p>
        <p><strong>Description:</strong> <br>
            {{ $description }} <br>
            https://wa.me/{{ $phone }}</p>
        <p><strong>Image:</strong> <img src="{{ $image }}" alt="Promotion Image" /></p>
        <p><strong>Duration:</strong> {{ $duration }}</p>
        <div class="footer">
            <p>Thank you for choosing our service!</p>
        </div>
    </div>
</body>
</html>
