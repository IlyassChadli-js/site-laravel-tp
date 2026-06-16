<!DOCTYPE html>
<html lang="fr">
<head>
 <meta charset="UTF-8">
 <title>@yield('title')</title>
 <style>
 body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
 header, footer { background-color: #f4f4f4; padding: 10px; text-align: center; }
 main { padding: 20px; }
 footer p { margin: 0; font-size: 14px; color: #555; }
</style>
</head>
<body>
 <header>
 @include('partials.header')
 </header>
 <main>
 @yield('content')
 </main>
 <footer>
 <p>&copy; {{ date('Y') }} Mon Site</p>
 </footer>
</body>
</html>
