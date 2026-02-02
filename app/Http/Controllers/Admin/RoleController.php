<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::where('guard_name', 'admin')->get();
        // $permissions = Permission::where('guard_name', 'admin')->get();

        return view('admin.roles.index', compact('roles'));
    }
    public function roleViewData()
    {
        return DataTables::of(
            Role::where('guard_name', 'admin')
        )
        ->addIndexColumn()
        ->addColumn('action', function ($role) {

            $editUrl   = route('admin.roles.edit', $role->id);
            // dd($editUrl);
            $deleteUrl = route('admin.roles.destroy', $role->id);
            // dd($deleteUrl);
            return '
                <a class="btn btn-sm btn-primary"
                    href="'.$editUrl.'"
                >Edit</a>

                <button
                    class="btn btn-sm btn-danger delete-role" type="submit"
                    data-url="'.$deleteUrl.'"
                >Delete</button>
            ';
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name'
        ]);

        Role::create([
            'name' => $request->name,
            'guard_name' => 'admin'
        ]);
        return response()->json([
            'status' => true,
            'title' => 'Successful',
            'message' =>'Role Created Successfully',
            'redirect' => route('admin.roles.index')
        ]);
        // return back()->with('success', 'Role created');
    }

    public function syncPermissions(Request $request, Role $role)
    {
        $role->syncPermissions($request->permissions);
        return back()->with('success', 'Permissions updated');
    }

    public function edit(Role $role)
    {
    //    $role = Role::where('guard_name', 'admin')->findOrFail($role);
       $permissions = Permission::where('guard_name', 'admin')
                                  ->get()
                                  ->groupBy(function ($permission) {
                                return explode('.', $permission->name)[0];
                            });
       return view('admin.roles.edit',compact('permissions','role'));
    }
    public function editModal(Role $role)
    {
        abort_if($role->guard_name !== 'admin', 404);

        return response()->json([
            'title' => 'Edit Role',
            'html'  => view('admin.roles.partials.edit-form', compact('role'))->render()
        ]);
    }


    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id
        ]);

        $role->update([
            'name' => $request->name
        ]);

        return response()->json([
            'status'  => true,
            'title'   => 'Updated',
            'message' => 'Role updated successfully'
        ]);
    }



    public function destroy(Role $role)
{
    $role->delete();

    return response()->json([
        'status'  => true,
        'title'   => 'Deleted',
        'message' => 'Role deleted successfully'
    ]);
}
}
