<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\PaymentDetail;
use Illuminate\Http\Request;
use Validator;


class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     
    public function paymentList($email)
    {
        $paymentDetail = PaymentDetail::whereEmail($email)->get();
        return response()->json(['success'=>true,'data'=>$paymentDetail]);
    }
    
    public function index(Request $request)
    {
        $paymentDetail = PaymentDetail::all();
        return response()->json(['success'=>true,'data'=>$paymentDetail]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payment_id' => 'required|string|uuid', // Assuming payment_id is required and should be a UUID
            'reference_id' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'transaction_amount' => 'required|numeric', // Adjust the numeric rule based on your needs
            'payment_mode' => 'required|string',
            'tax' => 'required|numeric', // Adjust the numeric rule based on your needs
            'project_id' => 'required|integer|exists:projects,id', // Assuming project_id is an integer and exists in the "projects" table
            'milestone_id' => 'nullable|integer', // Assuming milestone_id is an integer and exists in the "milestones" table
            // 'milestone_id' => 'required|integer|exists:milestones,id', // Assuming milestone_id is an integer and exists in the "milestones" table
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }
        
        $validatedData = $validator->validated();
        PaymentDetail::create($validatedData);
        return response()->json(['success' => true, 'message' => 'Data inserted successfully.']);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PaymentDetail  $paymentDetail
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $paymentDetail = PaymentDetail::find($id);
        if ($paymentDetail) {
            return response()->json(['success' => true, 'data' => $paymentDetail]);
        }
        return response()->json(['success' => false, 'message' => 'Data not found!']);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PaymentDetail  $paymentDetail
     * @return \Illuminate\Http\Response
     */
    public function update(PaymentDetail $paymentDetail ,Request $request)
    {
        return response()->json(['success' => false, 'message' => 'This data is not allowed to be updated.']);

        $validator = Validator::make($request->all(), [
            'payment_id' => 'nullable|string|uuid', // Assuming payment_id is nullable and should be a UUID
            'reference_id' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'transaction_amount' => 'nullable|numeric', // Adjust the numeric rule based on your needs
            'payment_mode' => 'nullable|string',
            'tax' => 'nullable|numeric', // Adjust the numeric rule based on your needs
            'project_id' => 'nullable|integer|exists:projects,id', // Assuming project_id is an integer and exists in the "projects" table
            'milestone_id' => 'nullable|integer', // Assuming milestone_id is an integer and exists in the "milestones" table
            // 'milestone_id' => 'required|integer|exists:milestones,id', // Assuming milestone_id is an integer and exists in the "milestones" table
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }
        
        $validatedData = $validator->validated();
        $paymentDetail->update($validatedData);
        return response()->json(['success' => true, 'message' => 'Data updated successfully.']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PaymentDetail  $paymentDetail
     * @return \Illuminate\Http\Response
     */
    // public function destroy(PaymentDetail $paymentDetail)
    public function destroy()
    {
        return response()->json(['success' => true, 'message' => "This data is not allowed to be deleted."]);
    }

    public function history(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }
        $paymentDetails = PaymentDetail::whereEmail($request->email)->get();
        return response()->json(['success' => true, 'data' => $paymentDetails]);
    }
}
