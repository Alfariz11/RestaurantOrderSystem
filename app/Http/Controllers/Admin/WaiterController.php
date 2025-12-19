<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

use Illuminate\Support\Facades\DB;

class WaiterController extends Controller
{
    // Menampilkan daftar waiter
    public function index()
    {
        $waiters = User::where('role', UserRole::WAITER)->latest()->get();
        return view('admin.waiters.index', compact('waiters'));
    }

    // Form tambah waiter
    public function create()
    {
        return view('admin.waiters.create');
    }

    // Proses simpan waiter baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        DB::transaction(function () use ($request) {
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => UserRole::WAITER, // Paksa role jadi Waiter
            ]);
        });

        return redirect()->route('admin.waiters.index')->with('success', 'Akun Waiter berhasil dibuat.');
    }

    // Hapus waiter
    public function destroy(User $waiter)
    {
        DB::transaction(function () use ($waiter) {
            $waiter->delete();
        });

        return redirect()->route('admin.waiters.index')->with('success', 'Akun Waiter dihapus.');
    }
}