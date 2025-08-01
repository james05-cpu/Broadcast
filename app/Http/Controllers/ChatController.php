<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\MessageSent;

class ChatController extends Controller
{
    public function index()
    {
        $messages = session('chat_history', []);
        return view('chat', compact('messages'));
    }

    public function send(Request $request)
    {
        $username = $request->username;
        $message = $request->message;

        // Save to session
        $chatHistory = session('chat_history', []);
        $chatHistory[] = ['username' => $username, 'message' => $message];
        session(['chat_history' => $chatHistory]);

        event(new MessageSent($username, $message));

        return ['status' => 'Message Sent!'];
    }
}
