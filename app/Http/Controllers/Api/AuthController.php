<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\OtpVerification;
use Illuminate\Http\Request;
use App\Mail\VerifyEmail;
use App\Models\User;
use Carbon\Carbon;
use Session;
use App\Models\Event;
use App\Models\Action;
use App\Models\EventImg;
use Illuminate\Support\Facades\Http; // 👈 IMPORTANTE para enviar la imagen a vision.activit.me

class AuthController extends Controller
{
    public function register(Request $request)
    {
        try {
            $customMessages = [
                'fname.required' => 'First name is required.',
                'lname.required' => 'Last name is required.',
                'email.required' => 'Email is required.',
                'email.email' => 'Invalid email format.',
                'email.unique' => 'Email has already been taken.',
                'email.max' => 'Email must not exceed 255 characters.',
                'phone.numeric' => 'Phone must be a number.',
                'phone.digits' => 'Phone must be exactly 10 digits.',
                'password.required' => 'Password is required.',
                'password.min' => 'Password must be at least 8 characters long.',
                'password.confirmed' => 'Password confirmation does not match.',
                'profile_pic.image' => 'Profile pic must be an image.',
                'profile_pic.max' => 'Profile pic size must not exceed 2048 kilobytes.',
                'location_id.exists' => 'Invalid city selected.',
                'age.required' => 'Age is required.',
                'age.numeric' => 'Age must be a number.',
                'age.min' => 'Age must be at least 16.',
                'age.max' => 'Age must not exceed 99.'
            ];

            $validator = Validator::make($request->all(), [
                'fname' => 'required|string|max:25',
                'lname' => 'required|string|max:25',
                'email' => 'required|email|unique:users,email|max:32',
                'phone' => 'nullable|numeric',
                'password' => 'required|string|min:8|confirmed',
                'profile_pic' => 'nullable|image|max:2048',
                'location_id' => 'nullable|exists:cities,id',
                'age' => 'required|numeric|min:16|max:99',
                'terms_condition' => 'required|accepted',
            ], $customMessages);

            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'message' => $validator->errors()], 422);
            }

            $registerUserData = $validator->validated();
            $prohibitedEmojis = ['✅', '✔️', '☑️', '🟢', '✓', '🗸', '🆗', '🪪'];
$reservedName = 'jose navarro';
$reservedEmail = 'josenav97@gmail.com';

// Obtener nombre completo y email
$fullName = strtolower(trim(($registerUserData['fname'] ?? '') . ' ' . ($registerUserData['lname'] ?? '')));
$email = strtolower(trim($registerUserData['email'] ?? ''));

// ❌ Bloquear si otro intenta usar el nombre reservado
if ($fullName === $reservedName && $email !== $reservedEmail) {
    return response()->json([
        'status' => 'error',
        'message' => 'This name is reserved and cannot be used.',
    ], 403);
}

// ❌ Bloquear si usan emojis prohibidos en el nombre
foreach ($prohibitedEmojis as $emoji) {
    if ((strpos($registerUserData['fname'], $emoji) !== false || strpos($registerUserData['lname'], $emoji) !== false) && $email !== $reservedEmail) {
        return response()->json([
            'status' => 'error',
            'message' => 'You cannot use special symbols like ✅ in your name.',
        ], 403);
    }
}

            $img = null;

            if ($request->hasFile('profile_pic')) {
                $file = $request->file('profile_pic');

                // Guardar imagen temporalmente
                $tempPath = $file->store('temp', 'public');

                // Enviar imagen al microservicio de Vision
                $response = Http::attach(
                    'image',
                    fopen(storage_path("app/public/{$tempPath}"), 'r'),
                    'profile_pic.jpg'
                )->post('https://vision.activit.me/index.php');

                if (!$response->ok()) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($tempPath);
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Error validating image. Please try again.'
                    ], 422);
                }

                $data = $response->json();
                $unsafe = false;
                $reason = [];

                foreach (['adult', 'violence', 'racy', 'medical', 'spoof'] as $key) {
    if (($data[$key] ?? 0) >= 4) { // solo LIKELY o VERY_LIKELY
        $unsafe = true;
        $reason[] = ucfirst($key);
    }
}


                if ($unsafe) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($tempPath);
                    return response()->json([
                        'status' => 'error',
                        'message' => '⛔ Inappropriate image: ' . implode(', ', $reason)
                    ], 422);
                }
