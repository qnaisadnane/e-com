@extends('layouts.app')

@section('title', __('Cart'))

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-8">{{ __('Cart') }}</h1>

        @if(count($cartItems) > 0)
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Cart Items -->
            <div class="lg:w-2/3">
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <ul class="divide-y divide-gray-200">
                        @foreach($cartItems as $item)
                        <li class="p-6 flex flex-col sm:flex-row items-center sm:items-start">
                            <div class="flex-shrink-0 w-24 h-24 border border-gray-200 rounded-md overflow-hidden">
                                <img src="{{ asset($item['product']->image_path) }}" 
                                     onerror="this.src='https://images.unsplash.com/photo-1591047139829-d91aecb6caea?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=80'" 
                                     alt="{{ $item['product']->name }}" 
                                     class="w-full h-full object-center object-cover">
                            </div>

                            <div class="flex-1 sm:ml-6 rtl:sm:mr-6 rtl:sm:ml-0 flex flex-col justify-between w-full mt-4 sm:mt-0">
                                <div class="relative pr-9 sm:grid sm:grid-cols-2 sm:gap-x-6 sm:pr-0">
                                    <div>
                                        <div class="flex justify-between">
                                            <h3 class="text-lg">
                                                <a href="{{ route('shop.show', $item['product']) }}" class="font-medium text-gray-700 hover:text-gray-800">
                                                    {{ $item['product']->name }}
                                                </a>
                                            </h3>
                                        </div>
                                        <p class="mt-1 text-sm font-medium text-gray-900">${{ $item['product']->price }}</p>
                                    </div>

                                    <div class="mt-4 sm:mt-0 sm:pr-9">
                                        <form action="{{ route('cart.update', $item['product']->id) }}" method="POST" class="flex items-center">
                                            @csrf
                                            <label for="quantity-{{ $item['product']->id }}" class="sr-only">{{ __('Quantity') }}</label>
                                            <select id="quantity-{{ $item['product']->id }}" name="quantity" onchange="this.form.submit()" class="max-w-full rounded-md border border-gray-300 py-1.5 text-base leading-5 font-medium text-gray-700 text-left shadow-sm focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                @for($i = 1; $i <= 10; $i++)
                                                    <option value="{{ $i }}" {{ $item['quantity'] == $i ? 'selected' : '' }}>{{ $i }}</option>
                                                @endfor
                                                <option value="0">{{ __('Remove') }}</option>
                                            </select>
                                        </form>

                                        <div class="absolute top-0 right-0">
                                            <a href="{{ route('cart.remove', $item['product']->id) }}" class="-m-2 p-2 inline-flex text-gray-400 hover:text-gray-500">
                                                <span class="sr-only">Remove</span>
                                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <p class="mt-4 flex text-sm text-gray-700 space-x-2">
                                    <span>Subtotal:</span>
                                    <span class="font-bold">${{ number_format($item['subtotal'], 2) }}</span>
                                </p>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:w-1/3">
                <div class="bg-white rounded-lg shadow-lg p-6 sticky top-24">
                    <h2 class="text-lg font-medium text-gray-900">{{ __('Order Summary') }}</h2>
                    <dl class="mt-6 space-y-4">
                        <div class="flex items-center justify-between border-t border-gray-200 pt-4">
                            <dt class="text-base font-medium text-gray-900">{{ __('Total') }}</dt>
                            <dd class="text-base font-medium text-gray-900">${{ number_format($total, 2) }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <a href="{{ route('checkout.index') }}" class="w-full bg-indigo-600 border border-transparent rounded-md shadow-sm py-3 px-4 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-50 focus:ring-indigo-500 flex justify-center items-center transition-colors">
                            {{ __('Checkout') }}
                        </a>
                    </div>
                     <div class="mt-4 text-center">
                         <a href="{{ route('shop.index') }}" class="text-indigo-600 hover:text-indigo-500 font-medium text-sm">
                             {{ __('Continue Shopping') }}
                         </a>
                     </div>
                </div>
            </div>
        </div>
        @else
            <div class="text-center py-24 bg-white rounded-lg shadow">
                <svg class="mx-auto h-24 w-24 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">{{ __('Empty Cart') }}</h3>
                <p class="mt-1 text-gray-500">{{ __('Looking for inspiration?') }}</p>
                <div class="mt-6">
                    <a href="{{ route('shop.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        {{ __('Continue Shopping') }}
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
