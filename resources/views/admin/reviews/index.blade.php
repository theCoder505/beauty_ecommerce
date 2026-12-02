@extends('admin.layouts.app')
@section('title', 'Reviews')

@php
    $reviewPhotosMap = $reviews
        ->filter(fn ($rev) => $rev->images->isNotEmpty())
        ->mapWithKeys(fn ($rev) => [
            $rev->id => [
                'id' => $rev->id,
                'productName' => $rev->product?->name ?? 'Deleted Product',
                'userName' => $rev->user?->name ?? 'Guest User',
                'userEmail' => $rev->user?->email ?? '',
                'userAvatar' => $rev->user?->avatar_url ?? ('https://ui-avatars.com/api/?name=' . urlencode('Guest User') . '&background=15803d&color=fff'),
                'rating' => (int) $rev->rating,
                'status' => ucfirst($rev->status),
                'date' => $rev->created_at?->format('M j, Y') ?? '',
                'body' => $rev->body ?? '',
                'images' => $rev->images->map(fn ($img) => [
                    'id' => $img->id,
                    'url' => $img->image_url,
                ])->values()->all(),
            ],
        ]);
@endphp

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 dark:text-white">Product Reviews</h1>
            <p class="text-sm text-gray-500 mt-1">Moderate customer ratings, testimonials, and verified buyer reviews.</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search review text or reviewer..." class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm focus:ring-2 focus:ring-brand-600 focus:outline-none">
            </div>
            <div>
                <select name="status" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm focus:ring-2 focus:ring-brand-600 focus:outline-none">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="rating" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm focus:ring-2 focus:ring-brand-600 focus:outline-none">
                    <option value="">All Ratings</option>
                    @for($r = 5; $r >= 1; $r--)
                        <option value="{{ $r }}" {{ request('rating') == $r ? 'selected' : '' }}>{{ $r }} Stars</option>
                    @endfor
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-4 py-2 rounded-xl transition">Filter</button>
                @if(request()->anyFilled(['search', 'status', 'rating', 'product_id']))
                    <a href="{{ route('admin.reviews.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-xl text-sm transition flex items-center justify-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Reviews Table -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto p-4">
            <table id="reviews-datatable" class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/60 text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-100 dark:border-gray-800">
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">Reviewer</th>
                        <th class="px-6 py-4">Rating</th>
                        <th class="px-6 py-4">Review & Photos</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($reviews as $rev)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition">
                        <td class="px-6 py-4">
                            <span class="font-semibold text-gray-900 dark:text-white block">{{ $rev->product?->name ?? 'Deleted Product' }}</span>
                            <span class="text-xs text-gray-400">{{ $rev->created_at->format('M j, Y') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-gray-900 dark:text-white block">{{ $rev->user?->name ?? 'Guest User' }}</span>
                            <span class="text-xs text-gray-500">{{ $rev->user?->email }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center text-amber-500 text-xs">
                                @for($i = 1; $i <= 5; $i++)
                                    <span>{{ $i <= $rev->rating ? '★' : '☆' }}</span>
                                @endfor
                                <span class="ml-1.5 font-bold text-gray-900 dark:text-white">({{ $rev->rating }})</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 max-w-sm">
                            <p class="text-gray-700 dark:text-gray-300 text-xs line-clamp-3 leading-relaxed">{{ $rev->body }}</p>
                            @if($rev->images->isNotEmpty())
                                <button type="button"
                                    data-review-id="{{ $rev->id }}"
                                    class="js-open-review-photos inline-flex items-center gap-1.5 text-[11px] text-brand-700 hover:text-brand-800 dark:text-brand-400 dark:hover:text-brand-300 bg-brand-50 hover:bg-brand-100 dark:bg-brand-950/40 dark:hover:bg-brand-950/70 border border-brand-200/70 dark:border-brand-800/50 px-2.5 py-1 rounded-lg mt-1.5 font-semibold transition cursor-pointer">
                                    <span>📷 {{ $rev->images->count() }} customer photo(s)</span>
                                </button>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($rev->status === 'approved')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-400">Approved</span>
                            @elseif($rev->status === 'pending')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">Pending</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400">Hidden</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-1.5 whitespace-nowrap">
                            @if($rev->status !== 'approved')
                            <form action="{{ route('admin.reviews.approve', $rev) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 text-green-700 hover:text-green-800 bg-green-50 hover:bg-green-100 dark:bg-green-900/20 dark:hover:bg-green-900/40 rounded-lg transition" title="Approve Review" aria-label="Approve">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </button>
                            </form>
                            @endif
                            @if($rev->status !== 'hidden')
                            <form action="{{ route('admin.reviews.hide', $rev) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 text-gray-700 hover:text-gray-800 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 rounded-lg transition" title="Hide Review" aria-label="Hide">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('admin.reviews.destroy', $rev) }}" method="POST" class="inline" data-confirm="Delete this review permanently?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:hover:bg-red-900/40 rounded-lg transition" title="Delete Review" aria-label="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Customer Review Photos Slider Modal -->
    <div x-data="adminReviewPhotoModal()"
         @open-admin-review-photos.window="open($event.detail.review, $event.detail.index || 0)"
         @keydown.escape.window="if (isOpen) close()"
         @keydown.arrow-left.window="if (isOpen) prev()"
         @keydown.arrow-right.window="if (isOpen) next()"
         x-show="isOpen"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-black/80 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <div class="absolute inset-0" @click="close()"></div>

        <div class="relative w-full max-w-4xl bg-white dark:bg-gray-900 rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[92vh] border border-gray-200 dark:border-gray-800 z-10"
             @click.stop>

            <!-- Top Slider Stage -->
            <div class="relative bg-neutral-950 flex items-center justify-center overflow-hidden select-none min-h-[280px] sm:min-h-[420px] max-h-[58vh]"
                 @touchstart.passive="onTouchStart($event)"
                 @touchend.passive="onTouchEnd($event)">

                <!-- Zoom & Slide Counter Controls -->
                <div class="absolute top-3 left-3 z-20 flex items-center gap-1.5 bg-black/60 backdrop-blur-md text-white px-2.5 py-1.5 rounded-xl border border-white/10 text-xs">
                    <button type="button" @click="zoomOut()" title="Zoom Out" class="p-1 rounded-lg hover:bg-white/20 transition disabled:opacity-30" :disabled="zoom <= minZoom">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                    </button>
                    <span class="font-mono text-xs px-1 text-gray-200" x-text="Math.round(zoom * 100) + '%'"></span>
                    <button type="button" @click="zoomIn()" title="Zoom In" class="p-1 rounded-lg hover:bg-white/20 transition disabled:opacity-30" :disabled="zoom >= maxZoom">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                    <button type="button" @click="resetZoom()" title="Reset Zoom" class="p-1 rounded-lg hover:bg-white/20 transition ml-1 text-gray-300 hover:text-white" :disabled="zoom === 1 && panX === 0 && panY === 0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </button>
                    <template x-if="activeReview?.images && activeReview.images.length > 1">
                        <span class="border-l border-white/20 pl-2 ml-1 text-xs text-gray-300 font-mono" x-text="(activeIndex + 1) + ' / ' + activeReview.images.length"></span>
                    </template>
                </div>

                <!-- Close Button -->
                <div class="absolute top-3 right-3 z-20">
                    <button type="button" @click="close()" class="p-2 rounded-full bg-black/60 hover:bg-black/80 text-white border border-white/10 backdrop-blur-md transition" title="Close" aria-label="Close modal">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Active Slide Image -->
                <div class="w-full h-full flex items-center justify-center p-4 overflow-hidden"
                     @wheel.prevent="onWheel($event)"
                     @mousedown="startPan($event)"
                     @mousemove="doPan($event)"
                     @mouseup="endPan()"
                     @mouseleave="endPan()"
                     @dblclick="toggleZoom()"
                     :class="zoom > 1 ? (isDragging ? 'cursor-grabbing' : 'cursor-grab') : 'cursor-zoom-in'">
                    <template x-if="activeReview && activeReview.images && activeReview.images[activeIndex]">
                        <img :src="activeReview.images[activeIndex].url"
                             :alt="'Customer photo ' + (activeIndex + 1)"
                             class="max-w-full max-h-[52vh] object-contain select-none pointer-events-auto rounded-lg shadow-lg"
                             :style="'transform: scale(' + zoom + ') translate(' + (panX / zoom) + 'px, ' + (panY / zoom) + 'px); transition: ' + (isDragging ? 'none' : 'transform 0.15s ease-out') + ';'"
                             draggable="false">
                    </template>
                </div>

                <!-- Previous Slide Button -->
                <template x-if="activeReview?.images && activeReview.images.length > 1">
                    <button type="button"
                            @click="prev()"
                            class="absolute left-3 top-1/2 -translate-y-1/2 z-20 p-2.5 rounded-full bg-black/60 hover:bg-black/80 text-white border border-white/10 backdrop-blur-md transition"
                            title="Previous Photo"
                            aria-label="Previous photo">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                </template>

                <!-- Next Slide Button -->
                <template x-if="activeReview?.images && activeReview.images.length > 1">
                    <button type="button"
                            @click="next()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 z-20 p-2.5 rounded-full bg-black/60 hover:bg-black/80 text-white border border-white/10 backdrop-blur-md transition"
                            title="Next Photo"
                            aria-label="Next photo">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </template>
            </div>

            <!-- Bottom Review Details & Thumbnail Slider Strip -->
            <div class="p-5 sm:p-6 bg-white dark:bg-gray-900 border-t border-gray-100 dark:border-gray-800 overflow-y-auto">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div class="flex items-center gap-3 min-w-0">
                        <img :src="activeReview?.userAvatar" alt="" class="w-11 h-11 rounded-full object-cover border border-gray-200 dark:border-gray-700 shrink-0">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="font-semibold text-sm sm:text-base text-gray-900 dark:text-white truncate" x-text="activeReview?.userName"></p>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300" x-text="activeReview?.status"></span>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">
                                <span x-text="activeReview?.productName"></span>
                                <span x-show="activeReview?.date"> • <span x-text="activeReview?.date"></span></span>
                            </p>
                        </div>
                    </div>

                    <!-- Rating Stars -->
                    <div class="flex items-center gap-0.5 shrink-0">
                        <template x-for="star in 5" :key="star">
                            <svg class="w-4 h-4 fill-current" :class="star <= (activeReview?.rating || 0) ? 'text-amber-400' : 'text-gray-200 dark:text-gray-700'" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </template>
                    </div>
                </div>

                <div class="mt-3.5">
                    <p x-show="activeReview?.body" x-text="activeReview?.body" class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed break-words"></p>
                    <p x-show="!activeReview?.body" class="text-xs italic text-gray-400">No additional comment provided with this rating.</p>
                </div>

                <template x-if="activeReview?.images && activeReview.images.length > 1">
                    <div class="mt-4 pt-3.5 border-t border-gray-100 dark:border-gray-800 flex items-center gap-2 overflow-x-auto pb-1">
                        <template x-for="(imgItem, imgIdx) in activeReview.images" :key="imgItem.id ?? imgIdx">
                            <button type="button"
                                    @click="selectImage(imgIdx)"
                                    class="relative rounded-xl overflow-hidden border-2 transition-all shrink-0 w-14 h-14 cursor-pointer"
                                    :class="activeIndex === imgIdx ? 'border-brand-600 ring-2 ring-brand-500/30' : 'border-transparent opacity-60 hover:opacity-100'">
                                <img :src="imgItem.url" alt="" class="w-full h-full object-cover">
                            </button>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.adminReviewPhotosMap = @json($reviewPhotosMap);

    window.adminReviewPhotoModal = function() {
        return {
            isOpen: false,
            activeReview: null,
            activeIndex: 0,
            zoom: 1,
            minZoom: 1,
            maxZoom: 3.5,
            panX: 0,
            panY: 0,
            isDragging: false,
            startX: 0,
            startY: 0,
            touchStartX: 0,
            open(reviewData, index = 0) {
                if (!reviewData || !Array.isArray(reviewData.images) || reviewData.images.length === 0) return;
                this.activeReview = reviewData;
                this.activeIndex = (index >= 0 && index < reviewData.images.length) ? index : 0;
                this.resetZoom();
                this.isOpen = true;
                document.body.style.overflow = 'hidden';
            },
            close() {
                this.isOpen = false;
                this.resetZoom();
                document.body.style.overflow = '';
            },
            prev() {
                if (!this.activeReview?.images || this.activeReview.images.length <= 1) return;
                this.activeIndex = (this.activeIndex - 1 + this.activeReview.images.length) % this.activeReview.images.length;
                this.resetZoom();
            },
            next() {
                if (!this.activeReview?.images || this.activeReview.images.length <= 1) return;
                this.activeIndex = (this.activeIndex + 1) % this.activeReview.images.length;
                this.resetZoom();
            },
            selectImage(idx) {
                this.activeIndex = idx;
                this.resetZoom();
            },
            zoomIn() {
                this.zoom = Math.min(this.maxZoom, Math.round((this.zoom + 0.3) * 10) / 10);
            },
            zoomOut() {
                this.zoom = Math.max(this.minZoom, Math.round((this.zoom - 0.3) * 10) / 10);
                if (this.zoom <= 1) this.resetPan();
            },
            toggleZoom() {
                if (this.zoom > 1) {
                    this.resetZoom();
                } else {
                    this.zoom = 2;
                    this.resetPan();
                }
            },
            resetZoom() {
                this.zoom = 1;
                this.resetPan();
            },
            resetPan() {
                this.panX = 0;
                this.panY = 0;
                this.isDragging = false;
            },
            onWheel(e) {
                const delta = e.deltaY < 0 ? 0.25 : -0.25;
                this.zoom = Math.max(this.minZoom, Math.min(this.maxZoom, Math.round((this.zoom + delta) * 100) / 100));
                if (this.zoom <= 1) this.resetPan();
            },
            startPan(e) {
                if (this.zoom <= 1) return;
                this.isDragging = true;
                this.startX = e.clientX - this.panX;
                this.startY = e.clientY - this.panY;
            },
            doPan(e) {
                if (!this.isDragging || this.zoom <= 1) return;
                this.panX = e.clientX - this.startX;
                this.panY = e.clientY - this.startY;
            },
            endPan() {
                this.isDragging = false;
            },
            onTouchStart(e) {
                if (this.zoom > 1 || !e.changedTouches?.length) return;
                this.touchStartX = e.changedTouches[0].screenX;
            },
            onTouchEnd(e) {
                if (this.zoom > 1 || !e.changedTouches?.length) return;
                const diff = e.changedTouches[0].screenX - this.touchStartX;
                if (Math.abs(diff) > 40) {
                    if (diff < 0) this.next();
                    else this.prev();
                }
            }
        };
    };

    $(document).ready(function() {
        $('#reviews-datatable tbody tr td[colspan]').closest('tr').remove();
        $('#reviews-datatable').DataTable({
            pageLength: 10,
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [3, 5] }
            ],
            language: {
                emptyTable: "No reviews found matching your criteria.",
                zeroRecords: "No matching reviews found.",
                search: "_INPUT_",
                searchPlaceholder: "Search reviews...",
                paginate: { previous: "‹ Prev", next: "Next ›" }
            }
        });

        $(document).on('click', '.js-open-review-photos', function() {
            const reviewId = $(this).data('review-id');
            const reviewData = window.adminReviewPhotosMap?.[reviewId];
            if (reviewData) {
                window.dispatchEvent(new CustomEvent('open-admin-review-photos', {
                    detail: { review: reviewData, index: 0 }
                }));
            }
        });
    });
</script>
@endpush

