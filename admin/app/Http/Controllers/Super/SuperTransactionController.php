<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class SuperTransactionController extends Controller
{
    //
    public function index()
    {
        $transactions = Transaction::all();
        return view('admin.transaction.index',[
            'transactions'=>$transactions,
        ]);
    }
    public function search(Request $request)
    {
        // Validate the request inputs
        $request->validate([
            'user_id' => 'nullable|integer',
            'email' => 'nullable|string|email|max:255',
            'amount' => 'nullable|numeric',
            'payment_gateway' => 'nullable|string|max:255',
            'transaction_id' => 'nullable|string|max:255',
            'status' => 'nullable|in:pending,success,failed', // Assuming status can be one of these values
            'timestamp' => 'nullable|date',
        ]);

        // Retrieve the input values
        $userId = $request->input('user_id');
        $email = $request->input('email');
        $amount = $request->input('amount');
        $paymentGateway = $request->input('payment_gateway');
        $transactionId = $request->input('transaction_id');
        $status = $request->input('status');
        $timestamp = $request->input('timestamp');

        // Build the query
        $query = Transaction::query();

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($email) {
            $query->where('email', $email);
        }

        if ($amount) {
            $query->where('amount', $amount);
        }

        if ($paymentGateway) {
            $query->where('payment_gateway', $paymentGateway);
        }

        if ($transactionId) {
            $query->where('transaction_id', $transactionId);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($timestamp) {
            $query->whereDate('timestamp', $timestamp);
        }

        // Execute the query with pagination
        $payments = $query->get(); // Change 10 to the desired number of results per page

        $data = $request->all();
        $search = true;

        return view('admin.transaction.index',[
            'transactions'=>$payments,
            'data'=>$data,
            'search'=>$search,
        ]);
    }
}
