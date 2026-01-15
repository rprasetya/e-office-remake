<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'E-OFFICE FT')</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
  class="bg-gray-100 flex items-center justify-center min-h-screen font-sans antialiased selection:bg-primary-500/30 selection:text-primary-900">

  @yield('content')

</body>

</html>
