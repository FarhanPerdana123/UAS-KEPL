<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with(['supplier', 'gudang', 'categories']);

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('supplier', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by gudang
        if ($request->has('gudang_id') && $request->gudang_id != '') {
            $query->where('gudang_id', $request->gudang_id);
        }

        // Filter by supplier
        if ($request->has('supplier_id') && $request->supplier_id != '') {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Pagination
        $perPage = $request->get('per_page', 10);
        $products = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'List products',
            'data' => $products
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:products,name',
            'buyprice' => 'required|numeric|min:0',
            'sellprice' => 'required|numeric|min:0|gt:buyprice',
            'stock' => 'required|integer|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
            'gudang_id' => 'required|exists:gudang,id'
        ], [
            'name.required' => 'Product name is required',
            'name.unique' => 'Product name already exists',
            'name.max' => 'Product name cannot exceed 255 characters',
            'buyprice.required' => 'Buy price is required',
            'buyprice.min' => 'Buy price must be at least 0',
            'sellprice.required' => 'Sell price is required',
            'sellprice.gt' => 'Sell price must be greater than buy price',
            'stock.required' => 'Stock is required',
            'stock.min' => 'Stock cannot be negative',
            'supplier_id.required' => 'Supplier is required',
            'supplier_id.exists' => 'Selected supplier does not exist',
            'gudang_id.required' => 'Gudang is required',
            'gudang_id.exists' => 'Selected gudang does not exist'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $product = Product::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $product->load(['supplier', 'gudang', 'categories'])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Product::with(['supplier', 'gudang', 'categories', 'transactions'])->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product detail',
            'data' => $product
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255|unique:products,name,' . $id,
            'buyprice' => 'sometimes|required|numeric|min:0',
            'sellprice' => 'sometimes|required|numeric|min:0|gt:buyprice',
            'stock' => 'sometimes|required|integer|min:0',
            'supplier_id' => 'sometimes|required|exists:suppliers,id',
            'gudang_id' => 'sometimes|required|exists:gudang,id'
        ], [
            'name.unique' => 'Product name already exists',
            'sellprice.gt' => 'Sell price must be greater than buy price',
            'supplier_id.exists' => 'Selected supplier does not exist',
            'gudang_id.exists' => 'Selected gudang does not exist'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $product->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $product->load(['supplier', 'gudang', 'categories'])
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully'
        ], 200);
    }

    // Web Methods
    /**
     * Display the products web page.
     */
    public function webIndex()
    {
        return view('products');
    }

    /**
     * Get products data for Ajax.
     */
    public function webData()
    {
        $products = Product::with(['supplier', 'gudang', 'categories'])->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully',
            'data' => $products
        ]);
    }
}