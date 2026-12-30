<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\Notifier;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::query()->with(['user', 'order'])->when(request('status'), fn ($q) => $q->where('status', request('status')))->latest('last_reply_at')->paginate(15)->withQueryString();

        return view('admin.tickets', ['tickets' => $tickets]);
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('messages.user', 'user', 'order');

        return view('admin.tickets-show', ['ticket' => $ticket]);
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $data = $request->validate(['body' => ['required', 'string', 'min:2', 'max:3000']]);
        $ticket->messages()->create(['user_id' => $request->user()->id, 'body' => $data['body'], 'is_staff' => true]);
        $ticket->update(['status' => 'answered', 'last_reply_at' => now()]);
        Notifier::send($ticket->user, 'پاسخ پشتیبانی', 'به درخواست «'.$ticket->subject.'» پاسخ داده شد.', route('tickets.show', $ticket), 'chat-bubble-left-right');

        return back()->with('success', 'پاسخ ارسال شد.');
    }

    public function close(Ticket $ticket)
    {
        $ticket->update(['status' => 'closed']);

        return back()->with('info', 'درخواست بسته شد.');
    }
}
