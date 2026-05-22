<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GBV Awareness Malaysia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="/">GBV Malaysia</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/whatis">What Is</a></li>
        <li class="nav-item"><a class="nav-link" href="/law">Law Enforcement</a></li>
        <li class="nav-item"><a class="nav-link" href="/enforcer">Enforcer & Hotline</a></li>
        <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-5">
    @yield('content')
</div>
<footer class="bg-dark text-white text-center p-3 mt-5">
    &copy; 2025 GBV Awareness Malaysia
</footer>
</body>
</html>