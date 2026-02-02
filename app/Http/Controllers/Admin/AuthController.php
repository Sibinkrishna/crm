<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class AuthController extends Controller
{
    public function adminLoginIndex(){
        if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }
        return view('admin.auth.login');
    }
    public function index(){
        return view('admin.admins.index');
    }
    public function data()
        {
            return DataTables::of(Admin::query())
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    return '
                        <a href="#" class="btn btn-sm btn-primary">Edit</a>
                        <a href="#" class="btn btn-sm btn-danger">Delete</a>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    public function create(){
        $roles = Role::where('guard_name', 'admin')->get();
        return view('admin.admins.create',compact('roles'));
    }
    public function adminAuthStore(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name'     => 'required|string|max:20',
        'username' => 'required|string|max:15|unique:admins,username',
        'email'    => 'required|email|unique:admins,email',
        'role'     => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status'   => false,
            'response' => 'Admin Creation Failed',
            'errors'   => $validator->errors()
        ], 422);
    }

    try {

        // ✅ generate default password
        $defaultPassword = 'Admin@123';
        // OR random (recommended):
        // $defaultPassword = Str::random(10);

        $admin = Admin::create([
            'name'      => $request->name,
            'username'  => $request->username,
            'email'     => $request->email,
            'password'  => Hash::make($defaultPassword),
            'is_active' => true,
        ]);

        // ✅ assign role AFTER save
        $admin->assignRole($request->role);

        return response()->json([
            'status'   => true,
            'response' => 'Admin Created Successfully',
            'password' => $defaultPassword, // optional (for toaster / copy)
            'redirect' => route('admin.index'),
        ], 201);

    } catch (\Exception $e) {

        return response()->json([
            'status'   => false,
            'response' => 'Admin Creation Failed',
            'error'    => $e->getMessage(),
        ], 500);
    }
}


public function login(Request $request)
{
    // Step 1: basic validation
    $validator = Validator::make($request->all(), [
        'user'     => 'required',
        'password' => 'required|min:8',
    ], [
        'user.required'     => 'Please enter username or email',
        'password.required' => 'Please enter password',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors(),
        ], 422);
    }

    $loginValue = $request->user;
    $password   = $request->password;
    $remember = $request->boolean('remember');
    // Step 2: detect field
    $fieldType = filter_var($loginValue, FILTER_VALIDATE_EMAIL)
        ? 'email'
        : 'username';

    // Step 3: check if admin exists
    $admin = Admin::where($fieldType, $loginValue)->first();

    if (!$admin) {
        return response()->json([
            'status' => false,
            'errors' => [
                'user' => ['Username or Email is incorrect'],
            ],
        ], 422);
    }

    // Step 4: check password
    if (!Hash::check($password, $admin->password)) {
        return response()->json([
            'status' => false,
            'errors' => [
                'password' => ['Password is incorrect'],
            ],
        ], 422);
    }

    // Step 5: login
    Auth::guard('admin')->login($admin, $remember);
    $request->session()->regenerate();

    return response()->json([
        'status'   => true,
        'title'   => 'Login Successful',
        'message' => 'Welcome... ' . ucfirst(Auth::guard('admin')->user()->name),
        'redirect' => route('admin.dashboard'),
    ]);
}
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'status'   => true,
            'message'  => 'Logged out successfully',
            'redirect' => route('admin.login'),
        ]);
}

}
