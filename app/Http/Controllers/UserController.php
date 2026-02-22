<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index() {
        $users = User::all();
        return view('admin.users.index', ['users'=> $users]);
    }
    public function edit(User $user) {
        $roles = Role::all();
        return view('admin.users.edit', ['user' => $user , 'roles' => $roles]);
    }
    public function update(UserRequest $user_request, User $user) {
        $user->update($user_request->validated());
        return redirect()->route('admin.users.index')
        ->with('message', 'User Updated');
    }
    public function destroy(User $user) {
        $user->delete();
        return redirect()->route('admin.users.index')
        ->with('message', 'User Deleted.');
    }
}
