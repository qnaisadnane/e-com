@extends('layouts.app')

@section('title', __('Checkout'))

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-8">{{ __('Checkout') }}</h1>

        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Checkout Form -->
            <div class="lg:w-2/3">
                <div class="bg-white shadow rounded-lg p-6">
                    <h2 class="text-xl font-medium text-gray-900 mb-6">{{ __('Customer Information') }}</h2>
                    <form action="{{ route('order.store') }}" method="POST" id="checkout-form">
                        @csrf
                        <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-8">
                            <div>
                                <label for="customer_name" class="block text-sm font-medium text-gray-700">{{ __('Name') }}</label>
                                <div class="mt-1">
                                    <input type="text" name="customer_name" id="customer_name" autocomplete="given-name" class="py-3 px-4 block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 border-gray-300 rounded-md bg-gray-50" required>
                                </div>
                            </div>

                            <div>
                                <label for="customer_surname" class="block text-sm font-medium text-gray-700">{{ __('Surname') }}</label>
                                <div class="mt-1">
                                    <input type="text" name="customer_surname" id="customer_surname" autocomplete="family-name" class="py-3 px-4 block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 border-gray-300 rounded-md bg-gray-50" required>
                                </div>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="customer_phone" class="block text-sm font-medium text-gray-700">{{ __('Phone') }}</label>
                                <div class="mt-1">
                                    <input type="text" name="customer_phone" id="customer_phone" autocomplete="tel" class="py-3 px-4 block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 border-gray-300 rounded-md bg-gray-50" required>
                                </div>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="customer_address" class="block text-sm font-medium text-gray-700">{{ __('Address') }}</label>
                                <div class="mt-1">
                                    <textarea id="customer_address" name="customer_address" rows="3" class="py-3 px-4 block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 border border-gray-300 rounded-md bg-gray-50" required></textarea>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:w-1/3">
                <div class="bg-white shadow rounded-lg p-6 sticky top-24">
                    <h2 class="text-lg font-medium text-gray-900 mb-4">{{ __('Order Summary') }}</h2>
                    <div class="flow-root">
                        <dl class="-my-4 text-sm divide-y divide-gray-200">
                             <!-- Item list (simplified) -->
                            <div class="py-4 flex items-center justify-between">
                                <dt class="text-gray-600">{{ __('Total') }}</dt>
                                <dd class="font-medium text-gray-900 text-xl">${{ number_format($total, 2) }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-6">
                        <button type="submit" form="checkout-form" class="w-full bg-indigo-600 border border-transparent rounded-md shadow-sm py-3 px-4 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-50 focus:ring-indigo-500 transition-colors">
                            {{ __('Place Order') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
