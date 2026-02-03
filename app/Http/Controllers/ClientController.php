<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    protected $waService;

    public function __construct()
    {
        $this->waService = new WhatsAppService();
    }

    public function index(Request $request)
    {
        $query = Client::query();

        if ($request->filled('status')) {
            $query->status($request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('business_name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        $clients = $query->latest()->paginate(10);

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'business_name' => 'nullable|string|max:255',
            'phone' => 'required|string|max:20|unique:clients',
            'address' => 'nullable|string',
            'status' => 'required|in:lead,active,churn',
            'notes' => 'nullable|string',
        ]);

        $client = Client::create($validated);

        return redirect()->route('clients.show', $client)
            ->with('success', 'Klien berhasil ditambahkan!');
    }

    public function show(Client $client)
    {
        $client->load(['subscriptions.service', 'invoices', 'tickets']);
        
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'business_name' => 'nullable|string|max:255',
            'phone' => 'required|string|max:20|unique:clients,phone,' . $client->id,
            'address' => 'nullable|string',
            'status' => 'required|in:lead,active,churn',
            'notes' => 'nullable|string',
        ]);

        $client->update($validated);

        return redirect()->route('clients.show', $client)
            ->with('success', 'Klien berhasil diupdate!');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')
            ->with('success', 'Klien berhasil dihapus!');
    }
}
