<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Order;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $orderId = $request->get('order_id');
        
        $query = Message::with(['sender', 'receiver', 'order'])
            ->where(function($q) {
                $q->where('sender_id', auth()->id())
                  ->orWhere('receiver_id', auth()->id());
            });

        if ($orderId) {
            $query->where('order_id', $orderId);
        }

        $messages = $query->latest()->paginate(50);

        return view('messages.index', compact('messages', 'orderId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string',
            'order_id' => 'nullable|exists:orders,id',
        ]);

        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'order_id' => $request->order_id,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message sent!');
    }
}