// ❌ Bloquear si ya existe alguien con el mismo nombre y apellido (case insensitive)
$duplicateName = User::whereRaw('LOWER(fname) = ?', [strtolower($request->fname)])
    ->whereRaw('LOWER(lname) = ?', [strtolower($request->lname)])
    ->exists();

if ($duplicateName) {
    return response()->json([
        'status' => 'error',
        'message' => 'A user with the same first and last name already exists.',
    ], 409);
}

                // Imagen válida: mover a su ubicación final
                $fileName = uniqid() . '_' . $file->getClientOriginalName();
                $file->move(public_path('user/profile_pics'), $fileName);
                $img = 'user/profile_pics/' . $fileName;

                \Illuminate\Support\Facades\Storage::disk('public')->delete($tempPath);
            }

            $user = User::create([
                'fname' => $registerUserData['fname'] ?? null,
                'lname' => $registerUserData['lname'] ?? null,
                'email' => $registerUserData['email'] ?? null,
                'password' => Hash::make($registerUserData['password'] ?? null),
                'phone' => $registerUserData['phone'] ?? null,
                'profile_pic' => $img ?? null,
                'location_id' => $registerUserData['location_id'] ?? null,
                'age' => $registerUserData['age'] ?? null,
                'terms_condition' => $registerUserData['terms_condition'] ?? false,
            ]);

            $otp = $this->generateOTP(6);

            OtpVerification::create([
                'email' => $registerUserData['email'],
                'otp' => $otp,
                'expires_at' => $this->calculateDelayTime(10),
            ]);

            $user->otp_sent_at = Carbon::now();
            $user->save();

            $token = $user->createToken('AuthToken')->plainTextToken;

            return response()->json([
                'status' => 'success',
                'message' => 'User registered successfully.',
                'data' => $user,
                'access_token' => $token,
            ]);
        } catch (\Throwable $th) {
            \Log::error('Error en register: ' . $th->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }


    public function login(Request $request)
    {

        try {
            //code...
            $validator = Validator::make($request->all(), [
                'email' => 'required|string|email',
                'password' => 'required|min:8'
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'message' => $validator->errors()], 422);
            }

            $loginUserData = $validator->validated();

            $user = User::with('city')->where('email', $loginUserData['email'])->first();
            if (!$user || !Hash::check($loginUserData['password'], $user->password)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Something went wrong. Please check your email and password.'
                ], 401);
            }
            if ($user->is_delete) {
    return response()->json([
        'status' => 'error',
        'message' => 'This account has been deleted. Please contact support or create a new one.'
    ], 403);
}
            $token = $user->createToken('AuthToken')->plainTextToken;
            return response()->json([
                'status' => 'success',
                'data' => $user,
                'access_token' => $token,
            ]);
        } catch (\Throwable $th) {
         \Log::error('Error en register: ' . $th->getMessage());
         return response()->json([
            'status' => 'error',
            'message' => $th->getMessage(), // 🔍 te mostrará el error real
             ]);
        }
    }

    public function logout()
    {
        auth()->user()->tokens()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Logged out',
        ]);
    }

    public function verifyrequest()
    {
        try {
            $user = auth()->user();

            if (!is_null($user->email_verified_at)) {
                return response()->json([
                    'status' => 'success',
                    'user' => $user,
                    'message' => 'Already verified.',
                ]);
            }

            $otpSentAt = Carbon::parse($user->otp_sent_at ?? null);

            if ($otpSentAt !== null && $otpSentAt->diffInMinutes(now()) >= 2) {

                $otp = $this->generateOTP(6);

                OtpVerification::create([
                    'email' => $user->email,
                    'otp' => $otp,
                    'expires_at' => $this->calculateDelayTime(10),
                ]);

                Mail::to($user->email)->send(new VerifyEmail($otp));
                $user->otp_sent_at = Carbon::now();
                $user->save();

                return response()->json([
                    'status' => 'success',
                    'message' => 'OTP sent successfully.'
                ]);
            }
            return response()->json([
                'status' => 'error',
                'message' => 'Please try again after a few minutes.'
            ]);
        } catch (\Throwable $th) {
         \Log::error('Error en register: ' . $th->getMessage());
         return response()->json([
            'status' => 'error',
            'message' => $th->getMessage(), // 🔍 te mostrará el error real
             ]);
        }
    }

    public function verifyotp(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'otp' => 'required|numeric|digits:6',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'message' => $validator->errors()], 422);
            }
            $user = auth()->user();

            $verify = OtpVerification::whereEmail($user->email ?? null)->latest()->select('otp', 'expires_at')->first();
            if ($verify->expires_at > now()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'The OTP has expired.',
                ]);
            }

            if ($verify->otp == $request->otp) {
                $user->email_verified_at = now();
                $user->save();
                return response()->json([
                    'status' => 'success',
                    'user' => $user,
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'otp' => $request->otp,
                    'user' => $user,
                    'message' => 'The OTP has expired.',
                ]);
            }
        } catch (\Throwable $th) {
         \Log::error('Error en register: ' . $th->getMessage());
         return response()->json([
            'status' => 'error',
            'message' => $th->getMessage(), // 🔍 te mostrará el error real
             ]);
        }
    }

    public function update(Request $request)
{
    $realUserData = [];
    $user = auth()->user();

    try {
        $customMessages = [ /* ... mismos mensajes ... */ ];

        $validator = Validator::make($request->all(), [
            'fname' => 'nullable|string|max:25',
            'lname' => 'nullable|string|max:25',
            'email' => 'nullable|email|max:32|unique:users,email,' . $user->id,
            'phone' => 'nullable|numeric',
            'password' => 'nullable|string|min:8|confirmed',
            'profile_pic' => 'nullable|image|max:2048',
            'location_id' => 'nullable|exists:cities,id',
            'age' => 'nullable|numeric|min:16|max:99',
        ], $customMessages);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()], 422);
        }

        $userData = $validator->validated();
