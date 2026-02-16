@extends('layouts.app')

@section('title', __('Home'))

@section('content')
<!-- Hero Slider -->
<div class="relative bg-gray-100 overflow-hidden h-[400px] md:h-[600px]">
    <!-- Slider Container -->
    <div class="absolute inset-0 flex items-center justify-center">
         <!-- Slide 1 -->
         <div class="absolute inset-0 transition-opacity duration-1000 opacity-100 slide">
            <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Banner 1" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black bg-opacity-20 flex items-center justify-center">
                <div class="text-center text-white p-4">
                    <h2 class="text-4xl md:text-6xl font-bold tracking-tight mb-4 animate-fade-in-up">{{ __('New Collection') }}</h2>
                    <p class="text-lg md:text-xl font-light mb-8">{{ __('Discover the trendiest jackets this winter') }}</p>
                    <a href="{{ route('shop.index') }}" class="inline-block bg-white text-black uppercase font-bold text-sm tracking-widest px-8 py-4 hover:bg-black hover:text-white transition duration-300">
                        {{ __('Shop Now') }}
                    </a>
                </div>
            </div>
         </div>
         
         <!-- Slide 2 -->
         <div class="absolute inset-0 transition-opacity duration-1000 opacity-0 slide">
            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Banner 2" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black bg-opacity-20 flex items-center justify-center">
                <div class="text-center text-white p-4">
                    <h2 class="text-4xl md:text-6xl font-bold tracking-tight mb-4">{{ __('Exclusive Deals') }}</h2>
                    <p class="text-lg md:text-xl font-light mb-8">{{ __('Up to 50% off on selected items') }}</p>
                    <a href="{{ route('shop.index') }}" class="inline-block bg-white text-black uppercase font-bold text-sm tracking-widest px-8 py-4 hover:bg-black hover:text-white transition duration-300">
                        {{ __('View Offers') }}
                    </a>
                </div>
            </div>
         </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.slide');
        let currentSlide = 0;
        
        if (slides.length > 1) {
            setInterval(() => {
                slides[currentSlide].classList.remove('opacity-100');
                slides[currentSlide].classList.add('opacity-0');
                
                currentSlide = (currentSlide + 1) % slides.length;
                
                slides[currentSlide].classList.remove('opacity-0');
                slides[currentSlide].classList.add('opacity-100');
            }, 5000);
        }
    });
</script>

<!-- Features Section (Icons) -->
<div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center divide-y md:divide-y-0 md:divide-x rtl:divide-x-reverse divide-gray-100">
            <div class="p-4">
                <svg class="w-10 h-10 mx-auto text-indigo-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <h4 class="font-bold uppercase text-sm mb-1">{{ __('Free Shipping') }}</h4>
                <p class="text-xs text-gray-500">On all orders over $99</p>
            </div>
            <div class="p-4">
                <svg class="w-10 h-10 mx-auto text-indigo-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <h4 class="font-bold uppercase text-sm mb-1">{{ __('Fast Delivery') }}</h4>
                <p class="text-xs text-gray-500">World wide shipping</p>
            </div>
            <div class="p-4">
                <svg class="w-10 h-10 mx-auto text-indigo-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                <h4 class="font-bold uppercase text-sm mb-1">{{ __('Secure Payment') }}</h4>
                <p class="text-xs text-gray-500">Safe & Fast</p>
            </div>
            <div class="p-4">
                <svg class="w-10 h-10 mx-auto text-indigo-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <h4 class="font-bold uppercase text-sm mb-1">{{ __('24/7 Support') }}</h4>
                <p class="text-xs text-gray-500">Dedicated support</p>
            </div>
        </div>
    </div>
</div>

<!-- Category Banners -->
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="relative h-64 group overflow-hidden cursor-pointer">
                <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="w-full h-full object-cover transition duration-500 group-hover:scale-105" alt="Women">
                <div class="absolute inset-0 bg-black bg-opacity-10 group-hover:bg-opacity-20 transition"></div>
                <div class="absolute bottom-6 left-6 rtl:right-6 rtl:left-auto text-white">
                     <h3 class="text-2xl font-bold uppercase mb-2">{{ __('Women') }}</h3>
                     <span class="text-sm font-semibold underline">{{ __('Shop Now') }}</span>
                </div>
            </div>
            <div class="relative h-64 group overflow-hidden cursor-pointer">
                <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="w-full h-full object-cover transition duration-500 group-hover:scale-105" alt="Accessories">
                 <div class="absolute inset-0 bg-black bg-opacity-10 group-hover:bg-opacity-20 transition"></div>
                <div class="absolute bottom-6 left-6 rtl:right-6 rtl:left-auto text-white">
                     <h3 class="text-2xl font-bold uppercase mb-2">{{ __('Accessories') }}</h3>
                     <span class="text-sm font-semibold underline">{{ __('Shop Now') }}</span>
                </div>
            </div>
            <div class="relative h-64 group overflow-hidden cursor-pointer">
                <img src="https://images.unsplash.com/photo-1519689680058-324335c77eba?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="w-full h-full object-cover transition duration-500 group-hover:scale-105" alt="Men">
                 <div class="absolute inset-0 bg-black bg-opacity-10 group-hover:bg-opacity-20 transition"></div>
                <div class="absolute bottom-6 left-6 rtl:right-6 rtl:left-auto text-white">
                     <h3 class="text-2xl font-bold uppercase mb-2">{{ __('Men') }}</h3>
                     <span class="text-sm font-semibold underline">{{ __('Shop Now') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Products Area -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-10 border-b border-gray-100 pb-4">
            <h2 class="text-2xl font-bold text-gray-900 uppercase tracking-tight">{{ __('Featured Products') }}</h2>
            <a href="{{ route('shop.index') }}" class="text-sm font-medium text-gray-500 hover:text-indigo-600 transition">{{ __('View All') }}</a>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
            <div class="group relative">
                <div class="aspect-w-3 aspect-h-4 bg-gray-100 overflow-hidden rounded-sm relative">
                    <a href="{{ route('shop.show', $product) }}">
                        <img src="{{ asset($product->image_path) }}" 
                             onerror="this.src='https://images.unsplash.com/photo-1591047139829-d91aecb6caea?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80'" 
                             alt="{{ $product->name }}" 
                             class="object-cover w-full h-full transition duration-500 group-hover:scale-105">
                    </a>
                    <!-- Quick Actions -->
                    <div class="absolute top-4 right-4 flex flex-col space-y-2 opacity-0 group-hover:opacity-100 transition duration-300">
                         <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button class="bg-white p-2 text-gray-600 hover:text-black hover:bg-gray-100 shadow-md rounded-full transition" title="Add to Cart">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            </button>
                        </form>
                         <button class="bg-white p-2 text-gray-600 hover:text-black hover:bg-gray-100 shadow-md rounded-full transition" title="View">
                             <a href="{{ route('shop.show', $product) }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                             </a>
                        </button>
                    </div>
                </div>
                <div class="mt-4 text-center">
                    <p class="text-xs text-gray-500 uppercase mb-1">Coats</p>
                    <h3 class="text-sm font-medium text-gray-900 group-hover:text-indigo-600 transition">
                        <a href="{{ route('shop.show', $product) }}">
                            {{ $product->name }}
                        </a>
                    </h3>
                    <p class="mt-1 text-sm font-bold text-gray-900">${{ $product->price }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
