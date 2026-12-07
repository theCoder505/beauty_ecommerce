<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function index(Request $request): View
    {
        $query = Offer::query()
            ->withCount('products')
            ->orderBy('sort_order')
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                    ->orWhere('badge_text', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%");
            });
        }

        if ($request->filled('offer_type')) {
            $query->where('offer_type', $request->offer_type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $offers = $query->get();

        return view('admin.offers.index', compact('offers'));
    }

    public function create(): View
    {
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'sku', 'price', 'sale_price', 'thumbnail']);

        return view('admin.offers.create', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateOffer($request);
        $productIds = $validated['apply_to'] === 'specific' ? ($validated['product_ids'] ?? []) : [];

        $offer = Offer::create([
            'title'          => $validated['title'],
            'slug'           => $this->generateUniqueSlug($validated['title']),
            'offer_type'     => $validated['offer_type'],
            'badge_text'     => $validated['badge_text'] ?? null,
            'description'    => $validated['description'] ?? null,
            'discount_type'  => $validated['discount_type'],
            'discount_value' => $validated['discount_type'] === 'none' ? null : $validated['discount_value'],
            'apply_to'       => $validated['apply_to'],
            'is_active'      => $request->boolean('is_active', true),
            'starts_at'      => $validated['starts_at'] ?? null,
            'ends_at'        => $validated['ends_at'] ?? null,
            'sort_order'     => (int) ($validated['sort_order'] ?? 0),
        ]);

        $offer->products()->sync($productIds);
        Offer::clearCache();

        return redirect()->route('admin.offers.index')->with('success', 'Offer created successfully.');
    }

    public function edit(Offer $offer): View
    {
        $offer->load('products:id');
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'sku', 'price', 'sale_price', 'thumbnail']);
        $selectedProductIds = $offer->products->pluck('id')->all();

        return view('admin.offers.edit', compact('offer', 'products', 'selectedProductIds'));
    }

    public function update(Request $request, Offer $offer): RedirectResponse
    {
        $validated = $this->validateOffer($request);
        $productIds = $validated['apply_to'] === 'specific' ? ($validated['product_ids'] ?? []) : [];

        $slug = $offer->title !== $validated['title']
            ? $this->generateUniqueSlug($validated['title'], $offer->id)
            : $offer->slug;

        $offer->update([
            'title'          => $validated['title'],
            'slug'           => $slug,
            'offer_type'     => $validated['offer_type'],
            'badge_text'     => $validated['badge_text'] ?? null,
            'description'    => $validated['description'] ?? null,
            'discount_type'  => $validated['discount_type'],
            'discount_value' => $validated['discount_type'] === 'none' ? null : $validated['discount_value'],
            'apply_to'       => $validated['apply_to'],
            'is_active'      => $request->boolean('is_active'),
            'starts_at'      => $validated['starts_at'] ?? null,
            'ends_at'        => $validated['ends_at'] ?? null,
            'sort_order'     => (int) ($validated['sort_order'] ?? 0),
        ]);

        $offer->products()->sync($productIds);
        Offer::clearCache();

        return redirect()->route('admin.offers.index')->with('success', 'Offer updated successfully.');
    }

    public function destroy(Offer $offer): RedirectResponse
    {
        $offer->delete();
        Offer::clearCache();

        return redirect()->route('admin.offers.index')->with('success', 'Offer deleted successfully.');
    }

    public function toggle(Offer $offer): RedirectResponse
    {
        $offer->update(['is_active' => ! $offer->is_active]);
        Offer::clearCache();

        $status = $offer->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Offer \"{$offer->title}\" has been {$status}.");
    }

    protected function validateOffer(Request $request): array
    {
        $validated = $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'offer_type'     => ['required', 'in:discount,special'],
            'badge_text'     => ['nullable', 'string', 'max:60'],
            'description'    => ['nullable', 'string', 'max:1000'],
            'discount_type'  => ['required', 'in:none,percentage,fixed'],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'apply_to'       => ['required', 'in:all,specific'],
            'product_ids'    => ['nullable', 'array'],
            'product_ids.*'  => ['integer', 'exists:products,id'],
            'starts_at'      => ['nullable', 'date'],
            'ends_at'        => ['nullable', 'date', 'after_or_equal:starts_at'],
            'sort_order'     => ['nullable', 'integer', 'min:0'],
            'is_active'      => ['nullable', 'boolean'],
        ]);

        if ($validated['discount_type'] === 'percentage') {
            $val = (float) ($validated['discount_value'] ?? 0);
            if ($val <= 0 || $val > 100) {
                throw ValidationException::withMessages([
                    'discount_value' => 'Percentage discount must be between 0.01 and 100.',
                ]);
            }
        } elseif ($validated['discount_type'] === 'fixed') {
            $val = (float) ($validated['discount_value'] ?? 0);
            if ($val <= 0) {
                throw ValidationException::withMessages([
                    'discount_value' => 'Fixed discount amount must be greater than 0.',
                ]);
            }
        }

        if ($validated['apply_to'] === 'specific' && empty($validated['product_ids'])) {
            throw ValidationException::withMessages([
                'product_ids' => 'Please select at least one product when applying to specific products.',
            ]);
        }

        return $validated;
    }

    protected function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'offer';
        $slug = $base;
        $counter = 1;

        while (
            Offer::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
