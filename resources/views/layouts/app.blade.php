<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>LuxeJackets - @yield('title')</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <style>
            body { font-family: 'Poppins', sans-serif; }
            [dir="rtl"] body { font-family: 'Cairo', sans-serif; }
            
            /* Custom Scrollbar for sleek look */
            ::-webkit-scrollbar { width: 8px; }
            ::-webkit-scrollbar-track { background: #f1f1f1; }
            ::-webkit-scrollbar-thumb { background: #888; border-radius: 4px; }
            ::-webkit-scrollbar-thumb:hover { background: #555; }
        </style>
    </head>
    <body class="bg-white text-gray-800 flex flex-col min-h-screen">
        
        <!-- Top Bar (Black) -->
        <div class="bg-black text-white text-xs py-2">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <div class="flex space-x-4 rtl:space-x-reverse">
                    <span>Call us: +123 456 7890</span>
                    <span class="hidden sm:inline">|</span>
                    <span class="hidden sm:inline">info@luxejackets.com</span>
                </div>
                <div class="flex items-center space-x-4 rtl:space-x-reverse">
                    <!-- Language Switcher -->
                    <div class="relative group cursor-pointer">
                        <div class="flex items-center space-x-1 rtl:space-x-reverse hover:text-gray-300">
                            <span class="uppercase font-semibold">{{ app()->getLocale() }}</span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                        <div class="absolute right-0 rtl:left-0 top-full mt-1 w-24 bg-white text-gray-800 shadow-md rounded-sm hidden group-hover:block z-50 border border-gray-100">
                            <a href="{{ route('lang.switch', 'en') }}" class="block px-3 py-2 hover:bg-gray-50">English</a>
                            <a href="{{ route('lang.switch', 'fr') }}" class="block px-3 py-2 hover:bg-gray-50">Français</a>
                            <a href="{{ route('lang.switch', 'ar') }}" class="block px-3 py-2 hover:bg-gray-50">العربية</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Header (White) -->
        <header class="bg-white py-4 border-b border-gray-100 sticky top-0 z-40 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between">
                    
                    <!-- Search (Left LTR / Right RTL) -->
                    <div class="hidden md:flex flex-1 items-center">
                        <div class="relative w-full max-w-xs">
                            <input type="text" placeholder="{{ __('Search') }}..." class="w-full bg-gray-50 border border-gray-200 rounded-full py-2 px-4 pl-10 rtl:pl-4 rtl:pr-10 text-sm focus:outline-none focus:border-black focus:ring-0 transition-colors">
                            <div class="absolute left-3 rtl:left-auto rtl:right-3 top-2.5 text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Logo (Center) -->
                    <div class="flex-shrink-0 flex justify-center flex-1">
                        <a href="{{ route('home') }}" class="text-3xl font-bold tracking-tighter uppercase">
                            Luxe<span class="font-light">Jackets</span>
                        </a>
                    </div>

                    <!-- Icons (Right LTR / Left RTL) -->
                    <div class="flex-1 flex justify-end items-center space-x-6 rtl:space-x-reverse">
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-black transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </a>
                        <a href="#" class="text-gray-600 hover:text-black transition relative">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        </a>
                        <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-black transition relative group">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            @if(count(session('cart', [])) > 0)
                                <span class="absolute -top-1 -right-1 bg-black text-white text-[10px] font-bold rounded-full h-4 w-4 flex items-center justify-center group-hover:bg-indigo-600 transition-colors">
                                    {{ count(session('cart', [])) }}
                                </span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Navigation Menu (Centered) -->
        <nav class="bg-white border-b border-gray-100 hidden md:block">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-center space-x-8 rtl:space-x-reverse py-3">
                    <a href="{{ route('home') }}" class="text-sm font-medium uppercase tracking-wide text-gray-800 hover:text-indigo-600 transition border-b-2 border-transparent hover:border-indigo-600">{{ __('Home') }}</a>
                    <a href="{{ route('shop.index') }}" class="text-sm font-medium uppercase tracking-wide text-gray-800 hover:text-indigo-600 transition border-b-2 border-transparent hover:border-indigo-600">{{ __('Shop') }}</a>
                    <a href="#" class="text-sm font-medium uppercase tracking-wide text-gray-800 hover:text-indigo-600 transition border-b-2 border-transparent hover:border-indigo-600">{{ __('Men') }}</a>
                    <a href="#" class="text-sm font-medium uppercase tracking-wide text-gray-800 hover:text-indigo-600 transition border-b-2 border-transparent hover:border-indigo-600">{{ __('Women') }}</a>
                    <a href="#" class="text-sm font-medium uppercase tracking-wide text-gray-800 hover:text-indigo-600 transition border-b-2 border-transparent hover:border-indigo-600">{{ __('Accessories') }}</a>
                    <a href="#" class="text-sm font-medium uppercase tracking-wide text-red-600 hover:text-red-700 transition">{{ __('Sale') }}</a>
                </div>
            </div>
        </nav>

        <!-- Mobile Menu Header -->
        <div class="md:hidden bg-white border-b border-gray-200 p-4 flex justify-between items-center">
            <span class="font-bold text-lg">MENU</span>
            <button class="text-gray-600 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>

        <!-- Main Content -->
        <main class="flex-grow">
            @if(session('success'))
                <div class="bg-green-600 text-white text-center py-2 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-600 text-white text-center py-2 text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white pt-16 pb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                    <div class="col-span-1 md:col-span-1">
                        <span class="text-2xl font-bold tracking-tighter uppercase mb-6 block">
                            Luxe<span class="font-light">Jackets</span>
                        </span>
                        <p class="text-gray-400 text-sm leading-relaxed mb-6">
                            {{ __('Premium Quality Winter Collection. Designed for style and comfort.') }}
                        </p>
                        <div class="flex space-x-4 rtl:space-x-reverse">
                            <!-- Social Icons -->
                            <a href="#" class="text-gray-400 hover:text-white"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg></a>
                            <a href="#" class="text-gray-400 hover:text-white"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.072 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg></a>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-white text-sm font-bold uppercase tracking-wider mb-4">{{ __('Shop') }}</h3>
                        <ul class="space-y-3">
                            <li><a href="#" class="text-gray-400 hover:text-white text-sm transition">{{ __('New Arrivals') }}</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white text-sm transition">{{ __('Best Sellers') }}</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white text-sm transition">{{ __('Sale') }}</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-white text-sm font-bold uppercase tracking-wider mb-4">{{ __('Information') }}</h3>
                        <ul class="space-y-3">
                            <li><a href="#" class="text-gray-400 hover:text-white text-sm transition">{{ __('About Us') }}</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white text-sm transition">{{ __('Delivery Information') }}</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white text-sm transition">{{ __('Privacy Policy') }}</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-white text-sm font-bold uppercase tracking-wider mb-4">{{ __('Newsletter') }}</h3>
                        <p class="text-gray-400 text-sm mb-4">Subscribe to receive updates, access to exclusive deals, and more.</p>
                        <div class="flex">
                            <input type="email" placeholder="Enter your email" class="bg-gray-800 border-none text-white text-sm w-full px-4 py-2 rounded-l-sm focus:ring-0">
                            <button class="bg-indigo-600 px-4 py-2 text-sm font-bold uppercase hover:bg-indigo-700 rounded-r-sm">Join</button>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-500 text-xs">&copy; 2026 LuxeJackets. All rights reserved.</p>
                    <div class="flex space-x-2 rtl:space-x-reverse mt-4 md:mt-0">
                        <!-- Payment Icons -->
                        <div class="h-6 w-10 bg-gray-800 rounded"></div>
                        <div class="h-6 w-10 bg-gray-800 rounded"></div>
                        <div class="h-6 w-10 bg-gray-800 rounded"></div>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
