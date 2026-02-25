<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OrganisationUserController extends Controller
{
    // Middleware to ensure only authenticated organisation users can access
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'verified']); // adjust as per your setup
    // }

    /**
     * List all users of this organisation
     */
    public function index()
    {
        $organisation_id = auth()->user()->id;

        $users = User::where('organisation_id', $organisation_id)
                     ->whereNotIn('type', ['super admin', 'organisation'])
                     ->get();

        return view('organisation.users.index', compact('users'));
    }

    /**
     * Show create user form
     */
    public function create()
    {
        return view('organisation.users.create');
    }

    /**
     * Store new user
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            // 'password' => 'required|string|min:6|confirmed',
            'password' => 'required|string|min:6',
            // 'type' => 'required|string', // staff, client, etc.
            'mobile_no' => 'nullable|string|max:20',
        ]);

        $organisation_id = auth()->user()->id;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // 'type' => $request->type,
            'type' => 'user',
            'mobile_no' => $request->mobile_no,
            'organisation_id' => $organisation_id,
            'created_by' => $organisation_id,
            'active_status' => 1, // default active
        ]);

        return redirect()->route('organisation.users.index')
                         ->with('success', 'User created successfully.');
    }

    /**
     * Show edit form
     */
    public function edit(User $user)
    {
        // Ensure the user belongs to this organisation
        if ($user->organisation_id != auth()->id()) {
            abort(403);
        }

        return view('organisation.users.edit', compact('user'));
    }

    /**
     * Update user
     */
    public function update(Request $request, User $user)
    {
        if ($user->organisation_id != auth()->id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            // 'type' => 'required|string',
            'mobile_no' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        // $user->type = $request->type;
        $user->mobile_no = $request->mobile_no;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('organisation.users.index')
                         ->with('success', 'User updated successfully.');
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        if ($user->organisation_id != auth()->id()) {
            abort(403);
        }

        $user->delete();

        return redirect()->route('organisation.users.index')
                         ->with('success', 'User deleted successfully.');
    }
}