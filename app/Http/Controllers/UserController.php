<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super_admin']);
    }

    /**
     * Display a listing of system users (Admins & Super Admins).
     */
    public function index(Request $request): View
    {
        $query = User::query();

        // Search by name or email
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        // Filter by status
        if ($request->has('status') && $request->input('status') !== '') {
            $query->where('is_active', (bool) $request->input('status'));
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        // Summary Statistics
        $summary = [
            'total' => User::count(),
            'super_admin' => User::where('role', 'super_admin')->count(),
            'admin' => User::where('role', 'admin')->count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
        ];

        return view('users.index', compact('users', 'summary'));
    }

    /**
     * Show the form for creating a new administrator.
     */
    public function create(): View
    {
        return view('users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::record(
            'CREATE',
            'user',
            "Menambahkan akun administrator baru: {$user->name} ({$user->email}) dengan peran {$user->role}",
            $user
        );

        return redirect()->route('users.index')
            ->with('success', "Akun administrator '{$user->name}' berhasil dibuat.");
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $currentUserId = auth()->id();

        // Safety: Prevent Super Admin from demoting their own role if they are the only Super Admin
        if ($user->id === $currentUserId && $request->role !== 'super_admin') {
            $superAdminCount = User::where('role', 'super_admin')->where('is_active', true)->count();
            if ($superAdminCount <= 1) {
                return back()->withInput()->with('error', 'Anda tidak dapat menurunkan peran akun Anda sendiri karena merupakan satu-satunya Super Admin aktif.');
            }
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        // Safety: Cannot deactivate own account via edit
        if ($user->id !== $currentUserId) {
            $data['is_active'] = $request->boolean('is_active');
        }

        // Reset password if filled
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        ActivityLog::record(
            'UPDATE',
            'user',
            "Memperbarui profil akun administrator: {$user->name} ({$user->email})" . ($request->filled('password') ? ' [Termasuk Reset Password]' : ''),
            $user
        );

        return redirect()->route('users.index')
            ->with('success', "Data administrator '{$user->name}' berhasil diperbarui.");
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        // 1. Strict Self-Deletion Protection
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'Operasi ditolak: Super Admin DILARANG menghapus akunnya sendiri demi integritas sistem.');
        }

        // 2. Prevent deleting the last Super Admin
        if ($user->isSuperAdmin()) {
            $otherSuperAdmins = User::where('role', 'super_admin')->where('id', '!=', $user->id)->count();
            if ($otherSuperAdmins === 0) {
                return redirect()->route('users.index')
                    ->with('error', 'Operasi ditolak: Tidak dapat menghapus Super Admin terakhir pada sistem.');
            }
        }

        $userName = $user->name;
        $userEmail = $user->email;

        try {
            DB::transaction(function () use ($user, $userName, $userEmail) {
                // Delete user (foreign key constraints on activity_logs have user_id nullable or cascade)
                $user->delete();

                ActivityLog::record(
                    'DELETE',
                    'user',
                    "Menghapus akun administrator: {$userName} ({$userEmail})"
                );
            });

            return redirect()->route('users.index')
                ->with('success', "Akun administrator '{$userName}' berhasil dihapus dari sistem.");
        } catch (\Exception $e) {
            // If relational constraints prevent hard delete, deactivate the user safely
            $user->update(['is_active' => false]);

            ActivityLog::record(
                'UPDATE',
                'user',
                "Menonaktifkan akun '{$userName}' karena memiliki relasi data riwayat transaksi/mutasi."
            );

            return redirect()->route('users.index')
                ->with('warning', "Akun '{$userName}' memiliki jejak riwayat transaksi sehingga tidak dapat dihapus permanen. Status akun telah diubah menjadi NONAKTIF.");
        }
    }

    /**
     * Toggle user active / inactive status.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        // Safety: Cannot deactivate own account
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'Operasi ditolak: Anda tidak dapat menonaktifkan akun Anda sendiri saat sedang masuk.');
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        $statusText = $user->is_active ? 'diaktifkan kembali' : 'dinonaktifkan';

        ActivityLog::record(
            'UPDATE',
            'user',
            "Mengubah status akun {$user->name} ({$user->email}) menjadi " . ($user->is_active ? 'AKTIF' : 'NONAKTIF'),
            $user
        );

        return redirect()->route('users.index')
            ->with('success', "Status akun '{$user->name}' berhasil {$statusText}.");
    }
}
