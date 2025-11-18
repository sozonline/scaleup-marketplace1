<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'ScaleUp Marketplace')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Styles -->
    @vite(['resources/css/app.css'])
    @stack('styles')
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-50">
        <!-- Navigation -->
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="flex-shrink-0 flex items-center">
                            <a href="{{ route('home') }}" class="text-2xl font-bold text-purple-600">ScaleUp</a>
                        </div>
                        <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                            <a href="{{ route('home') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-900 hover:text-gray-700 hover:border-gray-300">Главная</a>
                            <a href="{{ route('franchises.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-900 hover:text-gray-700 hover:border-gray-300">Каталог</a>
                            <a href="{{ route('services') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-900 hover:text-gray-700 hover:border-gray-300">Услуги</a>
                            <a href="{{ route('about') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-900 hover:text-gray-700 hover:border-gray-300">О компании</a>
                            <a href="{{ route('contacts') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-900 hover:text-gray-700 hover:border-gray-300">Контакты</a>
                        </div>
                    </div>
                    
                    <div class="hidden sm:flex sm:items-center sm:ml-6">
                        @auth
                            <div class="ml-3 relative">
                                <div class="flex items-center space-x-4">
                                    @if(auth()->user()->hasRole('admin'))
                                        <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-gray-900">Админ-панель</a>
                                    @elseif(auth()->user()->hasRole('moderator'))
                                        <a href="{{ route('moderator.franchises.index') }}" class="text-gray-700 hover:text-gray-900">Модерация</a>
                                    @elseif(auth()->user()->hasRole('franchisor'))
                                        <a href="{{ route('franchisor.dashboard') }}" class="text-gray-700 hover:text-gray-900">Кабинет франчайзера</a>
                                    @else
                                        <a href="{{ route('investor.dashboard') }}" class="text-gray-700 hover:text-gray-900">Мой кабинет</a>
                                    @endif
                                    
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="text-gray-700 hover:text-gray-900">Выход</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900">Вход</a>
                                <a href="{{ route('register') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">Регистрация</a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Page Content -->
        <main>
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif
            
            @yield('content')
        </main>
        
        <!-- Footer -->
        <footer class="bg-gray-800 text-white mt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <h3 class="text-lg font-bold mb-4">ScaleUp</h3>
                        <p class="text-gray-400">Маркетплейс франшиз</p>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">Навигация</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="{{ route('home') }}" class="hover:text-white">Главная</a></li>
                            <li><a href="{{ route('franchises.index') }}" class="hover:text-white">Каталог</a></li>
                            <li><a href="{{ route('services') }}" class="hover:text-white">Услуги</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">Информация</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="{{ route('about') }}" class="hover:text-white">О компании</a></li>
                            <li><a href="{{ route('contacts') }}" class="hover:text-white">Контакты</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">Контакты</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li>Email: info@scaleup.kz</li>
                            <li>Телефон: +7 (XXX) XXX-XX-XX</li>
                        </ul>
                    </div>
                </div>
                <div class="mt-8 pt-8 border-t border-gray-700 text-center text-gray-400">
                    <p>&copy; {{ date('Y') }} ScaleUp Marketplace. Все права защищены.</p>
                </div>
            </div>
        </footer>
    </div>
    
    <!-- Scripts -->
    @vite(['resources/js/app.js'])
    @stack('scripts')
</body>
</html>

