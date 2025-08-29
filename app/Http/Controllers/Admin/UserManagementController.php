<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Activity;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
	public function index(Request $request)
	{
		// build query for users (include trashed so we can filter)
		$query = User::withTrashed();

		// text search on name or email
		if ($request->filled('q')) {
			$q = $request->q;
			$query->where(function($w) use ($q) {
				$w->where('name', 'like', "%{$q}%")
				  ->orWhere('email', 'like', "%{$q}%");
			});
		}

		// role filter: admin, user, active, archived
		if ($request->filled('role')) {
			$role = $request->role;
			if ($role === 'admin') {
				$query->where('is_admin', true)->whereNull('deleted_at');
			} elseif ($role === 'user') {
				$query->where('is_admin', false)->whereNull('deleted_at');
			} elseif ($role === 'archived') {
				$query->onlyTrashed();
			} elseif ($role === 'active') {
				$query->whereNull('deleted_at');
			}
		}

		// order and paginate (preserve query string)
		$users = $query->orderBy('id', 'asc')->paginate(15)->withQueryString();

		return view('admin.users.index', compact('users'));
	}

	public function edit(User $user)
	{
		// allow editing trashed users as well
		$user = User::withTrashed()->findOrFail($user->id);

		// prevent editing admin accounts via this UI
		if ($user->is_admin) {
			return redirect()->route('admin.users.index')->with('status', 'Admin accounts cannot be edited via this interface.');
		}

		return view('admin.users.edit', compact('user'));
	}

	public function create()
	{
		return view('admin.users.create');
	}

	public function store(Request $request)
	{
		$data = $request->validate([
			'name' => ['required','string','max:255'],
			'email' => ['required','email','max:255', Rule::unique('users')],
			'password' => ['required','string','min:8','confirmed'],
			'is_admin' => ['sometimes','boolean'],
		]);

		$user = User::create([
			'name' => $data['name'],
			'email' => $data['email'],
			'password' => Hash::make($data['password']),
			'is_admin' => $request->has('is_admin') ? (bool)$data['is_admin'] : false,
		]);

		// record activity
		Activity::create([
			'actor_id' => auth()->id(),
			'target_user_id' => $user->id,
			'action' => 'created',
			'message' => 'Created user: '.$user->email,
		]);

		return redirect()->route('admin.users.index')->with('status','User created.');
	}

	public function update(Request $request, User $user)
	{
		// allow updating trashed users as well
		$user = User::withTrashed()->findOrFail($user->id);

		// protect admin accounts from being updated here
		if ($user->is_admin) {
			return redirect()->route('admin.users.index')->with('status', 'Admin accounts cannot be modified via this interface.');
		}

		$data = $request->validate([
			'name' => ['required','string','max:255'],
			'email' => ['required','email','max:255', Rule::unique('users')->ignore($user->id)],
			'password' => ['nullable','string','min:8','confirmed'],
		]);

		$user->name = $data['name'];
		$user->email = $data['email'];

		// if password provided, hash and update
		if (!empty($data['password'])) {
			$user->password = Hash::make($data['password']);
		}

		$user->save();

		// record activity for update
		Activity::create([
			'actor_id' => auth()->id(),
			'target_user_id' => $user->id,
			'action' => 'updated',
			'message' => 'Updated user: '.$user->email,
		]);

		return redirect()->route('admin.users.index')->with('status','User updated.');
	}

	public function destroy(User $user)
	{
		$user = User::withTrashed()->findOrFail($user->id);
		// prevent deleting admin accounts
		if ($user->is_admin) {
			return redirect()->route('admin.users.index')->with('status', 'Admin accounts cannot be deleted.');
		}

		$user->delete(); // soft delete (no-op if already trashed)
		// record activity for delete
		Activity::create([
			'actor_id' => auth()->id(),
			'target_user_id' => $user->id,
			'action' => 'deleted',
			'message' => 'Archived user: '.$user->email,
		]);

		return redirect()->route('admin.users.index')->with('status','User archived.');
	}

	public function restore($id)
	{
		$user = User::onlyTrashed()->findOrFail($id);
		$user->restore();

		// record activity for restore
		Activity::create([
			'actor_id' => auth()->id(),
			'target_user_id' => $user->id,
			'action' => 'restored',
			'message' => 'Restored user: '.$user->email,
		]);

		return redirect()->route('admin.users.index')->with('status','User restored.');
	}

	/**
	 * Return simple JSON stats for the dashboard.
	 */
	public function stats()
	{
		$active = User::whereNull('deleted_at')->count();
		$newSignups = User::whereNull('deleted_at')->where('created_at', '>=', now()->subDays(7))->count();
		$deleted = User::onlyTrashed()->count();
		$admins = User::where('is_admin', true)->count();

		return response()->json([
			'active_users' => $active,
			'new_signups' => $newSignups,
			'deleted_count' => $deleted,
			'admin_count' => $admins,
		]);
	}
}

