<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscription;

class SuperSubscriptionController extends Controller
{
    //

    public function index()
    {
        $subscription_list = Subscription::all();
        return view('admin.subscribers.index',[
            'subscription_list'=>$subscription_list,
        ]);
    }
    public function search(Request $request)
    {
        // Validate the request inputs
        $request->validate([
            'id' => 'nullable|integer',
            'user_id' => 'nullable|integer',
            'plan_id' => 'nullable|integer',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_lifetime' => 'nullable|boolean',
            'status' => 'nullable|in:active,inactive', // Assuming status can be one of these values
        ]);

        // Retrieve the input values
        $id = $request->input('id');
        $userId = $request->input('user_id');
        $planId = $request->input('plan_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $isLifetime = $request->input('is_lifetime');
        $status = $request->input('status');

        // Build the query
        $query = Subscription::query();

        if ($id) {
            $query->where('id', $id);
        }

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($planId) {
            $query->where('subscription_plan_id', $planId);
        }

        if ($startDate) {
            $query->where('start_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('end_date', '<=', $endDate);
        }

        if ($isLifetime !== null) {
            $query->where('is_lifetime', $isLifetime);
        }

        if ($status) {
            $query->where('status', $status);
        }

        // Execute the query with pagination
        $subscriptions = $query->get(); // Change 10 to the desired number of results per page
        $data = $request->all();
        $search = true;
        // Return back with the results
        return view('admin.subscribers.index',[
            'subscription_list'=>$subscriptions,
            'data'=>$data,
            'search'=>$search,
        ]);
    }
}
