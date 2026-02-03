<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Subscription::with(['client', 'service']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->boolean('expiring_soon')) {
            $query->expiringSoon();
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('domain', 'like', '%' . $request->search . '%')
                  ->orWhereHas('client', function ($cq) use ($request) {
                      $cq->where('name', 'like', '%' . $request->search . '%');
                  })
                  ->orWhereHas('service', function ($sq) use ($request) {
                      $sq->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $subscriptions = $query->latest()->paginate(10);
        $expiringSoonCount = Subscription::expiringSoon()->count();

        return view('subscriptions.index', compact('subscriptions', 'expiringSoonCount'));
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();
        $services = Service::orderBy('name')->get();
        
        return view('subscriptions.create', compact('clients', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'service_id' => 'required|exists:services,id',
            'domain' => 'nullable|string|max:255',
            'hosting_provider' => 'nullable|string|max:255',
            'repo_link' => 'nullable|url|max:255',
            'start_date' => 'nullable|date',
            'expired_at' => 'nullable|date|after:start_date',
            'status' => 'required|in:active,expired,suspended',
        ]);

        $subscription = Subscription::create($validated);

        return redirect()->route('subscriptions.show', $subscription)
            ->with('success', 'Subscription berhasil ditambahkan!');
    }

    public function show(Subscription $subscription)
    {
        $subscription->load(['client', 'service', 'invoices']);
        
        return view('subscriptions.show', compact('subscription'));
    }

    public function edit(Subscription $subscription)
    {
        $clients = Client::orderBy('name')->get();
        $services = Service::orderBy('name')->get();
        
        return view('subscriptions.edit', compact('subscription', 'clients', 'services'));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'service_id' => 'required|exists:services,id',
            'domain' => 'nullable|string|max:255',
            'hosting_provider' => 'nullable|string|max:255',
            'repo_link' => 'nullable|url|max:255',
            'start_date' => 'nullable|date',
            'expired_at' => 'nullable|date',
            'status' => 'required|in:active,expired,suspended',
        ]);

        $subscription->update($validated);

        return redirect()->route('subscriptions.show', $subscription)
            ->with('success', 'Subscription berhasil diupdate!');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();
        
        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription berhasil dihapus!');
    }

    public function expiringDomains()
    {
        $subscriptions = Subscription::expiringSoon()
            ->with(['client', 'service'])
            ->orderBy('expired_at')
            ->get();

        return response()->json($subscriptions);
    }
}
