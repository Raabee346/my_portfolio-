<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string'
        ]);

        $message = Message::create($validated);

    

         Mail::to('raabeeadk@gmail.com')->send(
        new ContactMessageReceived($message)
    );

    return redirect()->back()->with('success', 'Message sent successfully!');
    }   
}
