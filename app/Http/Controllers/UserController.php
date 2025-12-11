<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // Show the Add User form
    public function create()
    {
        return view('admin.add_user'); // matches the blade file name
    }

    // Handle the form submission
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6',
            'role' => 'required|string'
        ]);

        User::create([
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        return redirect('/admin/users')->with('success', 'User added successfully.');
    }

    public function edit($id)
{
    $user = User::findOrFail($id); // fetch user by ID
    return view('admin.edit_user', compact('user'));
}

// Handle the form submission
    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|string|unique:users,username,' . $id,
            'password' => 'required|string|min:6',
            'role' => 'required|string'
        ]);

        $user = User::findOrFail($id);
        $user->username = $request->username;
        $user->password = bcrypt($request->password);
        $user->role = $request->role;
        $user->save();

        return redirect('/admin/users')->with('success', 'User updated successfully.');
    }

// Show confirmation page
    public function confirmDelete($id)
    {
        $user = User::findOrFail($id);
        return view('admin.delete_user', compact('user'));
    }

// Handle the actual deletion
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect('/admin/users')->with('success', 'User deleted successfully.');
    }


}
