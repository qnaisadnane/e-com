@extends('layouts.app')

@section('title', __('Shop'))

@section('content')
<!-- Page Header -->
<div class="bg-gray-50 py-8 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 uppercase tracking-tight">{{ __('Shop') }}</h1>
        <div class="text-xs text-gray-500 mt-2 flex space-x-2 rtl:space-x-reverse">
            <a href="{{ route('home') }}" class="hover:text-black">Home</a>
            <span>/</span>
            <span>Shop</span>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar -->
        <div class="w-full md:w-1/4">
            <div class="bg-white border border-gray-100 p-6 rounded-sm mb-6">
                <h3 class="text-sm font-bold uppercase mb-4 border-b border-gray-100 pb-2">{{ __('Categories') }}</h3>
                <ul class="space-y-3 text-sm text-gray-600">
                    <li><a href="#" class="hover:text-indigo-600 flex justify-between items-center"><span>Women</span> <span class="text-xs text-gray-400">(12)</span></a></li>
                    <li><a href="#" class="hover:text-indigo-600 flex justify-between items-center"><span>Men</span> <span class="text-xs text-gray-400">(8)</span></a></li>
                    <li><a href="#" class="hover:text-indigo-600 flex justify-between items-center"><span>Accessories</span> <span class="text-xs text-gray-400">(4)</span></a></li>
                </ul>
            </div>
             <div class="bg-white border border-gray-100 p-6 rounded-sm">
                <h3 class="text-sm font-bold uppercase mb-4 border-b border-gray-100 pb-2">{{ __('Price') }}</h3>
                <div class="flex items-center space-x-2 rtl:space-x-reverse">
                    <input type="number" placeholder="Min" class="w-full border-gray-200 text-sm px-2 py-1 focus:ring-black focus:border-black rounded-sm">
                    <span>-</span>
                     <input type="number" placeholder="Max" class="w-full border-gray-200 text-sm px-2 py-1 focus:ring-black focus:border-black rounded-sm">
                </div>
                 <button class="w-full mt-4 bg-black text-white text-xs font-bold uppercase py-2 hover:bg-gray-800 transition">Filter</button>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="w-full md:w-3/4">
            <!-- Toolbar -->
            <div class="flex justify-between items-center mb-6">
                <p class="text-sm text-gray-600">Showing <span class="font-bold text-black">{{ count($products) }}</span> items</p>
                <select class="border-gray-200 text-sm py-1 px-4 focus:ring-black focus:border-black rounded-sm">
                    <option>Default Sorting</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                </select>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-3 gap-6">
                 @foreach($products as $product)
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
                        <p class="text-xs text-gray-500 uppercase mb-1">Jackets</p>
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
</div>
@endsection
