<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // eager-load role to avoid N+1 and ensure role is available in the view
        $users = User::with('role')->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::where('is_active', true)->get();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'password' => 'required|string|min:5|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        // Handle file upload
        if ($request->hasFile('profile_pic')) {
            $file = $request->file('profile_pic');
            // Store in storage/app/public/profile_pics/ with unique name
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('profile_pics', $filename, 'public');
            $validatedData['profile_pic'] = $filename;
        }

        User::create($validatedData);

        return redirect()->route('users.index')->with('success', 'User added successfully.');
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
        $user = User::findOrFail($id);
        $roles = Role::where('is_active', true)->get();
        return view('admin.users.edit', compact('user', 'roles' ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email,' . $user->id,
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'role_id' => 'required|exists:roles,id',
        ]);

        // Handle file upload
        if ($request->hasFile('profile_pic')) {
            $file = $request->file('profile_pic');
            // Delete old profile pic if it exists and is not default
            if ($user->profile_pic && $user->profile_pic !== 'user.png') {
                Storage::disk('public')->delete('profile_pics/' . $user->profile_pic);
            }
            // Store new file
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('profile_pics', $filename, 'public');
            $validatedData['profile_pic'] = $filename;
        }

        $user->update($validatedData);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
