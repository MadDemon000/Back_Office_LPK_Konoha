<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Normalisasi role user
        $role = strtolower(trim($user->namaRole()));

        // Direktur Utama dapat mengakses semua menu
        if (in_array($role, ['direktur', 'direktur utama'])) {
            return $next($request);
        }

        // Samakan penamaan role user
        if ($role === 'kepala akademik') {
            $role = 'akademik';
        }

        if ($role === 'administrasi') {
            $role = 'admin';
        }

        // Normalisasi role yang diizinkan
        $roles = array_map(function ($item) {
            $item = strtolower(trim($item));

            if ($item === 'kepala akademik') {
                $item = 'akademik';
            }

            if ($item === 'administrasi') {
                $item = 'admin';
            }

            return $item;
        }, $roles);

        // Hilangkan role duplikat
        $roles = array_unique($roles);

        // Periksa hak akses
        if (!in_array($role, $roles)) {

            // Nama role untuk ditampilkan
            $namaRole = [
                'guru' => 'Guru',
                'akademik' => 'Akademik',
                'admin' => 'Administrasi',
            ];

            $akses = implode(' atau ', array_map(function ($item) use ($namaRole) {
                return $namaRole[$item] ?? ucwords($item);
            }, $roles));

            Alert::error(
                'Akses Ditolak!',
                'Maaf, halaman ini hanya dapat diakses oleh: ' . $akses . '.'
            )->flash();

            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