$prohibitedEmojis = ['✅', '✔️', '☑️', '🟢', '✓', '🗸', '🆗', '🪪'];
$reservedName = 'jose navarro';
$reservedEmail = 'josenav97@gmail.com';

$fname = strtolower(trim($userData['fname'] ?? $user->fname));
$lname = strtolower(trim($userData['lname'] ?? $user->lname));
$email = strtolower(trim($userData['email'] ?? $user->email));
$fullName = $fname . ' ' . $lname;

// ❌ Si el nombre completo es "Jose Navarro" y el email no es el autorizado
if ($fullName === $reservedName && $email !== $reservedEmail) {
    return response()->json([
        'status' => 'error',
        'message' => 'This name is reserved and cannot be used.',
    ], 403);
}
// ❌ Bloquear si intenta cambiar a un nombre + apellido ya usado por otro (ignorando mayúsculas)
$newFname = strtolower(trim($userData['fname'] ?? $user->fname));
$newLname = strtolower(trim($userData['lname'] ?? $user->lname));

$duplicateName = User::whereRaw('LOWER(fname) = ?', [$newFname])
    ->whereRaw('LOWER(lname) = ?', [$newLname])
    ->where('id', '!=', $user->id) // ⚠️ excluye al usuario actual
    ->exists();

if ($duplicateName) {
    return response()->json([
        'status' => 'error',
        'message' => 'Another user already has this first and last name. Please choose a different one.',
    ], 409);
}



