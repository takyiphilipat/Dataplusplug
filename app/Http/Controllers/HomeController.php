<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Agent;

class HomeController extends Controller
{
    public function index()
{
    $categories = Category::with(['products'])->orderBy('id', 'asc')->get();

    $referralCode = session('referral_code');
    $agent = null;

    if ($referralCode) {
        $agent = Agent::where('referral_code', $referralCode)
            ->where('is_active', true)
            ->first();

        if ($agent) {
            $categories->transform(function ($category) use ($agent) {
                $category->products->transform(function ($product) use ($agent) {
                    $profit = $agent->getProfitForProduct($product->id);
                    $product->original_price = $product->price;
                    $product->agent_profit   = $profit;
                    $product->price          = $product->price + $profit;
                    return $product;
                });
                return $category;
            });
        }
    }

    // Sort products by price lowest first (works with or without agent markup)
    $categories->transform(function ($category) {
        $category->setRelation('products', $category->products->sortBy('price')->values());
        return $category;
    });

    return view('pages.index', compact('categories', 'agent', 'referralCode'));
}
}
