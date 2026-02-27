<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactAdminController extends Controller
{
    public function index()
    {
        // Mengambil pesan terbaru (unread di atas)
        $messages = Contact::latest()->paginate(10);
        return view('admin.contacts.index', compact('messages'));
    }

    public function show($id)
    {
        $message = Contact::findOrFail($id);
        
        // Tandai sebagai 'read' jika statusnya masih 'unread'
        if ($message->status == 'unread') {
            $message->update(['status' => 'read']);
        }

        return view('admin.contacts.show', compact('message'));
    }

    public function destroy($id)
    {
        $message = Contact::findOrFail($id);
        $message->delete();

        return back()->with('success', 'Pesan berhasil dihapus.');
    }
}
