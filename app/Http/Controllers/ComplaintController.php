<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Product;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    /**
     * Return products belonging to a category (used by the dynamic dropdown via fetch).
     */
    public function productsByCategory(Category $category)
    {
        return response()->json(
            $category->products()->select('id', 'name')->orderBy('name')->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone_number' => ['required', 'string', 'max:20'],
            'payment_date' => ['required', 'date', 'before_or_equal:today'],
            'category_id'  => ['required', 'integer', 'exists:categories,id'],
            'product_id'   => ['required', 'integer', 'exists:products,id'],
             'order_number' => ['nullable', 'string', 'exists:orders,order_number'],
            'message'      => ['required', 'string', 'min:10', 'max:2000'],
        ],
    [
    'order_number.exists' => 'We could not find an order with that ID. Please check and try again.',
]);

        // Make sure the product actually belongs to the chosen category
        $productExists = Product::where('id', $validated['product_id'])
            ->where('category_id', $validated['category_id'])
            ->exists();

        if (! $productExists) {
            return back()
                ->withErrors(['product_id' => 'The selected product does not belong to the chosen category.'])
                ->withInput();
        }

        $validated['user_id'] = auth()->id();

        Complaint::create($validated);

        return back()->with('success', 'Your complaint has been submitted successfully. We will get back to you shortly.');
    }
}
