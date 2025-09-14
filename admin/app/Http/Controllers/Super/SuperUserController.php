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
use Validator;
use Auth;
use Illuminate\Support\Facades\DB;

class SuperUserController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth:super_admin');
    }

   public function user_delete($id)
{
    $user = User::find($id);

    if ($user) {
        // 0) Desvincular de eventos/grupos
        $user->like()->delete();
        // o para solo liberar plaza:
        // $user->like()->update(['is_accept' => 0]);

        // 1) Eliminación física
        $user->delete();

        return redirect()->route('super.admin.users.index')
                         ->with('success', 'User deleted successfully.');
    } else {
        return redirect()->route('super.admin.users.index')
                         ->with('warning', 'Something went wrong!');
    }
}


    /**
     * Display a listing of the resource.
     */

    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::latest('id')->paginate(10)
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
    public function store(Request $request)
    {
        // Validate the request data
        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'location_id' => 'nullable|integer',
            'age' => 'required|numeric|min:15|max:99',
        ]);

        // Handle file upload for profile_pic
        $img = null;
        if ($request->hasFile('profile_pic')) {
            // Get the file from the request
            $file = $request->file('profile_pic');

            // Generate a unique name for the file
            $fileName = uniqid() . '_' . $file->getClientOriginalName();

            // Move the file to the public directory
            $file->move(public_path('user/profile_pics'), $fileName);

            // Update the file path in the database or wherever necessary
            $img = 'user/profile_pics/' . $fileName;
        }

        // Create a new user
        User::create([
    'fname' => strip_tags($request->input('fname')),
    'lname' => strip_tags($request->input('lname')),
    'email' => strip_tags($request->input('email')),
    'phone' => strip_tags($request->input('phone')),
    'profile_pic' => $img,
    'location_id' => $request->input('location_id'),
    'interests_text' => strip_tags($request->input('interests_text')),
    'age' => $request->input('age'),
    'password' => Hash::make('defaultpassword'),
]);

        // Redirect to a desired location with a success message
        return redirect()->route('super.admin.users.index')->with('success', 'User created successfully.');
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
        // Check Only Super Admin can update his own Profile
        return view('admin.users.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Find the user by ID
        $user = User::findOrFail($id);

        // Validate the request data
        $user->update([
    'fname' => strip_tags($request->input('fname')),
    'lname' => strip_tags($request->input('lname')),
    'email' => strip_tags($request->input('email')),
    'phone' => strip_tags($request->input('phone')),
    'location_id' => $request->input('location_id'),
    'age' => $request->input('age'),
]);

        // Handle file upload for profile_pic
        if ($request->hasFile('profile_pic')) {
            // Get the file from the request
            $file = $request->file('profile_pic');

            // Generate a unique name for the file
            $fileName = uniqid() . '_' . $file->getClientOriginalName();

            // Move the file to the public directory
            $file->move(public_path('user/profile_pics'), $fileName);

            // Update the file path in the database
            $user->profile_pic = 'user/profile_pics/' . $fileName;
        }

        // Update the user with the validated data
        $user->update([
            'fname' => $request->input('fname'),
            'lname' => $request->input('lname'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'location_id' => $request->input('location_id'),
            'age' => $request->input('age'),
        ]);

        // Save the user
        $user->save();

        // Redirect to a desired location with a success message
        return redirect()->route('super.admin.users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        // About if user is Super Admin or User ID belongs to Auth User
        $user->update(['is_delete' => ($user->is_delete == 1) ? 0 : 1]);
        $message = $user->is_delete ? 'Active' : 'Inactive';
        return redirect()->route('super.admin.users.index')
            ->withSuccess('User is ' . $message . ' successfully.');
    }

    public function search(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'mail' => 'nullable|string|email|max:255',
            'contact' => 'nullable|string|max:255',
            'authenticate' => 'required|in:1,0',
        ]);

        // Retrieve the input values
        $name = $request->input('name');
        $mail = $request->input('mail');
        $contact = $request->input('contact');
        $authenticate = $request->input('authenticate');

        // Build the query
        $query = User::query();

        if ($name) {
            $query->where('fname', 'like', '%' . $name . '%');
        }

        if ($mail) {
            $query->where('email', 'like', '%' . $mail . '%');
        }

        if ($contact) {
            $query->where('phone', 'like', '%' . $contact . '%');
        }

        $query->where('is_delete', $authenticate);

        // Execute the query and get the results
        $users = $query->paginate(10)->appends($request->all());
        $data = $request->all();
        $search = true;
        return view('admin.users.index', compact('users', 'search', 'data'));
        // return back()->with('users', $users);
    }


    public function toggleVerification($id)
    {
        $user = User::findOrFail($id);
        if ($user->verification == '1') {

            $user->update(['verification' => '0']);
            return redirect()->route('super.admin.users.index')
                ->with('success', 'User has been unverified successfully.');
        } else {
            $user->update(['verification' => '1']);
            return redirect()->route('super.admin.users.index')
                ->with('success', 'User has been verified successfully.');
        }
    }
}
