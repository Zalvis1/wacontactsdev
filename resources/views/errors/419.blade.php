<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Page Expired</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background-color: #fff3cd;
            color: #856404;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #ffeeba;
        }
        h1 {
            font-size: 48px;
            margin-bottom: 10px;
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
        <h1>419 - Page Expired</h1>
        <p>Your session has expired. Please refresh the page or log in again.</p>
        <p>You will be redirected to the home page shortly.</p>
        <p>If you are not redirected automatically, <a href="{{ url('/home') }}">click here</a>.</p>
    </div>
</body>
</html>
