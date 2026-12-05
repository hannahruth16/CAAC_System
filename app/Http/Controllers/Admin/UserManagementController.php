<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Registration;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{

    /**
     * Display the User Management page.
     */
    public function index(Request $request)
    {
        $statuses = [
            'active',
            'deactivated',
            'blocked',
        ];

        // Get account counts for blocked
        $blockedCount = User::where('account_status', 'blocked')->count();

        // Default tab
        $status = strtolower($request->query('status', 'active'));

        // Validate selected status
        if (!in_array($status, $statuses, true)) {
            $status = 'active';
        }

        // Retrieve user accounts only
        $query = User::with('role')
            ->where('account_status', $status);

        // Search username and email
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Pagination
        $users = $query
            ->orderBy('user_id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.user-management.index', compact(
            'users',
            'statuses',
            'status',
            'blockedCount'
        ));
    }

 
    /**
     * Update account information.
     */
    public function updateAccount(Request $request, $userId)
    {
        $user = User::where('user_id', $userId)->firstOrFail();

        $previousStatus = $user->account_status;

        $validated = $request->validate([

            'username' => [
                'required',
                'string',
                'max:255',
                'unique:users,username,' . $user->user_id . ',user_id',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $user->user_id . ',user_id',
            ],

            'account_status' => [
                'required',
                'in:active,deactivated,blocked',
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

            'password_confirmation' => [
                'nullable',
                'required_with:password',
                'string',
            ],

        ]);

        // Update account information
        $user->username = $validated['username'];
        $user->email = $validated['email'];
        $user->account_status = $validated['account_status'];

        // Reset failed login attempts when a blocked account is activated
        if (
            $previousStatus === 'blocked' &&
            $validated['account_status'] === 'active'
        ) {
            $user->failed_login_attempts = 0;
        }

        // Reset failed attempts when manually activating a deactivated account as well
        if (
            $previousStatus === 'deactivated' &&
            $validated['account_status'] === 'active'
        ) {
            $user->failed_login_attempts = 0;
        }

        // Update password only if provided
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users.index', [
                'status' => $validated['account_status'],
            ])
            ->with('success', 'Account information updated successfully.');
    }

}