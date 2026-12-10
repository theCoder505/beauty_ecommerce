<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\ReviewImage;
use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function __construct(
        private readonly ImageService $imageService,
    ) {}

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'product_id'      => ['required', 'integer', 'exists:products,id'],
            'order_id'        => ['required', 'integer', 'exists:orders,id'],
            'rating'          => ['required', 'integer', 'min:1', 'max:5'],
            'body'            => ['nullable', 'string', 'max:2000'],
            'images'          => ['nullable', 'array', 'max:5'],
            'images.*'        => ['image', 'max:2048'],
            'existing_images' => ['nullable', 'array'],
            'existing_images.*' => ['integer', 'exists:review_images,id'],
        ]);

        $userId    = Auth::id();
        $productId = $data['product_id'];
        $orderId   = $data['order_id'];

        // (1) Order belongs to auth user
        $order = Order::where('id', $orderId)->where('user_id', $userId)->first();

        if (! $order) {
            $error = 'This order does not belong to you.';
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $error], 403)
                : back()->withErrors(['order_id' => $error]);
        }

        // (2) Order status is completed (or delivered)
        if (! in_array($order->status, ['completed', 'delivered'])) {
            $error = 'You can only review products from completed orders.';
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $error], 422)
                : back()->withErrors(['order_id' => $error]);
        }

        // (3) Order has the product
        $hasProduct = OrderItem::where('order_id', $orderId)
            ->where('product_id', $productId)
            ->exists();

        if (! $hasProduct) {
            $error = 'This product is not part of the specified order.';
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $error], 422)
                : back()->withErrors(['product_id' => $error]);
        }

        // (4) Check if user already reviewed this product+order combo
        $existingReview = Review::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('order_id', $orderId)
            ->first();

        $allowReviewUpdates = (bool) (app(\App\Services\SettingService::class)->get('allow_review_updates', '1') == '1');

        if ($existingReview) {
            if (! $allowReviewUpdates) {
                $error = 'You have already reviewed this product for this order and review updates are disabled.';
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $error], 422)
                    : back()->withErrors(['product_id' => $error]);
            }

            // Handle existing images - keep only those in the existing_images array
            $existingImageIds = $request->input('existing_images', []);
            if (is_array($existingImageIds)) {
                $existingImageIds = array_map('intval', $existingImageIds);
            } else {
                $existingImageIds = [];
            }

            $keptCount = $existingReview->images()->whereIn('id', $existingImageIds)->count();
            $newFilesCount = $request->hasFile('images') ? count($request->file('images')) : 0;
            if ($keptCount + $newFilesCount > 5) {
                $error = 'You can have at most 5 photos per review.';
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $error], 422)
                    : back()->withErrors(['images' => $error])->withInput();
            }

            // Update existing review
            $existingReview->update([
                'rating' => $data['rating'],
                'body'   => $data['body'] ?? null,
                'status' => 'approved',
            ]);

            // Delete images not in the keep list
            $imagesToDelete = $existingReview->images()->whereNotIn('id', $existingImageIds)->get();
            foreach ($imagesToDelete as $img) {
                $this->imageService->delete($img->image);
                $img->delete();
            }

            // Append newly uploaded images
            if ($request->hasFile('images')) {
                $paths = $this->imageService->storeMany($request->file('images'), 'reviews');
                $nextSortOrder = ($existingReview->images()->max('sort_order') ?? -1) + 1;

                foreach ($paths as $index => $path) {
                    ReviewImage::create([
                        'review_id'  => $existingReview->id,
                        'image'      => $path,
                        'sort_order' => $nextSortOrder + $index,
                    ]);
                }
            }

            // Notify admin
            $product = \App\Models\Product::find($productId);
            $productTitle = $product ? $product->name : 'a product';
            $userName = auth()->user()->name ?? 'A customer';
            \App\Services\NotificationService::notifyAdmins(
                'review_updated',
                'Product Review Updated',
                "{$userName} updated their {$data['rating']}★ review for \"{$productTitle}\".",
                route('admin.reviews.index'),
                'review'
            );

            $msg = 'Your review has been updated successfully!';
            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => $msg])
                : back()->with('success', $msg);
        }

        // Create review (auto-approved for verified completed order purchasers)
        $review = Review::create([
            'user_id'    => $userId,
            'product_id' => $productId,
            'order_id'   => $orderId,
            'rating'     => $data['rating'],
            'body'       => $data['body'] ?? null,
            'status'     => 'approved',
        ]);

        // Store images
        if ($request->hasFile('images')) {
            $paths = $this->imageService->storeMany($request->file('images'), 'reviews');

            foreach ($paths as $index => $path) {
                ReviewImage::create([
                    'review_id'  => $review->id,
                    'image'      => $path,
                    'sort_order' => $index,
                ]);
            }
        }

        // Send notification to admin
        $product = \App\Models\Product::find($productId);
        $productTitle = $product ? $product->name : 'a product';
        $userName = auth()->user()->name ?? 'A customer';
        \App\Services\NotificationService::notifyAdmins(
            'review_submitted',
            'New Product Review',
            "{$userName} submitted a {$data['rating']}★ review for \"{$productTitle}\".",
            route('admin.reviews.index'),
            'review'
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your review has been submitted and is pending approval. Thank you!',
            ]);
        }

return back()->with('success', 'Your review has been submitted and is pending approval. Thank you!');
    }

    public function deleteImage(Request $request, Review $review, ReviewImage $image): JsonResponse
    {
        // Verify the review belongs to the authenticated user
        if ($review->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        // Verify the image belongs to the review
        if ($image->review_id !== $review->id) {
            return response()->json(['success' => false, 'message' => 'Image not found.'], 404);
        }

        // Delete the image file from storage
        $this->imageService->delete($image->image);

        // Delete the image record
        $image->delete();

        return response()->json(['success' => true, 'message' => 'Image removed successfully.']);
    }
}
