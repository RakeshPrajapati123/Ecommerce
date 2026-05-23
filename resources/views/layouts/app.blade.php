<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container">

            <a class="navbar-brand" href="/">MyShop</a>

            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto">

                    @if(!auth()->user()->is_admin)

                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/products">Products</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/cart">Cart 🛒</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/my-orders">Orders</a>
                    </li>
                    @endif

                    @auth

                    @if(auth()->user()->is_admin)

                    <li class="nav-item">
                        <a class="nav-link" href="/admin/dashboard">
                            Admin Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/admin/products">
                            Manage Products
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/admin/orders">
                            Manage Orders
                        </a>
                    </li>

                    <li class="nav-item">
                        <span class="nav-link text-warning fw-bold">

                            Welcome Admin,
                            {{ auth()->user()->name }}

                        </span>
                    </li>

                    @else

                    <li class="nav-item">
                        <span class="nav-link text-warning fw-bold">

                            Welcome,
                            {{ auth()->user()->name }}

                        </span>
                    </li>

                    @endif


                    <!-- Logout -->
                    <li class="nav-item ms-2">

                        <form action="{{ route('logout') }}"
                            method="POST">

                            @csrf

                            <button type="submit"
                                class="btn btn-danger btn-sm">

                                Logout

                            </button>

                        </form>

                    </li>

                    @endauth


                    @guest

                    <li class="nav-item">

                        <a class="nav-link"
                            href="{{ route('login') }}">

                            Login

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link"
                            href="{{ route('register') }}">

                            Register

                        </a>

                    </li>

                    @endguest

                </ul>

            </div>

        </div>

    </nav>

    <!-- Success Message -->
    <div class="container mt-3">

        @if(session('success'))

        <div class="alert alert-success text-center">

            {{ session('success') }}

        </div>

        @endif

    </div>

    <!-- Main Content -->
    <main class="py-4">

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>

</html>