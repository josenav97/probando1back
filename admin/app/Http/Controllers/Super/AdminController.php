<?php

namespace App\Http\Controllers\Super;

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
use Auth;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(): View
    {
        return view('admin.admin.index', [
            'users' => Admin::latest('id')->paginate(10)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.admin.create', [
            'roles' => Role::pluck('name')->all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:250',
            'email' => 'required|string|email:rfc,dns|max:250|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'roles' => 'required',
        ]);
        $input = $request->all();
        $input['password'] = Hash::make($request->password);

        $user = Admin::create($input);
        $user->assignRole($request->roles);

        return redirect()->route('super.admin.sub-admins.index')
                ->withSuccess('New admin is added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($admin_id): View
    {
        $user = Admin::findOrFail($admin_id);
        return view('admin.admin.show', [
            'user' => $user
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($admin_id): View
    {
        $user = Admin::findOrFail($admin_id);
        return view('admin.admin.edit', [
            'user' => $user,
            'roles' => Role::pluck('name')->all(),
            'userRoles' => $user->roles->pluck('name')->all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$admin_id): RedirectResponse
    {
        $user = Admin::findOrFail($admin_id);
        $input = $request->all();
 
        if(!empty($request->password)){
            $input['password'] = Hash::make($request->password);
        }else{
            $input = $request->except('password');
        }
        
        $user->update($input);

        $user->syncRoles($request->roles);

        return redirect()->back()
                ->withSuccess('Sub Admin is updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($admin_id): RedirectResponse
    {
        $user = Admin::findOrFail($admin_id);
        $user->syncRoles([]);
        $user->delete();
        return redirect()->route('super.admin.sub-admins.index')
                ->withSuccess('User is deleted successfully.');
    }
}