// ❌ Si hay emojis en fname o lname y el email no es el autorizado
foreach ($prohibitedEmojis as $emoji) {
    if ((strpos($fname, $emoji) !== false || strpos($lname, $emoji) !== false) && $email !== $reservedEmail) {
        return response()->json([
            'status' => 'error',
            'message' => 'You cannot use special symbols like ✅ in your name.',
        ], 403);
    }
}

        foreach ($userData as $k => $val) {
            if (!is_null($val)) {
                if ($k == 'profile_pic' && $request->hasFile('profile_pic')) {
                    $file = $request->file('profile_pic');

                    // 🧪 Validación con Google Vision
                    $tempPath = $file->store('temp', 'public');
                    $response = Http::attach(
                        'image',
                        fopen(storage_path("app/public/{$tempPath}"), 'r'),
                        'profile_pic.jpg'
                    )->post('https://vision.activit.me/index.php');

                    if (!$response->ok()) {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($tempPath);
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Error validating image. Please try again.'
                        ], 422);
                    }

                    $data = $response->json();
                    $unsafe = false;
                    $reason = [];

                    foreach (['adult', 'violence', 'racy', 'medical', 'spoof'] as $key) {
                        if (($data[$key] ?? 0) >= 4) { // LIKELY o VERY_LIKELY
                            $unsafe = true;
                            $reason[] = ucfirst($key);
                        }
                    }

                    if ($unsafe) {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($tempPath);
                        return response()->json([
                            'status' => 'error',
                            'message' => '⛔ Inappropriate image: ' . implode(', ', $reason)
                        ], 422);
                    }

                    // ✅ Imagen aceptada
                    $fileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                    $file->move(public_path('user/profile_pics'), $fileName);
                    $img = 'user/profile_pics/' . $fileName;

                    // Eliminar anterior imagen
                    $old_img = $user->profile_pic;
                    $user->profile_pic = $img;
                    $user->save();

                    \Illuminate\Support\Facades\Storage::disk('public')->delete($tempPath);

                    if ($old_img && file_exists(public_path($old_img))) {
                        @unlink(public_path($old_img));
                    }
                } elseif ($k == 'password') {
                    $user->password = Hash::make($val);
                    $user->save();
                    auth()->user()->tokens()->delete(); // fuerza relogin
                } else {
                    $realUserData[$k] = $val;
                }
            }
        }

        $user->update($realUserData);
$user->load('city');

// 🆕 Guardar preferencias de notificación si vienen en la request
if ($request->has('notif_joined_event')) {
    $user->notif_joined_event = $request->notif_joined_event;
}
if ($request->has('notif_chat_message')) {
    $user->notif_chat_message = $request->notif_chat_message;
}
if ($request->has('notif_carpool')) {
    $user->notif_carpool = $request->notif_carpool;
}
$user->save(); // guardar los nuevos valores

return response()->json([
    'status' => 'success',
    'message' => 'Profile updated successfully.',
    'data' => auth()->user(),
]);

    } catch (\Throwable $th) {
        \Log::error('Error en update: ' . $th->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => $th->getMessage(),
        ]);
    }
}

    public function forget(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:40',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()], 422);
        }
        $data = $validator->validated();

        $user = User::where('email', $data['email'] ?? null)->first();

        if (is_null($user)) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found.',
            ]);
        }

        $token = Password::createToken($user);
        // Save the token to the user record in the database
        $user->password_reset_token = $token;
        $user->save();
        // Send the password reset link via email
        $user->sendPasswordResetNotification($token);

        return response()->json([
            'status' => 'success',
            'message' => 'Check your mail.',
        ]);
    }

    private function generateOTP($length)
    {
        $characters = '0123456789'; // You can include alphabets or other special characters as needed
        $otp = '';
        for ($i = 0; $i < $length; $i++) {
            $otp .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $otp;
    }

    private function calculateDelayTime($min)
    {
        return Carbon::now()->addMinutes($min);
    }
    
  public function deleteAccount(Request $request)
{
    $user = $request->user();

    // 1. Desvincular acciones del usuario
    $user->like()->update(['is_accept' => 0, 'is_like' => 0]);

    // 2. Eliminar eventos creados por el usuario
    $events = \App\Models\Event::with('imgs')->where('user_id', $user->id)->get();

    foreach ($events as $event) {
        // Eliminar acciones de otros usuarios relacionadas con este evento
        \App\Models\Action::where('event_id', $event->id)->delete();

        // Eliminar imágenes del evento y los archivos físicos
        foreach ($event->imgs as $img) {
            $imgPath = public_path($img->image_path);
            if (file_exists($imgPath)) {
                @unlink($imgPath);
            }
            $img->delete();
        }

        // Eliminar el evento en sí
        $event->delete();
    }

    // 3. Eliminar el usuario completamente de la base de datos
    $user->currentAccessToken()->delete(); // Eliminar el token antes de borrar el usuario
    $user->delete();

    return response()->json(['status' => 'success', 'message' => 'Account deleted successfully.']);
}



}
