<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Category;
use Illuminate\Http\Request;

class AgentReferralController extends Controller
{
    public function show($referralCode)
    {
        $agent = Agent::where('referral_code', $referralCode)
            ->where('is_active', true)
            ->firstOrFail();

        // Store referral code in session for checkout
        session(['referral_code' => $referralCode]);

        // Get all categories with products
        $categories = Category::with(['products'])->get();

        // Add agent profit to each product
        $categories->transform(function ($category) use ($agent) {
            $category->products->transform(function ($product) use ($agent) {
                $profit = $agent->getProfitForProduct($product->id);

                // Add custom attributes
                $product->original_price = $product->price;
                $product->agent_profit = $profit;
                $product->price = $product->price + $profit; // Override price with new price

                return $product;
            });

            return $category;
        });

        return view('agents.referral', [
            'categories' => $categories,
            'agent' => $agent,
            'referralCode' => $referralCode,
        ]);
    }
}
