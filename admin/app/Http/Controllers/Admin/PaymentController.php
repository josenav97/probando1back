<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentDetail;

class PaymentController extends Controller
{
    public function index()
    {
        $paymentDetail = PaymentDetail::all();
        return view('admin.payments.index',compact('paymentDetail'));
    }
}
