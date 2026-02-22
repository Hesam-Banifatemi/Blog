<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index() {
        $roles = Role::all();
        return view('admin.roles.index',
        ['roles' => $roles]
        );
    }
    public function create() {
        return view('admin.roles.create');
    }
    public function store(Request $request) {
        Role::create($request->validate
            ([
                'name' => 'required|min:5|max:20|string'
            ])
        );
        return redirect()->route('admin.roles.index')
        ->with('message', 'New Role Added.');
    }
    public function edit(Role $role) {
        $permissions = Permission::all();
        return view('admin.roles.edit',
         [ 'role' => $role, 'permissions' => $permissions]);
    }
    public function update(Request $request, Role $role) {
        $role->update($request->validate([
            'name' => 'required|min:3|max:20|string'
        ]));
        return redirect()->route('admin.roles.index')
        ->with('message', 'Role Updated.');
    }
    public function destroy(Role $role) {
        $role->delete();
        return redirect()->route('admin.roles.index')
        ->with('message', 'Role Deleted!');
    }
    public function assignPermissions(Request $request, Role $role) {
        $role->permissions()->sync($request->permissions);
        return back()->with('message', 'Permission Assigned To The Intended Role!');
    }
}
