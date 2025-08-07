<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-white text-gray-700 flex flex-col border-r border-gray-200 shadow-lg">
            <!-- Logo -->
            <div class="flex items-center h-20 px-6 font-extrabold text-2xl tracking-wide border-b border-gray-100 uppercase text-[#471eff]">
                ADFOSA<br>FRAGRANCE
            </div>
            <!-- Navigation -->
            <nav class="flex-1 px-2 py-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 py-2 px-4 rounded transition duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-50 text-[#471eff] font-bold border-l-4 border-[#471eff] shadow-sm' : 'hover:bg-gray-100' }}">
                    <span class="material-icons">dashboard</span>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 py-2 px-4 rounded transition duration-200 {{ request()->routeIs('admin.products*') ? 'bg-gray-50 text-[#471eff] font-bold border-l-4 border-[#471eff] shadow-sm' : 'hover:bg-gray-100' }}">
                    <span class="material-icons">inventory_2</span>
                    <span>Products</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 py-2 px-4 rounded transition duration-200 {{ request()->routeIs('admin.orders*') ? 'bg-gray-50 text-[#471eff] font-bold border-l-4 border-[#471eff] shadow-sm' : 'hover:bg-gray-100' }}">
                    <span class="material-icons">shopping_bag</span>
                    <span>Orders</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 py-2 px-4 rounded transition duration-200 {{ request()->routeIs('admin.categories*') ? 'bg-gray-50 text-[#471eff] font-bold border-l-4 border-[#471eff] shadow-sm' : 'hover:bg-gray-100' }}">
                    <span class="material-icons">category</span>
                    <span>Categories</span>
                </a>
                <a href="{{ route('admin.banners.index') }}" class="flex items-center gap-3 py-2 px-4 rounded transition duration-200 {{ request()->routeIs('admin.banners*') ? 'bg-gray-50 text-[#471eff] font-bold border-l-4 border-[#471eff] shadow-sm' : 'hover:bg-gray-100' }}">
                    <span class="material-icons">image</span>
                    <span>Banners</span>
                </a>
                <a href="#" class="flex items-center gap-3 py-2 px-4 rounded transition duration-200 hover:bg-gray-100">
                    <span class="material-icons">group</span>
                    <span>Users</span>
                </a>
                <a href="{{ url('/') }}" class="flex items-center gap-3 py-2 px-4 rounded transition duration-200 hover:bg-gray-100">
                    <span class="material-icons">home</span>
                    <span>Landing Page</span>
                </a>
            </nav>
        </aside>
        <!-- Main Content -->
        <div class="flex-1 ml-64 min-h-screen">
            <!-- Top Navigation -->
            <div class="bg-white shadow-md sticky top-0 z-20">
                <div class="flex justify-end items-center py-4 px-6">
                    <!-- Admin Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2">
                            <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" alt="Admin" class="w-8 h-8 rounded-full">
                            <span class="font-medium">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Main Content Area -->
            <div class="py-6 px-6">
                {{ $slot }}
            </div>
        </div>
    </div>
    @livewireScripts
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
