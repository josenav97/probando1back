<?php
   
namespace App\Http\Controllers\API;
   
use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Support\Facades\Session;
use Laravel\Sanctum\Sanctum;
use App\Models\User;
use App\Models\OTP;
use Illuminate\Support\Facades\Auth;
use Validator;
use Illuminate\Http\JsonResponse;
use Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerifyMail;


class RegisterController extends BaseController
{
    /**
     * Register api
     *
     * @return \Illuminate\Http\Response
     * 
     * 
     */
     
    public function verifyrequest(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        $user = User::whereEmail($request->email)->first();
        
        if(!$user)
        {
            return $this->sendResponse(['email' => $request->email],'User not found.');
        }
        
        $rand  = random_int(100000,999999);
        
        OTP::create([
            'email'=>$request->email,
            'otp'=>$rand,
        ]);
        Mail::to($request->email)->send(new VerifyMail($rand));
        return $this->sendResponse($user, 'Check your mail.');

    }
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'type' => 'nullable|string',
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'c_password' => 'required|same:password',
            'description' => 'nullable|string',
            // 'invitation_code' => 'nullable|string',
            'about' => 'nullable|string',
            'phone_number' => 'nullable|string|unique:users,phone_number',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $randomCode = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 6);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }

        $file = $request->file('profile_pic');
        $path = null;
        if ($file) {
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(storage_path('app/public/uploads/profile'), $fileName);
            $path = 'uploads/profile/' . $fileName;
        }
   
       $input = $request->all();

        // 🔐 Sanear campos con posible texto HTML malicioso
        $input['name'] = strip_tags($input['name']);
        $input['about'] = isset($input['about']) ? strip_tags($input['about']) : null;
        $input['description'] = isset($input['description']) ? strip_tags($input['description']) : null;
        
        $input['password'] = bcrypt($input['password']);
        $input['profile_pic'] = $path;
        $input['invitation_code'] = $randomCode;

        $rand  = random_int(100000,999999);
        $user = User::create($input);
        OTP::create([
            'email'=>$input['email'],
            'otp'=>$rand,
        ]);
        Mail::to($input['email'])->queue(new VerifyMail($rand));
        return $this->sendResponse($user, 'Call verification api.');
        // $success['token'] =  $user->createToken('mobile', ['role:user'])->plainTextToken;
        // $success['name'] =  $user->name;
        // return $this->sendResponse($success, 'User register successfully.');
    }
    public function verifyotp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp' => 'required|numeric',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        $user = User::whereEmail($request->email)->first();
        if (!$user) {
            return $this->sendResponse(['email' => $request->email],'User not found.');
        }
        $OTP = OTP::whereEmail($request->email)->latest()->value('otp');
        if($OTP == $request->otp)
        {
            $user->email_verified_at = now();
            $user->save();
            if ($user->type == 'seller') {
                return response()->json([
                        'user' => $user,
                        'token' => $user->createToken('mobile', ['role:seller'])->plainTextToken,
                    ]);
            }
            else
            {
                return response()->json([
                    'user' => $user,
                    'token' => $user->createToken('mobile', ['role:user'])->plainTextToken,
                ]);
            }
        }
        if($OTP != $request->otp)
        {
            return $this->sendResponse([
                'email' => $request->email,
                'otp' => $request->otp,
            ], 'OTP not matched.');
        }
        
        return $this->sendResponse([
            'email' => $request->email,
            'otp' => $request->otp,
        ], 'Something went wrong.');

    }
    
    /**
     * Login api
     *
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
        $credentials = $request->only('email', 'password');
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json('The provided credentials are incorrect.', 401);
        }
        if ($user->is_delete) {
            return response()->json([
                'success' => false,
                'message' => "You don't have access to login. Please contact support for assistance.",
            ]);
        }
        if ($user->type == 'seller') {
            Auth::attempt($credentials);
            return response()->json([
                'user' => $user,
                'token' => $user->createToken('mobile', ['role:seller'])->plainTextToken,
            ]);
        }
        else
        {
            Auth::attempt($credentials);
            return response()->json([
                'user' => $user,
                'token' => $user->createToken('mobile', ['role:user'])->plainTextToken,
            ]);
        }
        return response()->json([
            'success' => true,
            'message' => 'Something went wrong.',
        ]);
  
    }

    public function logout()
    {
        $user = Auth::user();
        if ($user) {
            // Revoke the current user's token
            $user->currentAccessToken()->delete();
            return response()->json(['message' => 'Successfully logged out.']);

        }
        return response()->json(['message' => 'Something went wrong!']);
 
    }

}