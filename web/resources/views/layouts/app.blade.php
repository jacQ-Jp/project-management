<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Project Management</title>

    <!-- Google Fonts - Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: ['class', '[data-theme="dark"]'],
            theme: {
                extend: {
                    colors: {
                        // Custom colors for light/dark theme
                    }
                }
            }
        }
    </script>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        
        /* ========================================
           ULTRA MODERN DARK THEME 
           Consistency across all environments
           ======================================== */
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* BODY - Deep Dark with Animated Gradient */
        html, body {
            background: #0a0e1a !important;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(147, 51, 234, 0.08) 0%, transparent 50%),
                linear-gradient(135deg, #0a0e1a 0%, #0f172a 50%, #1e1b4b 100%) !important;
            background-attachment: fixed !important;
            color: #f8fafc !important;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
            min-height: 100vh !important;
            overflow-x: hidden !important;
        }
        
        /* SIDEBAR - Ultra Modern with Blur */
        aside.sidebar,
        .sidebar,
        aside {
            background: rgba(15, 23, 42, 0.85) !important;
            backdrop-filter: blur(20px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(20px) saturate(180%) !important;
            border-right: 1px solid rgba(59, 130, 246, 0.2) !important;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.3) !important;
        }
        
        /* Sidebar Logo/Title with Neon Effect */
        .sidebar .navbar-brand,
        .sidebar h1,
        aside h1 {
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 50%, #818cf8 100%) !important;
            -webkit-background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
            background-clip: text !important;
            filter: drop-shadow(0 0 10px rgba(59, 130, 246, 0.5)) !important;
            animation: pulse-glow 3s ease-in-out infinite !important;
        }
        
        @keyframes pulse-glow {
            0%, 100% { filter: drop-shadow(0 0 10px rgba(59, 130, 246, 0.5)); }
            50% { filter: drop-shadow(0 0 20px rgba(59, 130, 246, 0.8)); }
        }
        
        /* HEADER/NAVBAR - Glass Morphism */
        header.navbar-dark,
        header {
            background: rgba(15, 23, 42, 0.85) !important;
            backdrop-filter: blur(20px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(20px) saturate(180%) !important;
            border-bottom: 1px solid rgba(59, 130, 246, 0.2) !important;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.2) !important;
        }
        
        /* MAIN CONTENT */
        main {
            background: transparent !important;
        }
        
        /* CARDS - Frosted Glass Effect */
        .card,
        .bg-gray-800,
        .bg-gray-800\/50,
        [class*="bg-gray-8"],
        .bg-gray-700 {
            background: rgba(30, 41, 59, 0.7) !important;
            backdrop-filter: blur(16px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(16px) saturate(180%) !important;
            border: 1px solid rgba(71, 85, 105, 0.3) !important;
            border-radius: 1rem !important;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3) !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }
        
        .card:hover,
        .bg-gray-800:hover {
            background: rgba(30, 41, 59, 0.85) !important;
            border-color: rgba(59, 130, 246, 0.4) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 12px 40px rgba(59, 130, 246, 0.2) !important;
        }
        
        /* TEXT GRADIENT - Vivid and Eye-catching */
        .text-gradient,
        h2.text-gradient,
        header h2 {
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 50%, #818cf8 100%) !important;
            -webkit-background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
            background-clip: text !important;
            font-weight: 700 !important;
            position: relative !important;
        }
        
        /* Add subtle glow to gradient text */
        .text-gradient::after,
        h2.text-gradient::after {
            content: attr(data-text);
            position: absolute;
            left: 0;
            top: 0;
            z-index: -1;
            filter: blur(10px);
            opacity: 0.5;
        }
        
        /* TEXT COLORS - Enhanced Contrast */
        h1, h2, h3, h4, h5, h6 {
            color: #f8fafc !important;
            font-weight: 600 !important;
        }
        
        .text-white {
            color: #f8fafc !important;
        }
        
        .text-gray-300 {
            color: #cbd5e1 !important;
        }
        
        .text-gray-400 {
            color: #94a3b8 !important;
        }
        
        .text-gray-500 {
            color: #64748b !important;
        }
        
        /* BUTTONS - 3D Effect with Glow */
        .btn-primary,
        .bg-blue-600,
        button.bg-blue-600,
        a.bg-blue-600 {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
            border: none !important;
            color: white !important;
            box-shadow: 0 4px 14px rgba(59, 130, 246, 0.4) !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            position: relative !important;
            overflow: hidden !important;
        }
        
        .btn-primary::before,
        .bg-blue-600::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-primary:hover::before,
        .bg-blue-600:hover::before {
            left: 100%;
        }
        
        .btn-primary:hover,
        .bg-blue-600:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 24px rgba(59, 130, 246, 0.6) !important;
        }
        
        .btn-primary:active,
        .bg-blue-600:active {
            transform: translateY(0) !important;
        }
        
        /* FORMS - Sleek Input Fields */
        input,
        select,
        textarea {
            background: rgba(30, 41, 59, 0.8) !important;
            border: 1.5px solid rgba(71, 85, 105, 0.5) !important;
            color: #f8fafc !important;
            transition: all 0.3s ease !important;
        }
        
        input:focus,
        select:focus,
        textarea:focus {
            background: rgba(30, 41, 59, 0.95) !important;
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15) !important;
            outline: none !important;
        }
        
        input::placeholder,
        textarea::placeholder {
            color: #64748b !important;
        }
        
        /* TABLES - Modern & Clean */
        table {
            background: rgba(30, 41, 59, 0.6) !important;
            color: #f8fafc !important;
            border-radius: 0.75rem !important;
            overflow: hidden !important;
        }
        
        thead {
            background: rgba(30, 41, 59, 0.95) !important;
            border-bottom: 2px solid rgba(59, 130, 246, 0.4) !important;
        }
        
        thead th {
            color: #60a5fa !important;
            font-weight: 600 !important;
            text-transform: uppercase !important;
            font-size: 0.75rem !important;
            letter-spacing: 0.05em !important;
        }
        
        tbody tr {
            border-bottom: 1px solid rgba(71, 85, 105, 0.2) !important;
            transition: all 0.2s ease !important;
        }
        
        tbody tr:hover {
            background: rgba(59, 130, 246, 0.1) !important;
            transform: scale(1.01) !important;
        }
        
        /* ROUNDED BORDERS */
        .rounded-xl {
            border-radius: 1rem !important;
        }
        
        .rounded-lg {
            border-radius: 0.75rem !important;
        }
        
        /* SHADOWS - Enhanced Depth */
        .shadow-xl {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 
                        0 10px 10px -5px rgba(0, 0, 0, 0.3),
                        0 0 40px rgba(59, 130, 246, 0.1) !important;
        }
        
        .shadow-lg {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3),
                        0 4px 6px -2px rgba(0, 0, 0, 0.2) !important;
        }
        
        /* SCROLLBAR - Styled */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.5);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        }
        
        /* BADGE COLORS */
        .bg-green-600 {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        }
        
        .bg-yellow-600 {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
        }
        
        .bg-red-600 {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
        }
        
        .bg-purple-600 {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%) !important;
        }
        
        /* FADE IN ANIMATIONS */
        .fade-in {
            animation: fadeIn 0.5s ease-in !important;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Critical CSS - Inline untuk memastikan tampil */
        :root {
            --bg-primary: #0f172a;
            --bg-secondary: #1e293b;
            --bg-tertiary: #334155;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --border-color: #334155;
            --accent-blue: #3b82f6;
            --accent-purple: #8b5cf6;
        }
        
        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        
        .sidebar {
            background-color: var(--bg-secondary);
            border-right: 1px solid var(--border-color);
        }
        
        .bg-gray-800 {
            background-color: var(--bg-secondary) !important;
        }
        
        .bg-gray-900 {
            background-color: var(--bg-primary) !important;
        }
        
        .text-white {
            color: var(--text-primary) !important;
        }
        
        .text-gray-400 {
            color: var(--text-secondary) !important;
        }
        
        .border-gray-700 {
            border-color: var(--border-color) !important;
        }
        
        /* Chart.js fixes */
        canvas {
            max-width: 100% !important;
            height: auto !important;
        }
        
        /* Global Responsive Styles */
        * {
            box-sizing: border-box;
        }
        
        /* Mobile First - Base styles for mobile */
        @media (max-width: 640px) {
            /* Typography */
            h1 { font-size: 1.5rem !important; }
            h2 { font-size: 1.25rem !important; }
            h3 { font-size: 1.1rem !important; }
            
            /* Spacing */
            .p-6 { padding: 1rem !important; }
            .px-6 { padding-left: 1rem !important; padding-right: 1rem !important; }
            .py-6 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
            
            /* Grid & Flex */
            .grid { grid-template-columns: 1fr !important; }
            .gap-6 { gap: 1rem !important; }
            
            /* Tables */
            table { font-size: 0.875rem; }
            .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
            
            /* Cards */
            .rounded-xl { border-radius: 0.75rem !important; }
            
            /* Buttons */
            .btn { padding: 0.5rem 1rem !important; font-size: 0.875rem !important; }
            
            /* Forms */
            input, select, textarea { font-size: 16px !important; } /* Prevent zoom on iOS */
            
            /* Hide overflow text */
            .truncate-mobile { 
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
        }
        
        /* Tablet - 641px to 1024px */
        @media (min-width: 641px) and (max-width: 1024px) {
            .grid-cols-2 { grid-template-columns: repeat(2, 1fr) !important; }
            .grid-cols-3 { grid-template-columns: repeat(2, 1fr) !important; }
            .grid-cols-4 { grid-template-columns: repeat(2, 1fr) !important; }
            
            /* Adjust spacing */
            .gap-6 { gap: 1.5rem !important; }
            .p-6 { padding: 1.5rem !important; }
        }
        
        /* Laptop - 1025px and above */
        @media (min-width: 1025px) {
            /* Keep default styles */
        }
        
        /* Mobile menu improvements */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            #mobile-menu { z-index: 9999; }
            
            /* Stack elements vertically on mobile */
            .flex-col-mobile { flex-direction: column !important; }
            .w-full-mobile { width: 100% !important; }
            
            /* Reduce padding on mobile */
            main { padding: 1rem !important; }
            
            /* Modal adjustments */
            .modal-dialog { margin: 0.5rem !important; max-width: calc(100% - 1rem) !important; }
        }
        
        /* Landscape phone adjustments */
        @media (max-width: 896px) and (orientation: landscape) {
            .fixed.top-20 { top: 4rem !important; }
            main { padding-top: 0.5rem !important; }
        }
        
        /* Touch-friendly tap targets */
        @media (pointer: coarse) {
            button, a, input[type="checkbox"], input[type="radio"] {
                min-height: 44px;
                min-width: 44px;
            }
        }
        
        /* Print styles */
        @media print {
            .no-print, .sidebar, header, .mobile-menu, button {
                display: none !important;
            }
            main {
                padding: 0 !important;
                overflow: visible !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
@php
$user = Auth::user();
$role = $user ? $user->role : 'member';

if ($role !== 'admin' && $user) {
    $isLead = \App\Models\ProjectMember::where('user_id', $user->user_id)
        ->whereRaw('LOWER(role) = ?', ['lead'])
        ->exists();

    if ($isLead) {
        $role = 'lead';
    }
}
@endphp
<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="sidebar w-64 flex-shrink-0 hidden md:block bg-gray-800 text-white">
        <div class="flex flex-col h-full">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-700/30">
                <h1 class="navbar-brand text-2xl mb-2">
                    {{ ucfirst(Auth::user()->role) }} Panel
                </h1>
                <p class="text-sm" style="color: var(--text-secondary)">{{ Auth::user()->name }}</p>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 py-4 overflow-y-auto">
                @if($role === 'admin')
                    @include('partials.sidebar-admin')
                @elseif($role === 'lead')
                    @include('partials.sidebar-lead')
                @elseif(Auth::user()->role === 'developer')
                    @include('partials.sidebar-dev')
                @elseif(Auth::user()->role === 'designer')
                    @include('partials.sidebar-designer')
                @else
                    @include('partials.sidebar-member')
                @endif
            </nav>

            <!-- Logout -->
            <div class="p-4 border-t border-gray-700/30">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-red-400 hover:bg-red-600/20 border border-red-500/30 transition-all">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Header -->
        <header class="navbar-dark p-4 md:p-6 bg-gray-900 relative z-[40] shadow-lg">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <button id="mobile-menu-btn" class="text-gray-400 hover:text-white md:hidden mr-4">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <div class="fade-in">
                        <h2 class="text-2xl font-bold text-gradient">@yield('title', 'Dashboard')</h2>
                        <p class="text-sm mt-1" style="color: var(--text-secondary)">@yield('subtitle', 'Welcome back!')</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 fade-in">
                    <!-- Include Navbar with Notifications and Profile -->
                    @include('partials.navbar')
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-4 md:p-6">
            <!-- Alerts -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-600/20 border border-green-500/30 rounded-lg text-green-400">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-600/20 border border-red-500/30 rounded-lg text-red-400">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-600/20 border border-red-500/30 rounded-lg text-red-400">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<!-- Mobile Menu -->
<div id="mobile-menu" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40 md:hidden">
    <div class="absolute left-0 top-0 bottom-0 w-64 bg-gray-800 shadow-xl">
        <div class="flex flex-col h-full">
            <div class="p-6 border-b border-gray-700 flex justify-between items-center">
                <h1 class="text-xl font-bold text-white">{{ ucfirst(Auth::user()->role) }} Panel</h1>
                <button id="mobile-menu-close" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                @if($role === 'admin')
                    @include('partials.sidebar-admin')
                @elseif($role === 'lead')
                    @include('partials.sidebar-lead')
                @elseif(Auth::user()->role === 'developer')
                    @include('partials.sidebar-dev')
                @elseif(Auth::user()->role === 'designer')
                    @include('partials.sidebar-designer')
                @else
                    @include('partials.sidebar-member')
                @endif
            </nav>

            <div class="p-4 border-t border-gray-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-red-400 hover:bg-red-600/20 border border-red-500/30">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuClose = document.getElementById('mobile-menu-close');

    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', () => mobileMenu.classList.remove('hidden'));
    }
    if (mobileMenuClose) {
        mobileMenuClose.addEventListener('click', () => mobileMenu.classList.add('hidden'));
    }
    if (mobileMenu) {
        mobileMenu.addEventListener('click', (e) => {
            if (e.target === mobileMenu) mobileMenu.classList.add('hidden');
        });
    }

    // auto-hide alerts
    setTimeout(() => {
        const alerts = document.querySelectorAll('main > div.mb-6');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s, transform 0.5s';
            alert.style.opacity = '0';
            alert.style.transform = 'translateX(100%)';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);

    // sweetalert confirm delete
    window.confirmDelete = function(formId, itemName = 'item') {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: `${itemName} akan dihapus permanen!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#1f2937',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    };

    // toast helper
    window.showToast = function(message, type = 'success') {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: type === 'success' ? '#10b981' : '#ef4444',
            color: '#fff'
        });
        Toast.fire({ icon: type, title: message });
    };

    @if(session('success'))
        showToast('{{ session('success') }}', 'success');
    @endif
    @if(session('error'))
        showToast('{{ session('error') }}', 'error');
    @endif
</script>

@stack('scripts')
</body>
</html>
