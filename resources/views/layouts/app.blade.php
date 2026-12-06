<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Site' }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.ts'])
</head>
<body>
  @include('partials.nav')

  <main class="page-content">
    <h1>@yield('heading', $title ?? 'Site')</h1>
    @yield('content')
  </main>
</body>
</html>