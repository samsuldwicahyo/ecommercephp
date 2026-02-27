<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna.
     */
    public function index()
    {
        $users = User::with(['orders' => function($query) {
            $query->where('status', 'completed'); // Hanya jumlahkan yang sudah bayar
        }])
        ->withCount('orders')
        ->latest()
        ->paginate(15);
    
        // Kita hitung total_spent untuk setiap user sebelum dikirim ke view
        $users->getCollection()->transform(function ($user) {
            $user->total_spent = $user->orders->sum('total_price');
            return $user;
        });
    
        return view('admin.users.index', compact('users'));
    }

    /**
     * Menampilkan detail pengguna.
     */
    public function show(User $user)
    {
        // 1. Load relasi yang dibutuhkan
        $user->load(['orders', 'cartItems.product'])->loadCount('orders');

        /**
         * 2. MENGHITUNG TOTAL PENGELUARAN (SPENT)
         * Kita menjumlahkan kolom 'total_price' dari semua order milik user.
         * Gunakan sum() agar lebih efisien.
         */
        $user->total_spent = $user->orders->sum('total_price');

        return view('admin.users.show', compact('user'));
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(Request $request, User $user)
    {
        // 1. Validasi Data
        $validator = Validator::make($request->all(), [
            'first_name'     => 'required|string|max:255',
            'last_name'      => 'required|string|max:255',
            'username'       => 'nullable|string|max:255|unique:users,username,' . $user->id,
            'email'          => 'required|email|max:255|unique:users,email,' . $user->id,
            'status'         => 'required|in:active,inactive,suspended',
            'contact'        => 'nullable|string|max:50',
            'tax_id'         => 'nullable|string|max:50',
            'gender'         => 'nullable|in:male,female,other',
            'country'        => 'nullable|string|max:100',
            'use_as_billing' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // 2. Persiapan Data
        $validatedData = $validator->validated();
        $fullName = trim($validatedData['first_name'] . ' ' . $validatedData['last_name']);

        // 3. Update Database
        $user->update([
            'name'           => $fullName,
            'username'       => $validatedData['username'],
            'email'          => $validatedData['email'],
            'status'         => $validatedData['status'],
            'contact'        => $validatedData['contact'],
            'tax_id'         => $validatedData['tax_id'],
            'gender'         => $validatedData['gender'],
            'country'        => $validatedData['country'],
            'use_as_billing' => $request->has('use_as_billing'),
        ]);

        return redirect()->route('admin.users.show', $user->id)
            ->with('success', 'User ' . $fullName . ' berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(User $user)
    {
        try {
            // Hapus items di keranjang dulu
            if(method_exists($user, 'cartItems')) {
                $user->cartItems()->delete();
            }

            $user->delete();

            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil dihapus.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus user: ' . $e->getMessage());
        }
    }
}