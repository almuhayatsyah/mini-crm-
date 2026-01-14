<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Services\AiService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    protected $aiService;
    protected $waService;

    public function __construct()
    {
        $this->aiService = new AiService();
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

        // Generate AI welcome message if notes are provided
        $welcomeMessage = null;
        if ($client->notes) {
            $welcomeMessage = $this->aiService->generateWelcomeMessage($client);
        }

        if ($welcomeMessage) {
            return redirect()->route('clients.show', $client)
                ->with('success', 'Klien berhasil ditambahkan!')
                ->with('welcome_message', $welcomeMessage);
        }

        return redirect()->route('clients.show', $client)
            ->with('success', 'Klien berhasil ditambahkan!');
    }

    public function show(Client $client)
    {
        $client->load(['subscriptions.service', 'invoices', 'tickets']);
        
        // Get latest AI generated message
        $latestAiLog = $client->aiLogs()->latest()->first();
        
        return view('clients.show', compact('client', 'latestAiLog'));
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

        $notesChanged = $client->notes !== $request->notes;
        $client->update($validated);

        // Regenerate AI message if notes changed
        if ($notesChanged && $client->notes) {
            $welcomeMessage = $this->aiService->generateWelcomeMessage($client);
            if ($welcomeMessage) {
                return redirect()->route('clients.show', $client)
                    ->with('success', 'Klien berhasil diupdate!')
                    ->with('welcome_message', $welcomeMessage);
            }
        }

        return redirect()->route('clients.show', $client)
            ->with('success', 'Klien berhasil diupdate!');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')
            ->with('success', 'Klien berhasil dihapus!');
    }

    public function generateWelcome(Client $client)
    {
        $welcomeMessage = $this->aiService->generateWelcomeMessage($client);
        
        if ($welcomeMessage) {
            return response()->json([
                'success' => true,
                'message' => $welcomeMessage,
                'wa_link' => $this->waService->generateWelcomeLink($client, $welcomeMessage),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal generate pesan. Pastikan API key sudah dikonfigurasi.',
        ], 500);
    }
}
