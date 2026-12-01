<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'IT0049 POS')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <header class="topbar">
        <div class="inner">
            <a class="brand" href="{{ url('/') }}">
                <span class="dot">POS</span>
                IT0049 POS
            </a>
            <a class="nav-link {{ request()->is('products*') ? 'active' : '' }}" href="{{ url('/products') }}">Products</a>
            <a class="nav-link {{ request()->is('customers*') ? 'active' : '' }}" href="{{ url('/customers') }}">Customers</a>
            <a class="nav-link {{ request()->is('users*') ? 'active' : '' }}" href="{{ url('/users') }}">Users</a>
            <a class="nav-link {{ request()->is('sales') ? 'active' : '' }}" href="{{ url('/sales') }}">Sales History</a>
            <a class="nav-link cta {{ request()->is('sales/create') ? 'active' : '' }}" href="{{ url('/sales/create') }}">+ Record Sale</a>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>

</html>
