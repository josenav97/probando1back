<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\User;
use Validator;
use File;
use Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    //
    public function __construct()
    {
        if ($this->middleware('auth:admin')) {
            $this->middleware('permission:create-user|edit-user|delete-user', ['only' => ['index','show']]);
            $this->middleware('permission:create-user', ['only' => ['create','store']]);
            $this->middleware('permission:edit-user', ['only' => ['edit','update']]);
            $this->middleware('permission:delete-user', ['only' => ['destroy']]);
        }
    }

    /**
     * Display a listing of the resource.
     */
  

    
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::latest('id')->paginate(3)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|string',
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'c_password' => 'required|same:password',
            'description' => 'nullable|string',
            // 'invitation_code' => 'nullable|string',
            'about' => 'nullable|string',
            'phone_number' => 'nullable|string|digits:10|unique:users,phone_number',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
        $randomCode = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 6);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $file = $request->file('profile_pic');
        $path = null;
        if ($file) {
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(storage_path('app/public/uploads/profile'), $fileName);
            $path = 'uploads/profile/' . $fileName;
        }
   
        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $input['profile_pic'] = $path;
        $input['invitation_code'] = $randomCode;
        $user = User::create($input);
        return redirect()->route('admin.users.index')
                ->withSuccess('New user is added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): View
    {
        return view('admin.users.show', [
            'user' => $user
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|string',
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'c_password' => 'nullable|same:password',
            'description' => 'nullable|string',
            // 'invitation_code' => 'nullable|string',
            'about' => 'nullable|string',
            'phone_number' => 'nullable|integer|digits:10',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
                
        $file = $request->file('profile_pic');
        $path = null;
        if ($file) {
            if ($user->profile_pic) {
                $oldImagePath = storage_path('app/public/' . $user->profile_pic);
                if (File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(storage_path('app/public/uploads/profile'), $fileName);
            $path = 'uploads/profile/' . $fileName;
        }
   
        $input = $request->all();
        if ($input['password']) {
            $input['password'] = Hash::make($input['password']);
        }
        else
        {
            unset($input['password']);
        }
        if ($path) {
            $input['profile_pic'] = $path;
        }
        $user->update($input);
        if ($request->input('roles')) {
            $user->assignRole($request->input('roles'));
        }

        return redirect()->back()->with('success', 'User Updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): RedirectResponse
{
    // 0) Desvincularlo de todos sus eventos/grupos
    //    Si quieres borrar sus actions aceptadas:
    $user->like()->delete();
    //    O bien, si prefieres solo liberar la plaza pero conservar el registro:
    //    $user->like()->update(['is_accept' => 0]);

    // 1) Cambiamos el flag de activo / inactivo
    $newStatus = $user->is_delete ? 0 : 1;
    $user->update(['is_delete' => $newStatus]);

    // 2) Liberar plazas en la tabla `actions` si acabas de desactivar
    if ($newStatus == 1) {
        DB::table('actions')
          ->where('user_id', $user->id)
          ->where('is_accept', 1)
          ->update(['is_accept' => 0]);
    }

    // 3) Redirigir con mensaje
    $msg = $newStatus ? 'Inactive' : 'Active';
    return redirect()->route('admin.users.index')
                     ->withSuccess("User is {$msg} successfully.");
}

}
