<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MultiAuth Panel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .sidebar-link { transition: all 0.2s ease; }
        .sidebar-link:hover { transform: translateX(4px); }
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans">

@if(session('auth_user_id'))
<!-- Sidebar Layout -->
<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-64 flex-shrink-0 @yield('sidebar-color', 'bg-gray-900') text-white flex flex-col">
        <div class="p-5 border-b border-white border-opacity-10">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full @yield('avatar-color', 'bg-indigo-500') flex items-center justify-center font-bold text-lg">
                    {{ strtoupper(substr(session('auth_user_name', 'U'), 0, 1)) }}
                </div>
                <div>
                    <p class="font-semibold text-sm leading-tight">{{ session('auth_user_name') }}</p>
                    <p class="text-xs text-gray-400 capitalize">{{ str_replace('superadmin','Super Admin', session('auth_role')) }}</p>
                </div>
            </div>
        </div>
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            @yield('sidebar-links')
        </nav>
        <div class="p-4 border-t border-white border-opacity-10">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-2 text-gray-400 hover:text-white text-sm py-2 px-3 rounded-lg hover:bg-white hover:bg-opacity-10 transition-all">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-500">{{ now()->format('D, M d Y') }}</span>
                @yield('header-actions')
            </div>
        </header>

        <!-- Alerts -->
        <div class="px-6 pt-4">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg mb-4 flex items-center justify-between">
                    <span><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-lg mb-4 flex items-center justify-between">
                    <span><i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">&times;</button>
                </div>
            @endif
        </div>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>
    </div>
</div>
@else
<!-- Guest layout -->
<div class="min-h-screen">
    @yield('content')
</div>
@endif

@stack('scripts')
</body>
</html>
