<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Halaman Data Users (view).
     */
    public function index()
    {
        return view('admin.users');
    }

    /**
     * Data untuk DataTables.
     */
    public function getData()
    {
        $users = User::all();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data user berhasil diambil',
            'data'    => $users,
        ]);
    }

    /**
     * Simpan user baru.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string',
            'role'     => 'nullable|in:admin,user',
        ]);

        $validate['password'] = bcrypt($validate['password']);

        $user = User::create($validate);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dibuat',
            'data'    => $user,
        ], 201);
    }

    /**
     * Tampilkan satu user.
     */
    public function show(string $id)
    {
        $user = User::find($id);

        if (! $user) {
            return $this->notFound();
        }

        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil diambil',
            'data'    => $user,
        ], 200);
    }

    /**
     * Perbarui user.
     */
    public function update(Request $request, string $id)
    {
        $user = User::find($id);

        if (! $user) {
            return $this->notFound();
        }

        // Validasi di luar try/catch supaya error 422 tetap sampai ke front-end
        $validate = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string',
            'role'     => 'nullable|in:admin,user',
        ]);

        // Password kosong = tidak diubah (jangan sampai tertimpa NULL)
        if (! empty($validate['password'])) {
            $validate['password'] = bcrypt($validate['password']);
        } else {
            unset($validate['password']);
        }

        $user->update($validate);

        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil diperbarui',
            'data'    => $user,
        ], 200);
    }

    /**
     * Hapus user.
     */
    public function destroy(Request $request, string $id)
    {
        $user = User::find($id);

        if (! $user) {
            return $this->notFound();
        }

        // Cegah admin menghapus akunnya sendiri
        if ($request->user()->id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak bisa menghapus akun sendiri',
            ], 422);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus',
        ], 200);
    }

    private function notFound(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Data user tidak ditemukan',
        ], 404);
    }
}