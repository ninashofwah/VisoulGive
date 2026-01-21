<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function contactPage()
    {
        Message::where('user_id', Auth::id())
                ->where('sender', 'admin')
                ->update(['is_read' => true]);

        $messages = Message::where('user_id', Auth::id())
                            ->orderBy('created_at', 'asc')
                            ->get();

        return view('contact', compact('messages'));
    }

    public function userSend(Request $request)
    {
        $request->validate(['message' => 'required']);
        Message::create([
            'user_id' => Auth::id(),
            'message' => $request->message,
            'sender'  => 'user',
            'is_read' => false
        ]);
        return back();
    }

    public function adminIndex()
    {
        $users = User::whereHas('messages')->get();
        return view('admin.messages.index', compact('users'));
    }

    public function adminShow($id)
    {
        $user = User::findOrFail($id);
        Message::where('user_id', $id)
                ->where('sender', 'user')
                ->update(['is_read' => true]);

        $messages = Message::where('user_id', $id)
                            ->orderBy('created_at', 'asc')
                            ->get();

        return view('admin.messages.show', compact('user', 'messages'));
    }

    public function adminSend(Request $request, $userId)
    {
        $request->validate(['message' => 'required']);
        Message::create([
            'user_id' => $userId,
            'message' => $request->message,
            'sender'  => 'admin',
            'is_read' => false
        ]);
        return back();
    }
}