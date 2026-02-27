<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // ... (metode show() tidak berubah)
    public function show()
    {
        $countries = [
            'ID' => 'Indonesia',
            'US' => 'United States',
            'IN' => 'India',
            'GB' => 'United Kingdom',
            'FR' => 'France',
            // Tambahkan semua negara yang Anda butuhkan
        ];
        // Pastikan view path sudah benar:
        return view('partials.account.my-account', compact('countries')); 
    }

    /**
     * Memperbarui informasi profil pengguna.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi Data
        // Simpan hasil validasi ke variabel $validated
        $validated = $request->validate([ 
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:50'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'country' => ['nullable', 'string', 'max:10'],
        ]);

        // 2. Persiapan Data
        // Gunakan $validated untuk mengambil nilai
        $fullName = trim($validated['first_name'] . ' ' . $validated['last_name']);

        $updateData = [
            'name' => $fullName,
            'contact' => $validated['contact'], // Ambil nilai dari $validated
            'gender' => $validated['gender'],   // Ambil nilai dari $validated
            'country' => $validated['country'], // <<< PERBAIKAN UTAMA: Ambil nilai dari $validated['country'] >>>
        ];

        // 3. Update Database
        // dd($updateData); // Gunakan ini untuk memastikan data sudah benar sebelum update
        $user->update($updateData);

        // 4. Redirect dengan pesan sukses
        return redirect()->route('profile.show')
            ->with('success', 'Profile information updated successfully!');
    }
}