<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', [
            'users' => User::orderBy('created_at')->paginate(20),
        ]);
    }

    public function toggleAdmin(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Status admin akun sendiri tidak bisa diubah dari sini.');
        }

        $user->update(['is_admin' => ! $user->is_admin]);

        return redirect()->route('admin.users.index')
            ->with('success', $user->is_admin
                ? $user->name.' sekarang admin.'
                : 'Status admin '.$user->name.' dicabut.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Akun sendiri tidak bisa dihapus.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna '.$user->email.' dihapus.');
    }
}
