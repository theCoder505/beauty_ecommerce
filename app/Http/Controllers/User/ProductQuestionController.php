<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductQuestion;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductQuestionController extends Controller
{
    public function store(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        if (! $product->is_active) {
            abort(404);
        }

        $rules = [
            'question' => ['required', 'string', 'min:3', 'max:1000'],
        ];

        if (! Auth::check()) {
            $rules['guest_name'] = ['nullable', 'string', 'max:100'];
        }

        $data = $request->validate($rules);

        $user = Auth::user();
        $guestName = $user ? null : (trim((string) ($data['guest_name'] ?? '')) ?: 'Guest Customer');

        $question = ProductQuestion::create([
            'product_id' => $product->id,
            'user_id'    => $user?->id,
            'guest_name' => $guestName,
            'question'   => trim($data['question']),
            'status'     => 'visible',
        ]);

        $askerName = $user ? $user->name : ($guestName ?? 'A customer');

        NotificationService::notifyAdmins(
            'product_question',
            'New Product Question',
            "{$askerName} asked a question on \"{$product->name}\".",
            route('admin.questions.index'),
            'question',
            [
                'product_id'  => $product->id,
                'question_id' => $question->id,
            ]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success'  => true,
                'message'  => 'Your question has been posted!',
                'question' => $question->load('user'),
            ], 201);
        }

        return redirect()
            ->to(route('products.show', $product->slug) . '#questions')
            ->with('success', 'Your question has been posted!');
    }
}
