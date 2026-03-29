<!DOCTYPE html>
<html>
<head>
    <title>Pharmacy System</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        nav a { margin-right: 15px; text-decoration: none; }
        .active { font-weight: bold; color: red; }
    </style>
</head>
<body>

<nav>
    <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
    <a href="/medicines/create" class="{{ request()->is('medicines/create') ? 'active' : '' }}">Add Medicine</a>
    <a href="/medicines" class="{{ request()->is('medicines') ? 'active' : '' }}">View Medicines</a>
</nav>

<hr>

@yield('content')

</body>
</html>