<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Styles -->
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
    <!-- If using Laravel Mix instead of Vite: -->
    <!-- <link href="{{ mix('css/app.css') }}" rel="stylesheet"> -->
</head>
<body>
    <div id="app">
        @if (session('success'))
            <div class="alert alert-success text-center mb-0" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <!-- Guest Links -->
                        @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('about') }}">About</a>
                        </li>
                        @endguest
                        <!-- Auth Links -->
                        
                        @auth
                         
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('staff') }}">Staff</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('create') }}">Create Form</a>
                        </li>
                        
                        <span class="navbar-text">
                          Hi there, {{ Auth::user()->name }}
                        </span>
                    </ul>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light me-2">Logout</button>
            </form>
            @endauth
        </nav>

        <!-- Main Content -->
        <main class="py-4">
            <div class="container">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <!-- Already included via Vite/Laravel Mix -->
</body>
</html>