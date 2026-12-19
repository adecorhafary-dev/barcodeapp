<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Customer\MenuRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class MenuController extends Controller
{
    public function index(MenuRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $categories = Category::query()
            ->active()
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $products = Product::query()
            ->available()
            ->with('category:id,name,slug')
            ->whereHas('category', fn ($query) => $query->active())
            ->when($validated['category'] ?? null, fn ($query, $slug) => $query->whereHas(
                'category',
                fn ($categoryQuery) => $categoryQuery->where('slug', $slug)
            ))
            ->when($validated['search'] ?? null, fn ($query, $search) => $query->where(
                'name',
                'like',
                '%'.$search.'%'
            ))
            ->when($request->boolean('featured'), fn ($query) => $query->featured())
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->paginate($validated['per_page'] ?? 15)
            ->withQueryString();

        return response()->json([
            'categories' => $categories,
            'products' => $products,
        ]);
    }
}
