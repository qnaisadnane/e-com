@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="bg-white">
    <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
        <div class="lg:grid lg:grid-cols-2 lg:gap-x-8 lg:items-start">
            <!-- Image gallery -->
            <div class="flex flex-col-reverse">
                <div class="w-full aspect-w-1 aspect-h-1">
                    <img src="{{ asset($product->image_path) }}" 
                         onerror="this.src='https://images.unsplash.com/photo-1591047139829-d91aecb6caea?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80'" 
                         alt="{{ $product->name }}" 
                         class="w-full h-full object-center object-cover sm:rounded-lg shadow-lg">
                </div>
            </div>

            <!-- Product info -->
            <div class="mt-10 px-4 sm:px-0 sm:mt-16 lg:mt-0">
                <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">{{ $product->name }}</h1>

                <div class="mt-3">
                    <h2 class="sr-only">Product information</h2>
                    <p class="text-4xl text-gray-900 font-bold">${{ $product->price }}</p>
                </div>

                <div class="mt-6">
                    <h3 class="sr-only">{{ __('Description') }}</h3>
                    <div class="text-base text-gray-700 space-y-6">
                        <p>{{ $product->description }}</p>
                    </div>
                </div>

                <div class="mt-10 flex sm:flex-col1">
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-1">
                        @csrf
                        <div class="flex space-x-4 rtl:space-x-reverse">
                            <button type="submit" class="flex-1 bg-indigo-600 border border-transparent rounded-md py-3 px-8 flex items-center justify-center text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-50 focus:ring-indigo-500 sm:w-full transition-transform transform hover:-translate-y-1 shadow-lg">
                                {{ __('Add to Cart') }}
                            </button>
                        </div>
                    </form>
                </div>

                <div class="mt-8 border-t border-gray-200 pt-8">
                    <h3 class="text-sm font-medium text-gray-900">{{ __('Related Products') }}</h3>
                    <!-- Placeholder for related products -->
                     <p class="mt-2 text-sm text-gray-500">More items from this category coming soon.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
