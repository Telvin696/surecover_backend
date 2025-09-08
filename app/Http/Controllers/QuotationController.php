<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    /**
     * Store a new quotation (User only).
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'amount' => 'required|numeric|min:1',
        ]);

        $quotation = Quotation::create([
            'user_id'   => auth()->id(), // Attach logged-in user
            'service_id'=> $request->service_id,
            'amount'    => $request->amount,
            'premium'   => $request->amount * 0.05, // Example: 5% premium
            'status'    => 'pending'
        ]);

        return response()->json($quotation, 201);
    }

    /**
     * Get quotations for the logged-in user.
     */
    public function myQuotations()
    {
        try {
            $quotations = Quotation::where('user_id', auth()->id())->get();
            return response()->json($quotations);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all quotations (Admin only).
     */
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized. Admins only.'
            ], 403);
        }

        $quotations = Quotation::with('user', 'service')->get();

        return response()->json($quotations);
    }

    /**
     * Update the status of a quotation (Admin only).
     */
    public function updateStatus(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized. Admins only.'
            ], 403);
        }

        $request->validate([
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $quotation = Quotation::find($id);
        if (!$quotation) {
            return response()->json([
                'message' => 'Quotation not found'
            ], 404);
        }

        $quotation->status = $request->status;
        $quotation->save();

        return response()->json([
            'message' => 'Quotation status updated successfully',
            'quotation' => $quotation
        ]);
    }
}
