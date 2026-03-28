<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComplaintController extends Controller
{
    /**
     * Return products belonging to a category (AJAX)
     */
    public function productsByCategory(Category $category)
    {
        return response()->json(
            $category->products()
                ->select('id', 'name')
                ->orderBy('name')
                ->get()
        );
    }

    /**
     * Store a complaint
     */
    public function store(Request $request)
    {
        // ✅ Combine hour + minute into a single time field
        if ($request->payment_time_hour && $request->payment_time_minute) {
            $request->merge([
                'payment_time' => $request->payment_time_hour . ':' . $request->payment_time_minute
            ]);
        }

        // ✅ Validate input
        $validated = $request->validate([
            'phone_number'   => ['required', 'string', 'max:20'],
            'payment_date'   => ['required', 'date', 'before_or_equal:today'],
            'category_id'    => ['required', 'integer', 'exists:categories,id'],
            'product_id'     => ['required', 'integer', 'exists:products,id'],
            'payment_time'   => ['nullable', 'date_format:H:i'],
            'receipt_number' => ['nullable', 'string', 'max:100'],
            'order_number'   => ['nullable', 'string', 'max:100'], // relaxed
            'message'        => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'payment_time.date_format' => 'Invalid time format.',
        ]);

        // ✅ Ensure product belongs to category (security check)
        $productExists = Product::where('id', $validated['product_id'])
            ->where('category_id', $validated['category_id'])
            ->exists();

        if (! $productExists) {
            return back()
                ->withErrors([
                    'product_id' => 'The selected product does not belong to the chosen category.'
                ])
                ->withInput();
        }

        // ✅ Optional: check if order exists (without blocking submission harshly)
        if (!empty($validated['order_number'])) {
            $orderExists = DB::table('orders')
                ->where('order_number', $validated['order_number'])
                ->exists();

            if (! $orderExists) {
                return back()
                    ->withErrors([
                        'order_number' => 'Order not found. You can leave it blank if unsure.'
                    ])
                    ->withInput();
            }
        }

        // ✅ Attach user if logged in (supports guest users)
        $validated['user_id'] = auth()->id() ?? null;

        // ✅ Save complaint
        Complaint::create($validated);

        // ✅ Success response
        return back()->with(
            'success',
            'Your complaint has been submitted successfully. We will get back to you shortly.'
        );
    }
}
