<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Supplier::with('products');

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('productAvailable', 'like', "%{$search}%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 10);
        $suppliers = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'List suppliers',
            'data' => $suppliers
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'productAvailable' => 'required|string|max:500',
            'telephoneNumber' => ['required', 'string', 'min:10', 'max:20', 'regex:/^[0-9\-\+\(\)\ ]+$/']
        ], [
            'name.required' => 'Supplier name is required',
            'productAvailable.required' => 'Product available is required',
            'telephoneNumber.required' => 'Telephone number is required',
            'telephoneNumber.regex' => 'Telephone number format is invalid',
            'telephoneNumber.min' => 'Telephone number must be at least 10 characters'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $supplier = Supplier::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Supplier created successfully',
            'data' => $supplier
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $supplier = Supplier::with('products')->find($id);

        if (!$supplier) {
            return response()->json([
                'success' => false,
                'message' => 'Supplier not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Supplier detail',
            'data' => $supplier
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $supplier = Supplier::find($id);

        if (!$supplier) {
            return response()->json([
                'success' => false,
                'message' => 'Supplier not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'productAvailable' => 'sometimes|required|string|max:500',
            'telephoneNumber' => ['sometimes', 'required', 'string', 'min:10', 'max:20', 'regex:/^[0-9\-\+\(\)\ ]+$/']
        ], [
            'telephoneNumber.regex' => 'Telephone number format is invalid'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $supplier->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Supplier updated successfully',
            'data' => $supplier
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $supplier = Supplier::find($id);

        if (!$supplier) {
            return response()->json([
                'success' => false,
                'message' => 'Supplier not found'
            ], 404);
        }

        $supplier->delete();

        return response()->json([
            'success' => true,
            'message' => 'Supplier deleted successfully'
        ], 200);
    }

    // Web Methods
    /**
     * Display the suppliers web page.
     */
    public function webIndex()
    {
        return view('suppliers');
    }

    /**
     * Get suppliers data for Ajax (same as index but with different response structure).
     */
    public function webData()
    {
        $suppliers = Supplier::orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Suppliers retrieved successfully',
            'data' => $suppliers
        ]);
    }
}