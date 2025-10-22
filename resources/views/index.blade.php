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
    <div class="container">
<div class="row justify-content-center mt-5">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h1 class="h3 mb-0">Welcome to Laravel with Bootstrap!</h1>
            </div>
            <div class="card-body">
                <p class="lead">This is a sample page using Bootstrap with Laravel.</p>
                
                <!-- Bootstrap Components Example -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="d-flex gap-3 mb-4">
                            <button class="btn btn-primary" data-bs-toggle="tooltip" title="This is a tooltip!">
                                Primary Button
                            </button>
                            <a href="{{ route('create') }}" class="btn btn-outline-secondary">
                                Create Form
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-success">
                                Register
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-info">
                                Login
                            </a>
                        </div>
                    </div>
                </div>
                         
                       

                <!-- Bootstrap Alert -->
                <div class="alert alert-success mt-4" role="alert">
                    <strong>Success!</strong> Bootstrap is working correctly.
                </div>

                <!-- Bootstrap Card Grid -->
                <div class="row mt-4">
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Feature 1</h5>
                                <p class="card-text">Some quick example text for feature one.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Feature 2</h5>
                                <p class="card-text">Some quick example text for feature two.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Feature 3</h5>
                                <p class="card-text">Some quick example text for feature three.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    </div>

</body>
</html>