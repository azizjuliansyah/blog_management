<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index() {
        $users = User::latest('created_at')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function store(Request $request) {
        
        $validator = Validator::make($request->all(), [
           'name' => ['required', 'string', 'max:255'],
           'email' => ['required', 'string', 'max:255', 'lowercase', 'email', 'unique:users,email'],
           'password' => ['required', 'min:8'],
           'role' => ['required', 'in:admin,user'], 
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator, 'creaeUser')->withInput();
        }

        User::create([
           'name' => $request->name, 
           'email' => $request->email, 
           'password' => Hash::make($request->password),
           'role' => $request->role, 
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }
}