<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $users = User::query()->orderBy('role')->orderBy('name')->get();

        return view('dashboard.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('dashboard.users.form', [
            'managedUser' => new User([
                'role' => 'admin',
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', 'in:superadmin,kaprodi,admin,dosen'],
            'position' => ['nullable', 'string', 'max:150'],
            'nidn' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'avatar_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $avatar = 'assets/img/blog/author.png';
        if ($request->hasFile('avatar_file')) {
            $avatar = $this->uploadPublicFile($request->file('avatar_file'), 'avatars')['path'];
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'position' => $validated['position'] ?? null,
            'nidn' => $validated['nidn'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'avatar' => $avatar,
            'is_active' => $request->boolean('is_active'),
            'password' => $validated['password'],
        ]);

        ActivityLog::record('create', 'Pengguna & Akses', "Menambahkan pengguna sistem: {$user->name} ({$user->role_label}).", $user->name);

        return redirect()->route('dashboard.users.index')->with('success', 'Pengguna sistem berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('dashboard.users.form', ['managedUser' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:superadmin,kaprodi,admin,dosen'],
            'position' => ['nullable', 'string', 'max:150'],
            'nidn' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'avatar_file' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('avatar_file')) {
            $user->avatar = $this->uploadPublicFile($request->file('avatar_file'), 'avatars', $user->avatar)['path'];
        }

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $isActive = $user->id === Auth::id() ? true : $request->boolean('is_active');

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'position' => $validated['position'] ?? null,
            'nidn' => $validated['nidn'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'is_active' => $isActive,
        ])->save();

        ActivityLog::record('update', 'Pengguna & Akses', "Memperbarui akses pengguna: {$user->name}.", $user->name);

        return redirect()->route('dashboard.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan saat ini.');
        }

        $name = $user->name;
        $this->deletePublicUpload($user->avatar);
        $user->delete();

        ActivityLog::record('delete', 'Pengguna & Akses', "Menghapus akun pengguna {$name}.", $name);

        return redirect()->route('dashboard.users.index')->with('success', 'Akun pengguna berhasil dihapus.');
    }

    public function activities(Request $request): View
    {
        $logs = ActivityLog::query()
            ->with('user')
            ->when($request->filled('module'), fn ($q) => $q->where('module', $request->module))
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->action))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $modules = ActivityLog::query()->select('module')->distinct()->orderBy('module')->pluck('module');

        return view('dashboard.users.activities', compact('logs', 'modules'));
    }
}
