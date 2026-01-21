<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class WidgetController extends Controller
{
    public function demo()
    {
        return view('demo');
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        $products = Product::query()
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($inner) use ($query) {
                    $inner->where('name', 'like', '%' . $query . '%')
                        ->orWhere('description', 'like', '%' . $query . '%');
                });
            })
            ->orderBy('id')
            ->get(['id', 'name', 'price', 'description']);

        $items = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'description' => $product->description,
            ];
        })->all();

        $payload = [
            'query' => $query,
            'count' => count($items),
            'items' => $items,
            'timestamp' => now()->toIso8601String(),
        ];

        return response()->json($payload)
            ->withHeaders([
                'Access-Control-Allow-Origin' => '*',
            ]);
    }
}
