<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class HomeController extends Controller
{
   public function index()
{
    $categories = Category::withCount('products')->orderBy('id', 'asc')->get();

    return view('pages.index', compact('categories'));
}


}

