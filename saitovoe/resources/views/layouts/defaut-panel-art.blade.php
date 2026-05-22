<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pixel Artists</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="http://localhost:5173/resources/css/app.css">
    

</head>
<body>
<header>
    @yield('header')
</header>
<div class="container">
<aside class="sidebar">
            @yield('sidebar')
</aside>
<main>
    @include('def-artist-panel')
    @yield('content')
</main>
</div>
<footer>
    @yield('footer')
</footer>
</body> 
</html>