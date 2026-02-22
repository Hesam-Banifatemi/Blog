<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index() {
        $permissions = Permission::all();
        return view('admin.permissions.index',
         ['permissions' => $permissions ]
        );
    }
    public function create() {
        return view('admin.permissions.create');
    }
    public function store(Request $request) {
        Permission::create($request->validate
            ([
                'name' => 'required|min:5|max:20|string'
            ])
        );
        return redirect()->route('admin.permissions.index')
        ->with('message', 'New Permission Added.');
    }
    public function edit(Permission $permission) {
        return view('admin.permissions.edit',
        ['permission' => $permission ]);
    }
    public function update(Request $request, Permission $permission) {
        $permission->update($request->validate([
            'name' => 'required|min:5|max:20|string'
        ]));
        return redirect()->route('admin.permissions.index')
        ->with('message', 'Permission Updated.');
    }
    public function destroy(Permission $permission) {
        $permission->delete();
        return redirect()->route('admin.permissions.index')
        ->with('message', 'Permission Deleted!');
    }
}
