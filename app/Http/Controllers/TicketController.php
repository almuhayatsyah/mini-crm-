<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Client;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with('client');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('subject', 'like', '%' . $request->search . '%')
                  ->orWhereHas('client', function ($cq) use ($request) {
                      $cq->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $tickets = $query->latest()->paginate(10);

        // Stats
        $openCount = Ticket::open()->count();
        $inProgressCount = Ticket::inProgress()->count();
        $closedCount = Ticket::closed()->count();

        return view('tickets.index', compact('tickets', 'openCount', 'inProgressCount', 'closedCount'));
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();
        
        return view('tickets.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:open,in_progress,closed',
        ]);

        $ticket = Ticket::create($validated);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket berhasil dibuat!');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('client');
        
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $clients = Client::orderBy('name')->get();
        
        return view('tickets.edit', compact('ticket', 'clients'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:open,in_progress,closed',
        ]);

        $ticket->update($validated);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket berhasil diupdate!');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        
        return redirect()->route('tickets.index')
            ->with('success', 'Ticket berhasil dihapus!');
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,closed',
        ]);

        $ticket->updateStatus($validated['status']);

        return redirect()->back()
            ->with('success', 'Status ticket berhasil diupdate!');
    }

    public function markAsResolved(Ticket $ticket)
    {
        $ticket->markAsResolved();

        return redirect()->back()
            ->with('success', 'Ticket berhasil diselesaikan!');
    }
}
