<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'in:admin,staff,customer'],
            'can_access_pos' => ['nullable', 'boolean'],
            'status' => ['required', 'in:active,inactive'],
            'password' => ['required', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'can_access_pos' => $validated['role'] === 'staff' && $request->boolean('can_access_pos'),
            'status' => $validated['status'],
            'password' => Hash::make($validated['password']),
        ]);

        AuditService::log(Auth::user(), 'create_user', User::class, $user->id, [
            'created_user_email' => $user->email,
            'role' => $user->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', "User '{$user->name}' created successfully.");
    }

    public function edit(int $id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'in:admin,staff,customer'],
            'can_access_pos' => ['nullable', 'boolean'],
            'status' => ['required', 'in:active,inactive'],
            'password' => ['nullable', Password::defaults()],
        ]);

        // Self-protection: Admin cannot deactivate themselves or strip their own admin role
        if ($user->id === Auth::id()) {
            if ($validated['status'] !== 'active') {
                return back()->with('error', 'You cannot deactivate your own active account.');
            }
            if ($validated['role'] !== 'admin') {
                return back()->with('error', 'You cannot change your own administrator role.');
            }
        }

        if ($user->isAdmin() && $user->isActive()
            && (($validated['status'] !== 'active' || $validated['role'] !== 'admin')
                && !User::where('role', 'admin')->where('status', 'active')->where('id', '!=', $user->id)->exists())) {
            return back()->with('error', 'Keep at least one active administrator account.');
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->role = $validated['role'];
        $user->status = $validated['status'];
        $user->can_access_pos = $user->role === 'staff' && $request->boolean('can_access_pos');

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        AuditService::log(Auth::user(), 'update_user', User::class, $user->id, [
            'target_user_id' => $user->id,
            'role' => $user->role,
            'status' => $user->status,
        ]);

        return redirect()->route('admin.users.index')->with('success', "User '{$user->name}' updated successfully.");
    }

    public function toggleStatus(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        if ($user->isAdmin() && $user->isActive()
            && !User::where('role', 'admin')->where('status', 'active')->where('id', '!=', $user->id)->exists()) {
            return back()->with('error', 'Keep at least one active administrator account.');
        }

        $user->status = ($user->status === 'active') ? 'inactive' : 'active';
        $user->save();

        AuditService::log(Auth::user(), 'toggle_user_status', User::class, $user->id, [
            'status' => $user->status,
        ]);

        return back()->with('success', "User account status changed to '{$user->status}'.");
    }
}
