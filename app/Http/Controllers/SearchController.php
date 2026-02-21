<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Agent;

class SearchController extends Controller
{
    public function index()
    {
        $referralCode = session('referral_code');
        $agent = null;

        if ($referralCode) {
            $agent = Agent::where('referral_code', $referralCode)
                ->where('is_active', true)
                ->first();
        }

        return view('pages.search', compact('agent', 'referralCode'));
    }

    public function results(Request $request)
    {
        $request->validate([
            'beneficiary_number' => 'required|string|max:15',
        ]);

        $beneficiaryNumber = $request->input('beneficiary_number');

        $orders = Order::with(['category', 'product'])
            ->where('beneficiary_number', $beneficiaryNumber)
            ->latest()
            ->get();

        $referralCode = session('referral_code');
        $agent = null;

        if ($referralCode) {
            $agent = Agent::where('referral_code', $referralCode)
                ->where('is_active', true)
                ->first();
        }

        return view('pages.search-results', compact('orders', 'beneficiaryNumber', 'agent', 'referralCode'));
    }
}