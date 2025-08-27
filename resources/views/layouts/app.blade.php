<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Laravel App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  
  {{-- Navbar --}}
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ url('/') }}">My App</a>
      <div>
        <a class="nav-link text-light" href="{{ route('posts.index') }}">Posts</a>
      </div>
    </div>
  </nav>

  {{-- Page Content --}}
  <main class="py-4">
    @yield('content')
  </main>

</body>
</html>
