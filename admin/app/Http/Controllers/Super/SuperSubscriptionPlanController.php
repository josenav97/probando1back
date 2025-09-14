<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubscriptionPlan;

class SuperSubscriptionPlanController extends Controller
{
    public function index()
    {
        $subscirption_plans = SubscriptionPlan::all();
        return view('admin.plans.index', compact('subscirption_plans'));
    }

    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $data  = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'mrp_price' => 'required|numeric',
            'price' => 'required|numeric',
            'duration' => 'required|numeric',
        ]);

        $data['is_lifetime'] = $request->is_lifetime?1:0;


        SubscriptionPlan::create($data);

        return redirect()->route('super.admin.subscirption-plans.index')->with('success', 'Plan created successfully.');
    }

    public function show(SubscriptionPlan $subscirption_plan)
    {
        return view('admin.plans.show', compact('subscirption_plan'));
    }

    public function edit(SubscriptionPlan $subscirption_plan)
    {
        return view('admin.plans.edit', compact('subscirption_plan'));
    }

    public function update(Request $request, SubscriptionPlan $subscirption_plan)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'mrp_price' => 'required|numeric',
            'price' => 'required|numeric',
            'duration' => 'required|numeric',
        ]);
        $data['is_lifetime'] = $request->is_lifetime?1:0;


        $subscirption_plan->update($data);

        return redirect()->route('super.admin.subscirption-plans.index')->with('success', 'Plan updated successfully.');
    }

    public function destroy(SubscriptionPlan $subscirption_plan)
    {
        $subscirption_plan->delete();

        return redirect()->route('super.admin.subscirption-plans.index')->with('success', 'Plan deleted successfully.');
    }
    //
}
