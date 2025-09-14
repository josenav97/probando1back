<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubscriptionPlan;
use App\Models\Subscription;
use App\Models\Transaction;
use Omnipay\Omnipay;
use Validator;
use Session;
use Carbon\Carbon;

class SubscribeController extends Controller
{
    //
    private $gateway;

    public function __construct()
    {
        $this->gateway = Omnipay::create('PayPal_Rest');
        $this->gateway->setClientId(env('PAYPAL_CLIENT_ID'));
        $this->gateway->setSecret(env('PAYPAL_CLIENT_SECRET'));
        $this->gateway->setTestMode(true);
    }

    public function payment_page()
    {
        return view('payment');
    }

    public function issubscribe()
    {
        try {
            $currentDate = Carbon::now()->toDateString();

            // Fetch subscriptions where end_date is greater than or equal to the current date
            $subscribe = Subscription::where('user_id', auth()->user()->id)
                ->whereDate('end_date', '>=', $currentDate)
                ->first();
            $is_subscribe = $subscribe ? true : false;
            return response()->json([
                'status' => 'success',
                'user' => auth()->user(),
                'subscribe' => $subscribe,
                'is_subscribe' => $is_subscribe,

            ]);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()]);
        }
    }

    public function subscribe(Request $request)
    {
        return response()->json(['status' => 'success', 'url' => route('payment.page'), 'message' => 'Text message.']);

        try {
            $user = auth()->user();
            $validator = Validator::make($request->all(), [
                'subscription_plan_id' => 'required|integer',
                'is_lifetime' => 'required|in:0,1', // Ensure is_lifetime is either 0 or 1
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'message' => $validator->errors()], 422);
            }
            $data = $validator->validated();

            $plan = SubscriptionPlan::whereId($data["subscription_plan_id"])->first();
            if (is_null($plan)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No plan exists with this id.',
                ]);
            }

            $data['user_id'] = $user->id;
            $data['start_date'] = now()->toDateTimeString(); // Set start_date to current date and time
            $data['end_date'] = now()->addMonths(1)->toDateTimeString(); // Add two months to current date and time and set as end_date
            $data['status'] = 1;
            $payment = $this->pay($plan->price);
            // dd($payment, env('PAYPAL_CLIENT_ID'));

            $subcription = Subscription::create($data);
            return response()->json(['status' => 'success', 'data' => $subcription, 'message' => 'Text message.']);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function pay(float $amount)
    {
        try {
            $response = $this->gateway->purchase(array(
                'amount' => $amount,
                'currency' => env('PAYPAL_CURRENCY'),
                'returnUrl' => route('api.payment.success'),
                'cancelUrl' => route('api.payment.error')
            ))->send();

            if ($response->isRedirect()) {
                $response->redirect();
            } else {
                return $response->getMessage();
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function payment(Request $request)
    {
        try {
            $amount = null;
            $plan = SubscriptionPlan::find($request->plan_id);

            if (!$plan) {
                return response() - json(['message' => 'Invalid plan.']);
            }
            $amount = $plan->price;
            Session::put('sub_plan', $plan);
            $response = $this->gateway->purchase(array(
                'amount' => $amount,
                'plan_id' => $plan->id ?? 0,
                'currency' => env('PAYPAL_CURRENCY'),
                'returnUrl' => route('payment.success', ['plan_id' => $plan->id ?? 0]),
                'cancelUrl' => route('payment.error')
            ))->send();

            if ($response->isRedirect()) {
                $response->redirect();
            } else {
                return $response->getMessage();
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function success(Request $request)
    {
        if (Transaction::where(['transaction_id' => $request->paymentId])->exists()) {
            return redirect()->route('payment.page');
        }
        if ($request->input('paymentId') && $request->input('PayerID')) {
            $transaction = $this->gateway->completePurchase(array(
                'payer_id' => $request->input('PayerID'),
                'transactionReference' => $request->input('paymentId')
            ));

            $response = $transaction->send();

            if ($response->isSuccessful()) {

                $arr = $response->getData();

                $payment = new Transaction();
                $payment->transaction_id = $arr['id'];
                // $payment->user_id = $arr['payer']['payer_info']['payer_id'];
                $payment->user_id = $request->plan_id;
                $payment->subscription_id  = auth()->user()->id;
                $payment->email = $arr['payer']['payer_info']['email'];
                $payment->amount = $arr['transactions'][0]['amount']['total'];
                // $payment->currency = env('PAYPAL_CURRENCY');
                $payment->status = $arr['state'];
                $payment->payment_gateway = 'PayPal';
                $payment->timestamp = now();
                $sub_plan = Session::get('sub_plan');
                $payment->save();

                $data['user_id'] = auth()->user()->id;
                $data['start_date'] = now()->toDateTimeString(); // Set start_date to current date and time
                $data['end_date'] = now()->addMonths($sub_plan->duration)->toDateTimeString(); // Add two months to current date and time and set as end_date
                $data['subscription_plan_id'] = $sub_plan->id;
                $data['is_lifetime'] = $sub_plan->is_lifetime;
                $data['status'] = 1;

                $subcription = Subscription::create($data);

                return view('success', compact('payment'));

                return "Payment is Successfull. Your Transaction Id is : " . $arr['id'];
            } else {
                return $response->getMessage();
            }
        } else {
            return 'Payment declined!!';
        }
    }

    public function plan_list()
    {
        try {

            return response()->json(['status' => 'success', 'data' => SubscriptionPlan::all(), 'message' => 'All plan details.']);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
            ]);
            //throw $th;
        }
    }

    public function error()
    {
        return 'Payment declined!';
    }
}
