<!DOCTYPE html>
<html lang="en" class="layout-wide customizer-hide" data-assets-path="{{ asset('assets/') }}"
    data-template="vertical-menu-template-free">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Admin Dashboard</title>

    <meta name="description" content="">

    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" type="image/x-icon">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/iconify-icons.css') }}">

    {{-- Core CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}">

    {{-- Vendors CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}">

    {{-- Helpers --}}
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>

    {{-- Config --}}
    <script src="{{ asset('assets/js/config.js') }}"></script>
</head>

<body>
    {{-- Layout wrapper --}}
    <div class="layout-wrapper layout-content-navbar layout-without-menu">
        <div class="layout-container">
            {{-- Layout container --}}
            <div class="layout-page">
                {{-- Navbar --}}
                <nav class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
                    id="layout-navbar">
                    <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
                        <ul class="navbar-nav flex-row align-items-center ms-md-auto">
                            {{-- User --}}
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a href="javascript:void(0);" class="nav-link dropdown-toggle hide-arrow p-0"
                                    data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="{{ asset('assets/img/avatars/1.png') }}" alt=""
                                            class="w-px-40 h-auto rounded-circle">
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a href="#" class="dropdown-item">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <img src="{{ asset('assets/img/avatars/1.png') }}"
                                                            alt="" class="w-px-40 h-auto rounded-circle">
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-0">{{ Auth::user()->name }}</h6>
                                                    <small class="text-body-secondary">{{ Auth::user()->role }}
                                                        (Administrator)</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider my-1"></div>
                                    </li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                                            @csrf
                                            <button type="submit"
                                                class="dropdown-item border-0 bg-transparent w-100 text-start">
                                                <i class='icon-base bx bx-power-off icon-md me-3'></i><span>Log
                                                    Out</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                            {{-- /User --}}
                        </ul>
                    </div>
                </nav>
                {{-- /Navbar --}}

                {{-- Content wrapper --}}
                <div class="content-wrapper">
                    {{-- Content --}}
                    <div class="container-xxl flex-grow-1 container-p-y">
                        {{-- Welcome Alert --}}
                        <div class="alert alert-danger">
                            <h4 class="alert-heading">Halo, Admin {{ Auth::user()->name }}! 👑</h4>
                            Selamat datang di Dashboard Administrator. Anda memiliki akses penuh ke sistem.
                        </div>

                        {{-- Stats Cards --}}
                        <div class="row">
                            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div class="card-info">
                                                <p class="card-text">Total Users</p>
                                                <div class="d-flex align-items-end mb-2">
                                                    <h4 class="card-title mb-0 me-2">156</h4>
                                                    <small class="text-success">+12.5%</small>
                                                </div>
                                            </div>
                                            <div class="card-icon">
                                                <span class="badge bg-label-primary rounded p-2">
                                                    <i class="bx bx-user bx-sm"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div class="card-info">
                                                <p class="card-text">Active Sessions</p>
                                                <div class="d-flex align-items-end mb-2">
                                                    <h4 class="card-title mb-0 me-2">42</h4>
                                                    <small class="text-success">+8.2%</small>
                                                </div>
                                            </div>
                                            <div class="card-icon">
                                                <span class="badge bg-label-success rounded p-2">
                                                    <i class="bx bx-check-circle bx-sm"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div class="card-info">
                                                <p class="card-text">System Load</p>
                                                <div class="d-flex align-items-end mb-2">
                                                    <h4 class="card-title mb-0 me-2">68%</h4>
                                                    <small class="text-warning">Optimal</small>
                                                </div>
                                            </div>
                                            <div class="card-icon">
                                                <span class="badge bg-label-warning rounded p-2">
                                                    <i class="bx bx-server bx-sm"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div class="card-info">
                                                <p class="card-text">Revenue</p>
                                                <div class="d-flex align-items-end mb-2">
                                                    <h4 class="card-title mb-0 me-2">$12.5K</h4>
                                                    <small class="text-info">+22.4%</small>
                                                </div>
                                            </div>
                                            <div class="card-icon">
                                                <span class="badge bg-label-info rounded p-2">
                                                    <i class="bx bx-dollar bx-sm"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Quick Actions --}}
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Quick Actions</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-3 col-6">
                                                <a href="javascript:void(0);"
                                                    class="btn btn-outline-primary w-100 h-100 py-3">
                                                    <div class="d-flex flex-column align-items-center">
                                                        <i class="bx bx-user-plus mb-2 fs-2"></i>
                                                        <span>Manage Users</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-md-3 col-6">
                                                <a href="javascript:void(0);"
                                                    class="btn btn-outline-success w-100 h-100 py-3">
                                                    <div class="d-flex flex-column align-items-center">
                                                        <i class="bx bx-cog mb-2 fs-2"></i>
                                                        <span>System Settings</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-md-3 col-6">
                                                <a href="javascript:void(0);"
                                                    class="btn btn-outline-info w-100 h-100 py-3">
                                                    <div class="d-flex flex-column align-items-center">
                                                        <i class="bx bx-chart mb-2 fs-2"></i>
                                                        <span>Analytics</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-md-3 col-6">
                                                <a href="javascript:void(0);"
                                                    class="btn btn-outline-warning w-100 h-100 py-3">
                                                    <div class="d-flex flex-column align-items-center">
                                                        <i class="bx bx-shield mb-2 fs-2"></i>
                                                        <span>Security</span>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Admin Menu --}}
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Administrator Menu</h5>
                            </div>
                            <div class="card-body">
                                <div class="demo-inline-spacing">
                                    <div class="list-group">
                                        <a href="javascript:void(0);"
                                            class="list-group-item list-group-item-action active">
                                            <i class="bx bx-user-plus me-2"></i> User Management
                                        </a>
                                        <a href="javascript:void(0);" class="list-group-item list-group-item-action">
                                            <i class="bx bx-cog me-2"></i> System Settings
                                        </a>
                                        <a href="javascript:void(0);" class="list-group-item list-group-item-action">
                                            <i class="bx bx-chart me-2"></i> Analytics & Reports
                                        </a>
                                        <a href="javascript:void(0);" class="list-group-item list-group-item-action">
                                            <i class="bx bx-shield me-2"></i> Security
                                        </a>
                                        <a href="javascript:void(0);" class="list-group-item list-group-item-action">
                                            <i class="bx bx-data me-2"></i> Database Management
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- /Content --}}
                </div>
                {{-- /Content wrapper --}}
            </div>
            {{-- /Layout container --}}
        </div>
    </div>
    {{-- /Layout wrapper --}}

    {{-- Core JS --}}
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>

    {{-- Main JS --}}
    <script src="{{ asset('assets/js/main.js') }}"></script>

</body>

</html>
