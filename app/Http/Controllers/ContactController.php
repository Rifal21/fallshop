<?php

namespace App\Http\Controllers;

use App\Jobs\SendContactEmail;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('users.contact.index');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|max:1000',
            'phone'   => 'nullable|string|max:15',
        ]);

        $data = [
            'name'    => $request->input('name'),
            'email'   => $request->input('email'),
            'subject' => $request->input('subject'),
            'phone'   => $request->input('phone'),
            'message' => $request->input('message'),
        ];

        // Kirim ke queue
        SendContactEmail::dispatch($data);

        return back()->with('success', 'Pesan Anda berhasil dikirim!');
    }
}
