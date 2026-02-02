<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class UsersController extends Controller
{
    public function index(){
        return view('admin.users.index');
    }
    public function data()
        {
            return DataTables::of(User::query())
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
        $roles = Role::get();
        return view('admin.users.create',compact('roles'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:admins',
            'role'     => 'required',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password) ?? Hash::make('123456'),
            'is_active' => true,
        ]);

        $user->assignRole($request->role);

        return response()->json([
            'status' => true,
            'message' => 'User created successfully'
        ]);
    }



}
