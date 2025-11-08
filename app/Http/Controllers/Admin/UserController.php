<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $users = User::query()
            ->when($q, fn($qry, $v) => $qry->where('name','LIKE',"%{$v}%")->orWhere('phone','LIKE',"%{$v}%"))
            ->paginate(10);
        return view('admin.users.index', compact('users', 'q'));
    }

    public function create() { return view('admin.users.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|min:6|max:20|unique:users,phone',
            'blood_group' => ['required', Rule::in(['A+','A-','B+','B-','AB+','AB-','O+','O-'])],
            'password' => 'required|min:6|confirmed',
            'city' => 'nullable|string|max:100',
            'role' => ['required', Rule::in(['user','admin'])],
        ]);

        User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'blood_group' => $data['blood_group'],
            'password' => Hash::make($data['password']),
            'city' => $data['city'] ?? null,
            'role' => $data['role'],
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(User $user) { return view('admin.users.edit', compact('user')); }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required','string','min:6','max:20', Rule::unique('users','phone')->ignore($user->id)],
            'blood_group' => ['required', Rule::in(['A+','A-','B+','B-','AB+','AB-','O+','O-'])],
            'password' => 'nullable|min:6|confirmed',
            'city' => 'nullable|string|max:100',
            'role' => ['required', Rule::in(['user','admin'])],
        ]);

        $user->name = $data['name'];
        $user->phone = $data['phone'];
        $user->blood_group = $data['blood_group'];
        $user->city = $data['city'] ?? null;
        $user->role = $data['role'];
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}
