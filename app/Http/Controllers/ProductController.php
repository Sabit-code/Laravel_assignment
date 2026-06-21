<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{

    //task-1
    // View Response
    public function index()
    {
        $products = [
            ['id' => 1, 'name' => 'Laptop', 'price' => 800],
            ['id' => 2, 'name' => 'Mobile', 'price' => 500],
            ['id' => 3, 'name' => 'Headphone', 'price' => 100],
        ];

        return view('products.index', compact('products'));
    }

    // JSON Response
    public function show($id)
    {
        $product = [
            'id' => $id,
            'name' => 'Laptop',
            'price' => 800,
            'description' => 'High Performance Laptop'
        ];

        return response()->json($product);
    }

    // Redirect Response
    public function redirectToProducts()
    {
        return redirect()->route('products.index');
    }


    //task-4

    // Show Create Form
    public function create()
    {
        return view('products.create');
    }

    // Handle Form Submission
    public function store(Request $request)
    {
        $product = [
            'name'  => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
        ];

        // Write to Laravel Log File
        Log::info('Product Submitted', $product);

        // Store Success Message & Product Data in Session
        session()->flash('success', 'Product created successfully!');

        session([
            'product' => $product
        ]);

        // Redirect Response
        return redirect()->route('products.confirmation');
    }

    // Confirmation Page
    public function confirmation()
    {
        $product = session('product');

        return view('products.confirmation', compact('product'));
    }

    //task-5

public function queryBuilder(Request $request)
{
    $products = DB::table('products');

    // Search by Product Name
    if ($request->search) {
        $products->where('name', 'LIKE', '%' . $request->search . '%');
    }

    // Sort by Price
    if ($request->sort == 'asc') {
        $products->orderBy('price', 'asc');
    } elseif ($request->sort == 'desc') {
        $products->orderBy('price', 'desc');
    }

    $productList = $products->get();

    // Total Product Count
    $totalProducts = DB::table('products')->count();

    return view('products.query', compact(
        'productList',
        'totalProducts'
    ));
}


}


