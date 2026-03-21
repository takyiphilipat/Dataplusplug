<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Only load active products per category
        $categories = Category::with(['products' => function ($q) {
            $q->where('is_active', true)->orderBy('price');
        }])
        ->orderBy('id')
        ->get()
        // Only show categories that have at least one active product
        ->filter(fn($cat) => $cat->products->isNotEmpty())
        ->values();

        $referralCode = session('referral_code');
        $agent        = null;

        if ($referralCode) {
            $agent = Agent::where('referral_code', $referralCode)
                ->where('is_active', true)
                ->first();

            if ($agent) {
                $categories->transform(function ($category) use ($agent) {
                    $category->products->transform(function ($product) use ($agent) {
                        $profit                  = $agent->getProfitForProduct($product->id);
                        $product->original_price = $product->price;
                        $product->agent_profit   = $profit;
                        $product->price          = $product->price + $profit;
                        return $product;
                    });
                    return $category;
                });
            }
        }

        return view('pages.index', compact('categories', 'agent', 'referralCode'));
    }
}
