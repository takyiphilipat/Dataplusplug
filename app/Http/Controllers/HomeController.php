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

        // Check if user arrived via a referral link (session persists)
        $referralCode = session('referral_code');
        $agent = null;

        if ($referralCode) {
            $agent = Agent::where('referral_code', $referralCode)
                ->where('is_active', true)
                ->first();

            if ($agent) {
                // Apply agent profit to each product just like AgentReferralController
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

        return view('pages.index', compact('categories', 'agent', 'referralCode'));
    }
}