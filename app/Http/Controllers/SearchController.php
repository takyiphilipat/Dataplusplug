<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class SearchController extends Controller
{
    public function index()
    {
        return view('pages.search');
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

        return view('pages.search-results', compact('orders', 'beneficiaryNumber'));
    }
}
