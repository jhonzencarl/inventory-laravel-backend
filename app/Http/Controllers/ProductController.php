<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    private function formatProduct($product): array
    {
        $quantity = (int) $product->inventory_quantity;

        return [
            'id' => $product->code,
            'code' => $product->code,
            'name' => $product->name,
            'description' => $product->description,
            'manufacturer' => $product->manufacturer,
            'photo' => $product->photo,
            'category' => $product->category ?: 'Uncategorized',
            'price' => $product->price,
            'cost' => $product->cost,
            'quantity' => $quantity,
            'status' => $quantity > 0 ? 'In Stock' : 'Out of Stock',
        ];
    }

    // Display all products
    public function index()
    {
        $products = Product::orderBy('name')
            ->get()
            ->map(fn ($product) => $this->formatProduct($product));

        return response()->json([
            'success' => true,
            'total' => $products->count(),
            'data' => $products,
        ]);
    }

    // Display one product
    public function show(string $code)
    {
        $product = Product::find($code);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->formatProduct($product),
        ]);
    }

    // Product query visualizations
    public function queries()
    {
        $products = Product::orderBy('name')
            ->get()
            ->map(fn ($product) => $this->formatProduct($product));

        $withCategory = $products->map(function ($product) {
            return [
                ...$product,
                'category' => [
                    'name' => $product['category'],
                ],
            ];
        })->values();

        $grouped = $products->groupBy('category');

        $totalByCategory = $grouped->map(function ($items, $name) {
            return [
                'name' => $name,
                'total_price' => number_format(
                    $items->sum(fn ($item) => (float) $item['price']),
                    2,
                    '.',
                    ''
                ),
            ];
        })->values();

        $averageByCategory = $grouped->map(function ($items, $name) {
            return [
                'name' => $name,
                'avg_price' => number_format(
                    $items->avg(fn ($item) => (float) $item['price']),
                    2,
                    '.',
                    ''
                ),
            ];
        })->values();

        $lowestByCategory = $grouped->map(function ($items, $name) {
            return [
                'name' => $name,
                'min_price' => number_format(
                    $items->min(fn ($item) => (float) $item['price']),
                    2,
                    '.',
                    ''
                ),
            ];
        })->values();

        $averageSorted = $averageByCategory
            ->sortBy(fn ($item) => (float) $item['avg_price'])
            ->values();

        $electronicsAndBooks = $averageByCategory
            ->filter(fn ($item) => in_array(
                strtolower($item['name']),
                ['electronics', 'books']
            ))
            ->values();

        $prices = $products->map(fn ($item) => (float) $item['price']);

        return response()->json([
            'success' => true,
            'data' => [
                'name_and_price' => $products->map(fn ($item) => [
                    'name' => $item['name'],
                    'price' => $item['price'],
                ])->values(),

                'products_with_category' => $withCategory,

                'products_ordered_by_price' => $products
                    ->sortBy(fn ($item) => (float) $item['price'])
                    ->map(fn ($item) => [
                        'id' => $item['id'],
                        'name' => $item['name'],
                        'price' => $item['price'],
                    ])->values(),

                'first_five_products' => $products->take(5)->map(fn ($item) => [
                    'name' => $item['name'],
                    'price' => $item['price'],
                ])->values(),

                'price_greater_than_or_equal' => $products
                    ->filter(fn ($item) => (float) $item['price'] >= 100)
                    ->map(fn ($item) => [
                        'name' => $item['name'],
                        'price' => $item['price'],
                    ])->values(),

                'electronics' => $products
                    ->filter(fn ($item) => strtolower($item['category']) === 'electronics')
                    ->values(),

                'total_price' => number_format($prices->sum(), 2, '.', ''),

                'average_price' => number_format($prices->avg() ?? 0, 2, '.', ''),

                'highest_price' => number_format($prices->max() ?? 0, 2, '.', ''),

                'lowest_price' => number_format($prices->min() ?? 0, 2, '.', ''),

                'total_price_per_category' => $totalByCategory,

                'average_price_per_category' => $averageByCategory,

                'lowest_price_per_category' => $lowestByCategory,

                'average_price_sorted' => $averageSorted,

                'electronics_and_books' => $electronicsAndBooks,
            ],
        ]);
    }
}
