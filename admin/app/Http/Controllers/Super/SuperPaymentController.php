<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentDetail;

class SuperPaymentController extends Controller
{
    //
    public function index()
    {
        $paymentDetail = PaymentDetail::all();
        return view('admin.payments.index',compact('paymentDetail'));
    }

}
