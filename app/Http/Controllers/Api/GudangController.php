<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GudangController extends Controller
{
    /**
     * Display a listing of gudangs.
     */
    public function index(Request $request)
    {
        $query = Gudang::with('products');

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 10);
        $gudangs = $query->paginate($perPage);
        
        return response()->json([
            'success' => true,
            'message' => 'Gudang list retrieved successfullyy',
            'data' => $gudangs
        ], 200);
    }

    /**
     * Store a newly created gudang.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'phone' => ['required', 'string', 'min:10', 'max:20', 'regex:/^[0-9\-\+\(\)\ ]+$/']
        ], [
            'name.required' => 'Gudang name is required',
            'address.required' => 'Address is required',
            'address.max' => 'Address cannot exceed 500 characters',
            'phone.required' => 'Phone number is required',
            'phone.regex' => 'Phone number format is invalid',
            'phone.min' => 'Phone number must be at least 10 characters',
            'phone.max' => 'Phone number cannot exceed 20 characters'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $gudang = Gudang::create($validator->validated());

            return response()->json([
                'success' => true,
                'message' => 'Gudang created successfully',
                'data' => $gudang
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create gudang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified gudang.
     */
    public function show($id)
    {
        try {
            $gudang = Gudang::with('products')->findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Gudang retrieved successfully',
                'data' => $gudang
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gudang not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified gudang.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'address' => 'sometimes|required|string|max:500',
            'phone' => ['sometimes', 'required', 'string', 'min:10', 'max:20', 'regex:/^[0-9\-\+\(\)\ ]+$/']
        ], [
            'phone.regex' => 'Phone number format is invalid',
            'phone.min' => 'Phone number must be at least 10 characters'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $gudang = Gudang::findOrFail($id);
            $gudang->update($validator->validated());

            return response()->json([
                'success' => true,
                'message' => 'Gudang updated successfully',
                'data' => $gudang
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gudang not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update gudang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified gudang.
     */
    public function destroy($id)
    {
        try {
            $gudang = Gudang::findOrFail($id);
            $gudang->delete();

            return response()->json([
                'success' => true,
                'message' => 'Gudang deleted successfully'
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gudang not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete gudang',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
