<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use App\Models\Store;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller

{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        
        $userRole = Auth::user()->getRoleNames()->first();
        if($userRole === 'developer'){
            $users = User::whereNotIn('id', [1])->with('store');
        }else{
            $users = User::where('store_id', auth()->user()->store_id)->whereNot('id', auth()->user()->id)->with('store');
        }

        if ($request->search && $request->search != '') {
            $users->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->role && $request->role != 'all') {
            $users->whereHas('roles', function ($query) use ($request) {
                $query->where('name', $request->role);
            });
        }

        $users = $users->get();

        $roles = Role::all();


        return view('admin.users.index', compact('users', 'roles','request'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userRole = Auth::user()->getRoleNames()->first();
        if($userRole === 'developer'){
            $roles = Role::all();
            $stores = Store::all();
        }else{
            $roles = Role::whereNotIn('name', ['developer','admin'])->get();
            $stores = Store::where('id', auth()->user()->store_id)->get();
        }

        return view('admin.users.create', compact('roles', 'stores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed',
            'role' => 'required|exists:roles,name',
            'store_id' => 'required|exists:stores,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'store_id' => $request->store_id,
        ]);
        $user->assignRole($request->role);

        return redirect()->route('users.index')->with('success', 'User created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::find($id);
        $stores = Store::all();
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'stores', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|exists:roles,name',
            'store_id' => 'required|exists:stores,id',
        ]);

        if ($request->password) {
            $request->validate([
                'password' => 'required|confirmed',
            ]);
            $request->merge(['password' => Hash::make($request->password)]);
        }

        $user = User::find($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->store_id = $request->store_id;
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->save();
        $user->syncRoles($request->role);

        return redirect()->route('users.index')->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully');
    }
}
