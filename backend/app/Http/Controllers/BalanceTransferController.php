<?php

namespace App\Http\Controllers;

use App\Models\BalanceTransfer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BalanceTransferController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1|max:9999999',
            'bank_name' => 'required|string|max:100',
            'bank_account_number' => 'required|string|max:100',
            'transaction_reference' => 'nullable|string|max:255',
            'screenshot' => 'required|image|mimes:jpg,jpeg,png|max:4096'
        ]);

        $path = $request->file('screenshot')
            ->store('transfer_screenshots', 'public');

        $transfer = BalanceTransfer::create([
            'user_id' => Auth::id(),
            'amount' => $validated['amount'],
            'bank_name' => $validated['bank_name'],
            'bank_account_number' => $validated['bank_account_number'],
            'transaction_reference' => $validated['transaction_reference'] ?? null,
            'screenshot' => $path,
        ]);

        return response()->json([
            'message' => 'transfer request submitted successfully',
            'transfer' => $transfer
        ], 201);
    }



    public function index()
    {
        $transfers = BalanceTransfer::with('user')
            ->latest()
            ->get();

        return response()->json($transfers, 200);
    }



    public function updateStatus(Request $request, int $transfer_id)
    {

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_note' => 'nullable|string|max:500'
        ]);
        $transfer = BalanceTransfer::where('id', $transfer_id)->lockForUpdate()->firstOrFail();

        DB::transaction(function () use ( $validated, $transfer) {
            if ($transfer->status !== 'pending') {
                abort(422, 'this request has already been processed');
            }

            if ($validated['status'] === 'approved') {

                $user = User::where('id', $transfer->user_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $user->increment('balance', $transfer->amount);
            }

            

            $transfer->update([
                'status' => $validated['status'],
                'admin_id' => Auth::id(),
                'admin_note' => $validated['admin_note'] ?? null
            ]);
        });

        return response()->json([
            'message' => 'transfer request processed successfully',
            'transfer' => $transfer->fresh()
        ], 200);
    }



    function my_transfers()
    {
        return response()->json(["my transfers" => Auth::user()->balanceTransfers], 200);
    }
}
