@extends('admin.layouts.app')
@section('title', 'Product Questions')

@section('content')
<div class="space-y-6" x-data="{
    answerModalOpen: false,
    activeQuestionId: null,
    activeProductName: '',
    activeAskerName: '',
    activeQuestionText: '',
    activeAnswerText: '',
    answerActionUrl: '',
    openAnswerModal(data) {
        this.activeQuestionId = data.id;
        this.activeProductName = data.productName;
        this.activeAskerName = data.askerName;
        this.activeQuestionText = data.question;
        this.activeAnswerText = data.answer || '';
        this.answerActionUrl = data.actionUrl;
        this.answerModalOpen = true;
    },
    closeAnswerModal() {
        this.answerModalOpen = false;
    }
}">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900 dark:text-white">Product Questions (Q&amp;A)</h1>
            <p class="text-sm text-gray-500 mt-1">Answer open customer questions, hide inappropriate posts, or remove questions.</p>
        </div>
        @if($unansweredCount > 0)
        <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 text-amber-800 dark:text-amber-300 text-xs font-semibold">
            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            <span>{{ $unansweredCount }} {{ Str::plural('question', $unansweredCount) }} awaiting answer</span>
        </div>
        @endif
    </div>

    @if(isset($errors) && $errors->any())
    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 rounded-xl p-4 text-sm">
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.questions.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search questions, answers, product, or customer..." class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm focus:ring-2 focus:ring-brand-600 focus:outline-none">
            </div>
            <div>
                <select name="answered" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm focus:ring-2 focus:ring-brand-600 focus:outline-none">
                    <option value="">All Questions</option>
                    <option value="unanswered" {{ request('answered') === 'unanswered' ? 'selected' : '' }}>Unanswered</option>
                    <option value="answered" {{ request('answered') === 'answered' ? 'selected' : '' }}>Answered</option>
                </select>
            </div>
            <div>
                <select name="status" class="w-full px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm focus:ring-2 focus:ring-brand-600 focus:outline-none">
                    <option value="">All Statuses</option>
                    <option value="visible" {{ request('status') === 'visible' ? 'selected' : '' }}>Visible</option>
                    <option value="hidden" {{ request('status') === 'hidden' ? 'selected' : '' }}>Hidden</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-4 py-2 rounded-xl transition">Filter</button>
                @if(request()->anyFilled(['search', 'status', 'answered', 'product_id']))
                    <a href="{{ route('admin.questions.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-xl text-sm transition flex items-center justify-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Questions Table -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto p-4">
            <table id="questions-datatable" class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/60 text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-100 dark:border-gray-800">
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Question &amp; Store Answer</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($questions as $q)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition">
                        <td class="px-6 py-4">
                            @if($q->product)
                                <a href="{{ route('products.show', $q->product->slug) }}#questions" target="_blank" class="font-semibold text-gray-900 dark:text-white hover:text-brand-600 block">
                                    {{ $q->product->name }}
                                </a>
                            @else
                                <span class="font-semibold text-gray-500 block">Deleted Product</span>
                            @endif
                            <span class="text-xs text-gray-400">{{ $q->created_at->format('M j, Y H:i') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-gray-900 dark:text-white block">{{ $q->asker_name }}</span>
                            @if($q->user)
                                <span class="text-xs text-gray-500 block">{{ $q->user->email }}</span>
                            @else
                                <span class="text-[11px] text-gray-400">Guest</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 max-w-md space-y-2">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-brand-700 dark:text-brand-400">Q:</span>
                                <span class="text-gray-800 dark:text-gray-200 text-xs leading-relaxed">{{ $q->question }}</span>
                            </div>
                            @if($q->answer)
                                <div class="p-2.5 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200/70 dark:border-emerald-900/50">
                                    <div class="flex items-center justify-between gap-2 mb-0.5">
                                        <span class="text-[11px] font-bold text-emerald-700 dark:text-emerald-400">A: Store Reply</span>
                                        @if($q->answered_at)
                                            <span class="text-[10px] text-emerald-600/80 dark:text-emerald-400/70">{{ $q->answered_at->format('M j, Y') }}</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-700 dark:text-gray-300 leading-relaxed">{{ $q->answer }}</p>
                                </div>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300 border border-amber-200/70 dark:border-amber-800/50">
                                    Awaiting Answer
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($q->status === 'visible')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-400">Visible</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400">Hidden</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-1.5 whitespace-nowrap">
                            <button type="button"
                                @click="openAnswerModal({{ json_encode([
                                    'id'          => $q->id,
                                    'productName' => $q->product?->name ?? 'Deleted Product',
                                    'askerName'   => $q->asker_name,
                                    'question'    => $q->question,
                                    'answer'      => $q->answer ?? '',
                                    'actionUrl'   => route('admin.questions.answer', $q),
                                ]) }})"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-brand-700 hover:text-brand-800 bg-brand-50 hover:bg-brand-100 dark:bg-brand-900/30 dark:text-brand-300 dark:hover:bg-brand-900/50 rounded-lg transition cursor-pointer"
                                title="{{ $q->answer ? 'Edit Answer' : 'Answer Question' }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                <span>{{ $q->answer ? 'Edit Answer' : 'Answer' }}</span>
                            </button>

                            @if($q->status === 'visible')
                                <form action="{{ route('admin.questions.hide', $q) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 text-gray-700 hover:text-gray-800 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 rounded-lg transition" title="Hide Question" aria-label="Hide">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.questions.show', $q) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 text-green-700 hover:text-green-800 bg-green-50 hover:bg-green-100 dark:bg-green-900/20 dark:text-green-400 dark:hover:bg-green-900/40 rounded-lg transition" title="Show Question" aria-label="Show">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('admin.questions.destroy', $q) }}" method="POST" class="inline" data-confirm="Delete this question permanently?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:hover:bg-red-900/40 rounded-lg transition" title="Delete Question" aria-label="Delete">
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

    {{-- Answer Question Modal --}}
    <div x-show="answerModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="answerModalOpen" x-transition.opacity @click="closeAnswerModal()"
                class="fixed inset-0 bg-black/60 backdrop-blur-xs transition-opacity"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="answerModalOpen" x-transition
                class="inline-block align-bottom bg-white dark:bg-gray-900 rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-200 dark:border-gray-700 relative z-10">
                <form :action="answerActionUrl" method="POST">
                    @csrf
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-800">
                            <div>
                                <h3 class="text-base font-bold text-gray-900 dark:text-white">Answer Customer Question</h3>
                                <p class="text-xs text-gray-500 mt-0.5" x-text="activeProductName"></p>
                            </div>
                            <button type="button" @click="closeAnswerModal()" class="p-1 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-gray-800/70 border border-gray-200 dark:border-gray-700 space-y-1">
                            <p class="text-[11px] font-semibold text-gray-500 dark:text-gray-400">
                                Question from <span class="text-gray-900 dark:text-white" x-text="activeAskerName"></span>:
                            </p>
                            <p class="text-sm text-gray-800 dark:text-gray-200 leading-relaxed" x-text="activeQuestionText"></p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Your Answer *</label>
                            <textarea name="answer" x-model="activeAnswerText" rows="4" required maxlength="2000"
                                placeholder="Write a helpful, clear answer for all customers..."
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-600 focus:outline-none"></textarea>
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-800/50 px-6 py-4 flex items-center justify-end gap-3 border-t border-gray-100 dark:border-gray-800">
                        <button type="button" @click="closeAnswerModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-brand-700 hover:bg-brand-800 text-white shadow-sm transition">
                            Save Answer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#questions-datatable tbody tr td[colspan]').closest('tr').remove();
        $('#questions-datatable').DataTable({
            pageLength: 10,
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [2, 4] }
            ],
            language: {
                emptyTable: "No product questions found.",
                zeroRecords: "No matching product questions found.",
                search: "_INPUT_",
                searchPlaceholder: "Search questions...",
                paginate: { previous: "‹ Prev", next: "Next ›" }
            }
        });
    });
</script>
@endpush
