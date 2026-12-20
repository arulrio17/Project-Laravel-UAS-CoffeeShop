<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::withCount('orders')
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->input('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('username', 'like', $term)->orWhere('email', 'like', $term));
            })
            ->when(in_array($request->input('peran'), [User::ROLE_ADMIN, User::ROLE_CUSTOMER], true), fn ($q) => $q->where('role', $request->input('peran')))
            ->orderByRaw("role = 'admin' desc")->orderBy('name')
            ->paginate(15)->withQueryString();

        return view('admin.users.index', ['users' => $users]);
    }

    public function create()
    {
        return view('admin.users.create', ['user' => new User(['role' => User::ROLE_CUSTOMER, 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        $this->normalize($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash:ascii', 'min:3', 'max:30', 'unique:users,username'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_CUSTOMER])],
        ]);

        User::create($data + ['is_active' => $request->boolean('is_active')]);

        return redirect()->route('admin.users.index')->with('status', 'Akun ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $this->normalize($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash:ascii', 'min:3', 'max:30', Rule::unique('users', 'username')->ignore($user)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_CUSTOMER])],
        ]);
        $active = $request->boolean('is_active');

        // Cegah admin mengunci dirinya sendiri atau menghilangkan admin terakhir
        $losesAdmin = $user->isAdmin() && $user->is_active && ($data['role'] !== User::ROLE_ADMIN || ! $active);
        if ($losesAdmin) {
            if ($user->is($request->user())) {
                throw ValidationException::withMessages(['role' => 'Anda tidak bisa menurunkan atau menonaktifkan akun Anda sendiri.']);
            }
            $this->ensureAnotherAdmin($user);
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']); // kosong = password tidak diubah
        }

        $user->update($data + ['is_active' => $active]);

        return redirect()->route('admin.users.index')->with('status', 'Akun diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }
        if ($user->isAdmin() && $user->is_active) {
            $this->ensureAnotherAdmin($user);
        }

        // Pesanan lama tetap tersimpan (user_id menjadi kosong, nama pelanggan tetap ada)
        $user->delete();

        return back()->with('status', 'Akun dihapus.');
    }

    private function normalize(Request $request): void
    {
        $request->merge([
            'username' => Str::lower(trim((string) $request->input('username'))),
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);
    }

    private function ensureAnotherAdmin(User $except): void
    {
        $others = User::where('role', User::ROLE_ADMIN)->where('is_active', true)->whereKeyNot($except->id)->exists();
        if (! $others) {
            throw ValidationException::withMessages(['role' => 'Harus tersisa minimal satu admin aktif.']);
        }
    }
}
