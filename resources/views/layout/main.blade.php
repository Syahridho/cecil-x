<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta name="robots" content="noindex, nofollow">
        <meta content="" name="description">
        <meta content="" name="keywords">

        <title>{{ $title }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        
        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <!-- Lucide Icons -->
        <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
        
        <script>
            tailwind.config = {
            theme: {
                extend: {
                fontFamily: {
                    'inter': ['Inter', 'sans-serif'],
                },
                animation: {
                    'fade-in': 'fadeIn 0.5s ease-in-out',
                    'slide-up': 'slideUp 0.5s ease-out',
                    'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                },
                keyframes: {
                    fadeIn: {
                    '0%': { opacity: '0', transform: 'translateY(10px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                    },
                    slideUp: {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                    }
                }
                }
            }
            }
        </script>

        <style>
            body {
            font-family: 'Inter', sans-serif;
            }
            
            .bg-grid {
            background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.05) 1px, transparent 0);
            background-size: 40px 40px;
            }

            .glass-effect {
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            }

            .btn-loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 16px;
            height: 16px;
            margin: -8px 0 0 -8px;
            border: 2px solid transparent;
            border-top-color: currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            }

            @keyframes spin {
            to { transform: rotate(360deg); }
            }

            @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
            }
            
            .animate-blob {
            animation: blob 7s infinite;
            }
            
            .animation-delay-2000 {
            animation-delay: 2s;
            }
            
            .animation-delay-4000 {
            animation-delay: 4s;
            }

            /* Custom scrollbar */
            ::-webkit-scrollbar {
            width: 4px;
            }
            
            ::-webkit-scrollbar-track {
            background: transparent;
            }
            
            ::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 2px;
            }
        </style>

        @include('part.link')


    </head>
    <body class="
        @if(Auth::check())
            @if(Auth::user()->level === 'Administrator')
                admin-layout
            @elseif(Auth::user()->level === 'Petugas')
                petugas-layout
            @else
                masyarakat-layout
            @endif
        @else
            guest-layout
        @endif
    ">
        @include('layout.navbar-new')

        @include('layout.sidebar-new')
        
        @include('sweetalert::alert')

        @yield('content')

        @include('layout.footer-new')

        @include('part.script')
    </body>
</html>


<style>
    /* Default: no padding for all users on mobile */
    body {
        padding-left: 0;
        transition: padding-left 0.3s ease;
    }

    /* Desktop: add padding only for Admin & Petugas */
    @media (min-width: 1024px) {
        body.admin-layout,
        body.petugas-layout {
            padding-left: 18rem;
        }
    }

    /* Ensure Masyarakat & Guest have no padding */
    body.masyarakat-layout,
    body.guest-layout {
        padding-left: 0 !important;
    }
</style>