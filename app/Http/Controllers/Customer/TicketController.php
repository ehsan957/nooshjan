<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = auth()->user()->tickets()->latest()->paginate(10);

        return view('tickets.index', ['tickets' => $tickets]);
    }

    public function create()
    {
        return view('tickets.create', [
            'orders' => auth()->user()->orders()->latest()->take(20)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:order,payment,account,cook,other'],
            'order_id' => ['nullable', 'integer'],
            'body' => ['required', 'string', 'min:10', 'max:3000'],
        ], [], ['body' => 'متن پیام']);

        $order = $data['order_id'] ? auth()->user()->orders()->find($data['order_id']) : null;

        $ticket = Ticket::query()->create([
            'number' => 'T-'.now()->format('ymd').'-'.random_int(1000, 9999),
            'user_id' => $request->user()->id,
            'order_id' => $order?->id,
            'subject' => $data['subject'],
            'category' => $data['category'],
            'status' => 'open',
            'last_reply_at' => now(),
        ]);
        $ticket->messages()->create(['user_id' => $request->user()->id, 'body' => $data['body'], 'is_staff' => false]);

        return redirect()->route('tickets.show', $ticket)->with('success', 'درخواست پشتیبانی ثبت شد. به‌زودی پاسخ می‌گیرید.');
    }

    public function show(Ticket $ticket)
    {
        abort_unless((int) $ticket->user_id === (int) auth()->id(), 403);
        $ticket->load('messages.user', 'order');

        return view('tickets.show', ['ticket' => $ticket]);
    }

    public function reply(Request $request, Ticket $ticket)
    {
        abort_unless((int) $ticket->user_id === (int) auth()->id(), 403);
        $data = $request->validate(['body' => ['required', 'string', 'min:2', 'max:3000']], [], ['body' => 'متن پیام']);

        $ticket->messages()->create(['user_id' => $request->user()->id, 'body' => $data['body'], 'is_staff' => false]);
        $ticket->update(['status' => 'open', 'last_reply_at' => now()]);

        return back()->with('success', 'پیام شما ارسال شد.');
    }
}
