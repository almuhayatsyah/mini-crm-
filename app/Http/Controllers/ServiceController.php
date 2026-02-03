<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::withCount('subscriptions');
        
        // Filter by category if provided
        if ($request->has('category') && in_array($request->category, ['photography', 'web_development'])) {
            $query->where('category', $request->category);
        }
        
        $services = $query->get();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'type' => 'required|in:recurring,one_time',
            'category' => 'required|in:photography,web_development,social_media_advertising',
            'description' => 'nullable|string',
        ]);

        Service::create($validated);

        return redirect()->route('services.index')
            ->with('success', 'Service berhasil ditambahkan!');
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'type' => 'required|in:recurring,one_time',
            'category' => 'required|in:photography,web_development,social_media_advertising',
            'description' => 'nullable|string',
        ]);

        $service->update($validated);

        return redirect()->route('services.index')
            ->with('success', 'Service berhasil diupdate!');
    }

    public function destroy(Service $service)
    {
        if ($service->subscriptions()->exists()) {
            return redirect()->route('services.index')
                ->with('error', 'Tidak bisa hapus service yang masih memiliki subscription!');
        }

        $service->delete();
        
        return redirect()->route('services.index')
            ->with('success', 'Service berhasil dihapus!');
    }
}
