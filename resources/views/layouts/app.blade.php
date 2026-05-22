<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sitri - @yield('title', 'Dashboard')</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f5f3ff',
                            100: '#ede9fe',
                            200: '#ddd6fe',
                            300: '#c4b5fd',
                            400: '#a78bfa',
                            500: '#8b5cf6',
                            600: '#7c3aed',
                            700: '#6d28d9',
                            800: '#5b21b6',
                            900: '#4c1d95',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #e5e7eb;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #c4b5fd;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #a78bfa;
        }
        
        .dark ::-webkit-scrollbar-track {
            background: #1f1f2e;
        }
        .dark ::-webkit-scrollbar-thumb {
            background: #8b5cf6;
        }
        
        .sidebar-transition {
            transition: transform 0.3s ease, width 0.3s ease;
        }
        
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.3s ease-out;
        }
        
        @keyframes slideUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
        
        .mobile-nav-slide {
            animation: slideUp 0.3s ease-out;
        }
        
        * {
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }
        
        .gradient-sitri {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        }
        
        .gradient-sitri-text {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .dark .gradient-sitri {
            background: linear-gradient(135deg, #a855f7 0%, #8b5cf6 100%);
        }
        
        .sidebar-hidden {
            transform: translateX(-100%);
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50 dark:bg-gray-950 font-sans antialiased">
    
    <div class="h-screen flex flex-col overflow-hidden">
        
        @include('components.navbar')
        
        <div class="flex flex-1 overflow-hidden relative">
            
            @include('components.sidebar')
            @include('components.mobile-sidebar')
            
            <div id="mobileSidebarOverlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 hidden transition-all duration-300"></div>
            
            <main id="mainContent" class="flex-1 overflow-y-auto pb-20 lg:pb-0">
                @yield('content')
            </main>
        </div>
        
        @include('components.mobile-bottom-nav')
        
    </div>
    
    @include('components.theme-script')
    
    @stack('scripts')
</body>
</html>