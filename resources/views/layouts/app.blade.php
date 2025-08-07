<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Tailwind CSS CDN v3 -->
    <!-- <script src="https://cdn.tailwindcss.com/3.3.3"></script> -->
     <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css'])
    @livewireStyles
    @stack('styles')
    
        <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireScripts
    @stack('scripts')
    
    <script>
        // Listen for Livewire events to show/hide modals
        document.addEventListener('livewire:init', () => {
            Livewire.on('show-modal', (data) => {
                modalHandlers.showModal(data.modalId);
            });
            
            Livewire.on('hide-modal', (data) => {
                modalHandlers.hideModal(data.modalId);
            });
        });
    </script>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-50">
        @include('layouts.navigation')

        <!-- Livewire Global Notification -->
        <div x-data="{ show: false, type: '', message: '' }"
             x-show="show"
             x-transition
             :class="type === 'success' ? 'bg-green-500' : 'bg-red-500'"
             class="fixed top-4 right-4 z-50 text-white px-6 py-3 rounded-lg shadow-md flex items-center min-w-[200px]"
             style="display: none;"
             x-init="
                window.addEventListener('livewire:success', e => {
                    show = true;
                    type = 'success';
                    message = e.detail.message;
                    setTimeout(() => show = false, 4000);
                });
                window.addEventListener('livewire:error', e => {
                    show = true;
                    type = 'error';
                    message = e.detail.message;
                    setTimeout(() => show = false, 6000);
                });
             "
        >
            <span x-text="message"></span>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        <script>
            document.addEventListener('livewire:init', () => {
                Livewire.on('success', message => {
                    window.dispatchEvent(new CustomEvent('livewire:success', { detail: { message } }));
                });
                Livewire.on('error', message => {
                    window.dispatchEvent(new CustomEvent('livewire:error', { detail: { message } }));
                });
            });
        </script>

        <!-- Page Heading -->
        @if (isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Flash Messages -->
        @if (session()->has('success'))
            <div id="success-message" class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-md">
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div id="error-message" class="fixed top-4 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-md">
                {{ session('error') }}
            </div>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot ?? $content ?? '' }}
        </main>

        <!-- Footer -->
        @include('layouts.footer')
    </div>

    <!-- Livewire Scripts -->
    @livewireScripts
</body>
</html>