<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Http\Controllers\Controller;

class ContactController extends Controller
{
    public function index()
    {
        return view('number.contact-us'); // Sesuaikan dengan nama file blade Anda
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Cukup tulis seperti ini karena sudah ada 'use' di atas
        Contact::create($validated);

        return back()->with('success', 'Thank you! Your message has been sent.');
    }
}