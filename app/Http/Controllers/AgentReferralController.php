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

        session(['referral_code' => $referralCode]);

        $categories = Category::with(['products'])->get();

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

        // ← Pass agent's AFA price to the view
        $agentAfaPrice = $agent->getAfaPrice();

        return view('agents.referral', [
            'categories'    => $categories,
            'agent'         => $agent,
            'referralCode'  => $referralCode,
            'agentAfaPrice' => $agentAfaPrice, // ← ADD THIS
        ]);
    }
}
