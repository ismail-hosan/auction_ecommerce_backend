<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auction for {{ $product->title ?? '' }}</title>
    @vite(['resources/js/echo.js'])
</head>

<body>
    <h2>Auction for Product: {{ $product->title ??'' }} -- {{ $product->id ??'' }}</h2>
    <div id="timer">Time remaining: <span id="countdown"></span></div>

</body>

</html>
