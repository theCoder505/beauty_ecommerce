@extends('admin.layouts.app')
@section('title', 'Edit Offer')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="offerForm({
    applyTo: '{{ old('apply_to', $offer->apply_to) }}',
    offerType: '{{ old('offer_type', $offer->offer_type) }}',
    discountType: '{{ old('discount_type', $offer->discount_type) }}'
})">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-gray-500 mb-1">
                <a href="{{ route('admin.offers.index') }}" class="hover:text-brand-700">Offers &amp; Special Offers</a>
                <span>/</span>
                <span>Edit</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Offer: {{ $offer->title }}</h1>
        </div>
        <a href="{{ route('admin.offers.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
            ← Back to List
        </a>
    </div>

    @if(isset($errors) && $errors->any())
    <div class="bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 rounded-2xl p-4 text-xs space-y-1">
        <p class="font-bold">Please correct the following errors:</p>
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.offers.update', $offer) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        @include('admin.offers.partials.form')

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.offers.index') }}" class="px-6 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                Cancel
            </a>
            <button type="submit" class="px-8 py-2.5 rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-sm font-bold shadow-md transition">
                Update Offer
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function offerForm(config) {
    return {
        applyTo: config.applyTo || 'specific',
        offerType: config.offerType || 'discount',
        discountType: config.discountType || 'percentage',
        productSearch: '',
        selectedCount: 0,
        init() {
            this.updateCount();
        },
        updateCount() {
            this.selectedCount = this.$el.querySelectorAll('.offer-product-checkbox:checked').length;
        },
        toggleAllVisible(checked) {
            this.$el.querySelectorAll('.offer-product-row').forEach(row => {
                if (!checked || row.style.display !== 'none') {
                    const cb = row.querySelector('.offer-product-checkbox');
                    if (cb) cb.checked = checked;
                }
            });
            this.updateCount();
        }
    };
}
</script>
@endpush
@endsection
