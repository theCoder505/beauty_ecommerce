<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductQuestion;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductQuestionController extends Controller
{
    public function index(Request $request): View
    {
        $query = ProductQuestion::with(['product', 'user', 'answeredBy']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('answered')) {
            if ($request->answered === 'answered') {
                $query->whereNotNull('answer');
            } elseif ($request->answered === 'unanswered') {
                $query->whereNull('answer');
            }
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', "%{$search}%")
                    ->orWhere('answer', 'like', "%{$search}%")
                    ->orWhere('guest_name', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                    ->orWhereHas('product', fn ($p) => $p->where('name', 'like', "%{$search}%"));
            });
        }

        $questions = $query->orderByDesc('created_at')->get();
        $products = Product::orderBy('name')->get(['id', 'name']);
        $unansweredCount = ProductQuestion::whereNull('answer')->count();

        return view('admin.questions.index', compact('questions', 'products', 'unansweredCount'));
    }

    public function answer(Request $request, ProductQuestion $question): RedirectResponse
    {
        $data = $request->validate([
            'answer' => ['required', 'string', 'max:2000'],
        ]);

        $question->update([
            'answer'      => trim($data['answer']),
            'answered_by' => auth('admin')->id(),
            'answered_at' => now(),
        ]);

        if ($question->user_id) {
            $product = $question->product;
            $productTitle = $product ? $product->name : 'a product';
            $productUrl = $product ? route('products.show', $product->slug) . '#questions' : null;

            NotificationService::notifyUser(
                $question->user_id,
                'question_answered',
                'Your Product Question Was Answered',
                "The store answered your question on \"{$productTitle}\".",
                $productUrl,
                'question',
                ['question_id' => $question->id]
            );
        }

        return back()->with('success', 'Answer saved successfully.');
    }

    public function hide(ProductQuestion $question): RedirectResponse
    {
        $question->update(['status' => 'hidden']);

        return back()->with('success', 'Question hidden from storefront.');
    }

    public function show(ProductQuestion $question): RedirectResponse
    {
        $question->update(['status' => 'visible']);

        return back()->with('success', 'Question is now visible on storefront.');
    }

    public function destroy(ProductQuestion $question): RedirectResponse
    {
        $question->delete();

        return back()->with('success', 'Question deleted successfully.');
    }
}
