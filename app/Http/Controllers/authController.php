<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin(){
        return view('auth/login');
    }

   public function login(Request $request){
    $username = $request->input('username');
    $password = $request->input('password');

    $user = DB::select('SELECT * FROM user WHERE username = ? AND password = ?', [$username, $password]);
    
    if(empty($user)){
        return redirect('/login')->with('error', 'Invalid credentials');
    }

    session()->put('userid', $user[0]->userid);
    session()->put('username', $user[0]->username);
    session()->put('role', $user[0]->role);
    
    return redirect('/requests');
}





    public function register(Request $request){
        $username = $request->input('username');
        $password = $request->input('password');
        $role = $request->input('role', 'requester');

        DB::insert('INSERT INTO user (username, password, role, created_at, updated_at) 
        VALUES(?, ?, ?, NOW(), NOW())', [$username, $password, $role]);
        
        return redirect('/login')->with('success', 'Registration successful');
    }

    public function logout(){
        session()->forget(['userid', 'username', 'role']);
        return redirect('/login');
    }


    public function manageUsers(){
    $users = DB::select('SELECT * FROM user ORDER BY created_at DESC');
    return view('supplyreq/admin/admin_users_index', ['users' => $users]);
    }

    public function addUser(){
    return view('supplyreq/admin/admin_users_add');
    }

    public function createUser(Request $request){
    $username = $request->input('username');
    $password = $request->input('password');
    $role = $request->input('role');

    DB::insert('INSERT INTO user (username, password, role, created_at, updated_at) 
    VALUES(?, ?, ?, NOW(), NOW())', [$username, $password, $role]);
    
    return redirect('/admin/users')->with('success', 'User created successfully');
    }

    public function editUser($id){
    $user = DB::select('SELECT * FROM user WHERE userid = ?', [$id]);
        if(empty($user)){
    return redirect('/admin/users')->with('error', 'User not found');
        }
    return view('supplyreq/admin/admin_users_edit', ['user' => $user[0]]);
    }

    public function updateUser(Request $request, $id){
    $username = $request->input('username');
    $password = $request->input('password');
    $role = $request->input('role');

    DB::update('UPDATE user SET username = ?, password = ?, role = ?, updated_at = NOW() 
    WHERE userid = ?', [$username, $password, $role, $id]);
    
    return redirect('/admin/users')->with('success', 'User updated successfully');
    }

    public function deleteUser($id){
    DB::delete('DELETE FROM user WHERE userid = ?', [$id]);
    return redirect('/admin/users')->with('success', 'User deleted successfully');
    }
}


