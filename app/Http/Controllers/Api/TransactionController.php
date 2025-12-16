<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Transaction::with('product.supplier');

        // Search by product name
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('product', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // Filter by product
        if ($request->has('product_id') && $request->product_id != '') {
            $query->where('product_id', $request->product_id);
        }

        // Filter by date range
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('transactionDate', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('transactionDate', '<=', $request->date_to);
        }

        // Order by latest
        $query->orderBy('created_at', 'desc');

        // Pagination
        $perPage = $request->get('per_page', 10);
        $transactions = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'List transactions',
            'data' => $transactions
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'transactionDate' => 'required|date|before_or_equal:today',
            'price' => 'nullable|numeric|min:0',
            'amount' => 'nullable|integer|min:0',
            'sold' => 'nullable|integer|min:0|lte:amount'
        ], [
            'product_id.required' => 'Product is required',
            'product_id.exists' => 'Selected product does not exist',
            'transactionDate.required' => 'Transaction date is required',
            'transactionDate.before_or_equal' => 'Transaction date cannot be in the future',
            'sold.lte' => 'Sold amount cannot exceed total amount'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $transaction = Transaction::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Transaction created successfully',
            'data' => $transaction->load('product.supplier')
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $transaction = Transaction::with('product.supplier')->find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaction detail',
            'data' => $transaction
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }

        // Get the amount value (either from request or existing transaction)
        $amountToValidate = $request->has('amount') ? $request->amount : $transaction->amount;

        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'transactionDate' => 'required|date|before_or_equal:today',
            'price' => 'nullable|numeric|min:0',
            'amount' => 'nullable|integer|min:0',
            'sold' => [
                'nullable',
                'integer',
                'min:0',
                function ($attribute, $value, $fail) use ($amountToValidate) {
                    if ($value !== null && $amountToValidate !== null && $value > $amountToValidate) {
                        $fail('Sold amount cannot exceed total amount');
                    }
                }
            ]
        ], [
            'product_id.required' => 'Product is required',
            'product_id.exists' => 'Selected product does not exist',
            'transactionDate.required' => 'Transaction date is required',
            'transactionDate.before_or_equal' => 'Transaction date cannot be in the future'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $transaction->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Transaction updated successfully',
            'data' => $transaction->load('product.supplier')
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }

        $transaction->delete();

        return response()->json([
            'success' => true,
            'message' => 'Transaction deleted successfully'
        ], 200);
    }

    // Web Methods
    /**
     * Display the transactions web page.
     */
    public function webIndex()
    {
        return view('transactions');
    }

    /**
     * Get transactions data for Ajax.
     */
    public function webData()
    {
        $transactions = Transaction::with('product.supplier')->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Transactions retrieved successfully',
            'data' => $transactions
        ]);
    }
}