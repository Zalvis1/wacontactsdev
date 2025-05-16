<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Server Error</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background-color: #f8d7da;
            color: #721c24;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #f5c6cb;
        }
        h1 {
            font-size: 48px;
            margin-bottom: 10px;
            color: #a94442;
        }
        p {
            font-size: 18px;
            margin-bottom: 20px;
        }
    </style>
    <script>
        // Redirect to home page after 5 seconds
        setTimeout(function() {
            window.location.href = "{{ url('/home') }}";
        }, 5000);
    </script>
</head>
<body>
    <div class="container">
        <h1>500 - Server Error</h1>
        <p>Something went wrong on our end. You will be redirected to the home page shortly.</p>
        <p>If you are not redirected automatically, <a href="{{ url('/home') }}">click here</a>.</p>
    </div>
</body>
</html>
