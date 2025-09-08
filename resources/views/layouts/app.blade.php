<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Perpustakaan BKK - Purwodadi')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/documents.css') }}" rel="stylesheet">
    
    <style>
        .sidebar {
            min-height: calc(100vh - 56px);
            background-color: #f8f9fa;
            border-right: 1px solid #dee2e6;
        }
        .main-content {
            min-height: calc(100vh - 56px);
        }
        .document-card {
            transition: transform 0.2s;
            border: 1px solid #e9ecef;
        }
        .document-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .search-box {
            position: relative;
        }
        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-top: none;
            max-height: 300px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
        }
        .navbar-brand {
            font-weight: bold;
            color: white !important;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            font-size: 1.4rem;
        }
        
        .navbar .nav-link {
            color: white !important;
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }
        
        .navbar .nav-link:hover {
            color: #FFD700 !important;
            transform: translateY(-1px);
        }
        
        .navbar .nav-link button:hover {
            color: #FFD700 !important;
            transform: translateY(-1px);
        }
        
        .navbar .dropdown-menu {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border: none;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            min-width: 200px;
            right: 0 !important;
            left: auto !important;
            transform: translateX(0) !important;
            position: absolute !important;
        }
        
        .navbar .dropdown {
            position: relative;
        }
        
        .navbar .badge {
            background: linear-gradient(45deg, #FFD700, #FFA500) !important;
            color: #8B0000 !important;
            font-weight: bold;
        }
        .footer {
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
            margin-top: auto;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100" style="padding-top: 76px; padding-bottom: 76px; overflow-x: hidden;">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top" style="z-index: 1000; background: linear-gradient(135deg, #007BFF 0%, #0056B3 100%); box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('documents.index') }}">
                <img src="{{ asset('images/bkk-logo.png') }}" alt="BKK Purwodadi" height="40" class="me-2">
                <span>Perpustakaan BKK</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('documents.index') }}">Dokumen</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav ms-auto">
                    @auth
                        @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                                @csrf
                                <button type="submit" class="nav-link text-white" style="border: none; background: none; text-shadow: 1px 1px 2px rgba(0,0,0,0.3); font-weight: 600; transition: all 0.3s ease;">
                                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                        @endif
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-user-shield me-1"></i>Admin Login
                        </a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid flex-grow-1">
        <div class="row h-100">
            @hasSection('sidebar')
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar p-3">
                    @yield('sidebar')
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @yield('content')
                </div>
            </div>
            @else
            <!-- Full Width Content -->
            <div class="col-12 px-0">
                <div class="main-content p-0" style="position: relative; z-index: 1;">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mx-4 mt-4" style="position: relative; z-index: 10;">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mx-4 mt-4" style="position: relative; z-index: 10;">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @yield('content')
                </div>
            </div>
            @endif
        </div>
    </div>


    <!-- Footer -->
    <footer class="footer py-3 mt-auto fixed-bottom" style="z-index: 1000; background: linear-gradient(135deg, #007BFF 0%, #0056B3 100%); border-top: 1px solid #0056B3;">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-4 d-flex align-items-center">
                    <img src="{{ asset('images/bkk-logo.png') }}" alt="BKK Purwodadi" height="30" class="me-2">
                </div>
                <div class="col-md-4 text-center">
                    <span class="text-white">© {{ date('Y') }} BKK Purwodadi. All rights reserved.</span>
                </div>
                <div class="col-md-4 text-end">
                    <span class="text-white">Sistem Manajemen Dokumen v1.0</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    
    <script>
        // Set CSRF token for AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        // Auto dismiss alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    </script>
    
    @yield('scripts')
</body>
</html>