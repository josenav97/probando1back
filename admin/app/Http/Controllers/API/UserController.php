<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Http\JsonResponse;
use DB;
use App\Models\User;
use Illuminate\Http\Request;
use Validator;

class UserController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     
     
    public function user_list()
    {
        $users = DB::table('saved_users')->where('user_id',auth()->user()->id)->pluck('saved_user_id')->toArray();
        $users = User::whereIn('id',$users)->get()->toArray();
        return response()->json(['success' => true, 'data' => $users]);
    }
    
    public function userdetail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'nullable|numeric|digits:10', // Adjust the rules as needed
            'invitation_code' => 'nullable|string|min:6|max:255', // Adjust the rules as needed
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }

        if (!$request->phone_number && !$request->invitation_code) {
            return response()->json(['success' => false, 'message' => 'Require either a phone number or an invitation code.'], 404);
        }

        $user = null;
        
        if ($request->phone_number) {
            $user = User::where('phone_number', $request->phone_number)
            ->first();
        }

        if ($request->invitation_code) {
            $user = User::where('invitation_code', $request->invitation_code)
            ->first();
        }

        if ($user) {
            $data = [
                'user_id'=>auth()->user()->id,
                'saved_user_id'=>$user->id
                ];
                if(!DB::table('saved_users')->where($data)->exists())
                {
                    DB::table('saved_users')->insert($data);
                }
            return response()->json(['success' => true, 'data' => $user]);
        }
        return response()->json(['success' => false, 'message' => 'User not found'], 404);
        
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|numeric',
            'type' => 'nullable|string',
            'name' => 'nullable|string',
            'email' => 'nullable|email|unique:users,email,' . $request->id,
            'password' => 'nullable|string|min:6',
            'c_password' => 'nullable|same:password',
            'description' => 'nullable|string',
            'about' => 'nullable|string',
            'phone_number' => 'nullable|string',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }

        $file = $request->file('profile_pic');
        $path = null;
        $input = $request->all();
        
        // 🔐 Sanear campos de texto
        $input['name'] = isset($input['name']) ? strip_tags($input['name']) : null;
        $input['about'] = isset($input['about']) ? strip_tags($input['about']) : null;
        $input['description'] = isset($input['description']) ? strip_tags($input['description']) : null;
        
        if ($file) {
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(storage_path('app/public/uploads/profile'), $fileName);
            $path = 'uploads/profile/' . $fileName;
            $input['profile_pic'] = $path;
        }
        $user = User::find($input['id']);
        if($input['password'])
        {
            $input['password'] = bcrypt($input['password']);
        }
        if(!$user)
        {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }
        $user = $user->update($input);
        return response()->json(['success' => true, 'message' => 'User updated'], 200);
    }

}
