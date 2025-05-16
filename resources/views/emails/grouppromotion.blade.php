<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grouppromotion Email</title>
</head>
<body>
    <h1>{{ $name }}</h1>
    <p>{{ $description }}</p>
    <p>Duration: {{ $duration }}</p>
    <p>Link: <a href="{{ $link }}">{{ $link }}</a></p>
    <img src="{{ $image }}" alt="{{ $name }}" style="max-width: 100%; height: auto;">
</body>
</html>
