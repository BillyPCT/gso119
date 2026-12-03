<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->withCount('orders')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->q;
                $query->where(function ($w) use ($keyword) {
                    $w->where('name', 'like', "%{$keyword}%")
                      ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->role))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all'   => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'buyer' => User::where('role', 'buyer')->count(),
        ];

        return view('dashboard.users.index', compact('users', 'counts'));
    }

    public function create()
    {
        return view('dashboard.users.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'role'     => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        return redirect()
            ->route('dashboard.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('dashboard.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validated($request, $user);

        // Admin tidak boleh menurunkan role akunnya sendiri
        if ($user->id === $request->user()->id && $data['role'] !== 'admin') {
            return back()->withInput()
                ->withErrors(['role' => 'Kamu tidak bisa menurunkan role akunmu sendiri.']);
        }

        // Harus selalu ada minimal satu admin
        if ($user->role === 'admin' && $data['role'] !== 'admin' && $this->adminCount() <= 1) {
            return back()->withInput()
                ->withErrors(['role' => 'Minimal harus ada satu admin.']);
        }

        $payload = [
            'name'  => $data['name'],
            'email' => $data['email'],
            'role'  => $data['role'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        return redirect()
            ->route('dashboard.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Kamu tidak bisa menghapus akunmu sendiri.']);
        }

        if ($user->role === 'admin' && $this->adminCount() <= 1) {
            return back()->withErrors(['user' => 'Admin terakhir tidak bisa dihapus.']);
        }

        // Pesanan ikut terhapus bila user dihapus, jadi diblokir demi menjaga riwayat transaksi
        if ($user->orders()->exists()) {
            return back()->withErrors([
                'user' => 'Pengguna ini punya riwayat transaksi sehingga tidak bisa dihapus.',
            ]);
        }

        $user->delete();

        return redirect()
            ->route('dashboard.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    private function adminCount(): int
    {
        return User::where('role', 'admin')->count();
    }

    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name'     => ['required', 'string', 'min:3', 'max:100'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'role'     => ['required', Rule::in(['admin', 'buyer'])],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(8)],
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'name.min'           => 'Nama minimal 3 karakter.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'role.in'            => 'Role tidak valid.',
            'password.required'  => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);
    }
}