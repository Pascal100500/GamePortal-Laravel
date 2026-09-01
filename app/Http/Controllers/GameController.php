<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('title')
            ->get();

        return view('games.index', compact('products'));
    }

    public function sale()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->where('is_on_sale', true)
            ->orderBy('title')
            ->get();

        return view('games.sale', compact('products'));
    }

    public function top()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->where('is_top_game', true)
            ->orderBy('title')
            ->get();

        return view('games.top', compact('products'));
    }

    public function show(Product $product)
    {
    if (! $product->is_active) {
        abort(404);
    }

    $product->load('category');

    return view('games.show', compact('product'));
    }

    public function buy(Product $product)
    {
    $user = auth()->user();

    if (! $product->is_active) {
        abort(404);
    }

    if ($user->balance < $product->price) {
        return back()->with('error', 'Недостаточно средств!');
    }

    if (
        Purchase::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->exists()
    ) {
        return back()->with('error', 'Вы уже купили эту игру!');
    }

    DB::transaction(function () use ($user, $product) {
        $user->balance -= $product->price;
        $user->save();

        Purchase::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'price' => $product->price,
        ]);
    });

    return back()->with('success', 'Игра успешно куплена!');
    }
}