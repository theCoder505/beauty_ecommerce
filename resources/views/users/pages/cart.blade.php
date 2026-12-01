@extends('users.layouts.app')
@php $currency = app(\App\Services\SettingService::class)->get('currency_symbol', '৳'); @endphp
@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
    <h1 class="font-serif text-3xl font-bold text-gray-900 dark:text-white mb-8">Your Cart</h1>
    @if($items->isEmpty())
    <div class="text-center py-24">
        <svg class="w-16 h-16 text-gray-200 dark:text-gray-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        <p class="text-gray-500 font-semibold text-lg mb-4">Your cart is empty</p>
        <a href="{{ route('shop.index') }}" class="bg-[#ff1475] text-white font-semibold px-8 py-3 rounded-full hover:bg-[#e00062] transition">Start Shopping</a>
    </div>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-4">
            @foreach($items as $item)
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 sm:p-5 border border-pink-100 dark:border-gray-700 flex flex-wrap sm:flex-nowrap gap-3 sm:gap-4 items-center">
                <img src="{{ $item->product->thumbnail_url }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl object-cover shrink-0">
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-sm text-gray-900 dark:text-white truncate">{{ $item->product->name }}</p>
                    @if(!empty($item->options_summary))
                        <p class="text-xs font-semibold text-[#e1276f] dark:text-pink-400 mt-0.5">{{ $item->options_summary }}</p>
                    @endif
                    <p class="text-xs text-gray-400 mt-0.5">{{ $item->product->category->name ?? '' }}</p>
                    <p class="text-[#e1276f] dark:text-pink-400 font-bold text-sm mt-1">{{ $currency }}{{ number_format($item->product->current_price) }}</p>
                </div>
                <div class="flex items-center justify-between sm:justify-end gap-3 w-full sm:w-auto pt-2 sm:pt-0 border-t sm:border-t-0 border-pink-50">
                    <div class="flex items-center gap-2 shrink-0">
                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center border border-pink-100 dark:border-gray-600 rounded-lg overflow-hidden text-sm">
                            @csrf @method('PATCH')
                            <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}" class="px-3 py-1.5 sm:py-2 hover:bg-pink-100 dark:hover:bg-gray-700 transition">−</button>
                            <span class="px-3 py-1.5 sm:py-2 font-semibold">{{ $item->quantity }}</span>
                            <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}" class="px-3 py-1.5 sm:py-2 hover:bg-pink-100 dark:hover:bg-gray-700 transition">+</button>
                        </form>
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-600 p-2 transition" aria-label="Remove item">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                    <p class="font-bold text-gray-900 dark:text-white text-sm shrink-0">{{ $currency }}{{ number_format($item->line_total) }}</p>
                </div>
            </div>
            @endforeach
        </div>
        <div>
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-pink-100 dark:border-gray-700 sticky top-20">
                <h2 class="font-semibold text-gray-900 dark:text-white mb-5">Order Summary</h2>
                <div class="space-y-3 text-sm text-gray-600 dark:text-gray-400">
                    <div class="flex justify-between"><span>Subtotal</span><span class="font-semibold text-gray-900 dark:text-white">{{ $currency }}{{ number_format($total) }}</span></div>
                    <div class="flex justify-between"><span>Shipping</span><span class="text-green-600 font-semibold">{{ $total >= 1000 ? 'Free' : $currency.'60' }}</span></div>
                    <div class="border-t border-pink-100 dark:border-gray-700 pt-3 flex justify-between font-bold text-base text-gray-900 dark:text-white">
                        <span>Total</span><span>{{ $currency }}{{ number_format($total + ($total >= 1000 ? 0 : 60)) }}</span>
                    </div>
                </div>
                <a href="{{ route('checkout.index') }}" class="mt-6 block w-full bg-[#ff1475] text-white font-bold py-3.5 rounded-xl text-center hover:bg-[#e00062] transition shadow-lg shadow-pink-900/20">
                    Proceed to Checkout
                </a>
                <a href="{{ route('shop.index') }}" class="mt-3 block text-center text-sm text-[#e1276f] dark:text-pink-400 hover:underline">Continue Shopping</a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

