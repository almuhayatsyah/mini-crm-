<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Client;
use App\Models\Subscription;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function index()
    {
        // Get upcoming tasks for dashboard widget
        $upcomingTasks = Task::with(['client', 'subscription'])
            ->pending()
            ->upcoming(7)
            ->get();
        
        return view('calendar.index', compact('upcomingTasks'));
    }

    public function events(Request $request)
    {
        $start = $request->input('start');
        $end = $request->input('end');
        
        $tasks = Task::with(['client', 'subscription', 'invoice'])
            ->whereBetween('start_datetime', [$start, $end])
            ->get();
        
        $events = $tasks->map(function($task) {
            return [
                'id' => $task->id,
                'title' => $task->title,
                'start' => $task->start_datetime->toIso8601String(),
                'end' => $task->end_datetime ? $task->end_datetime->toIso8601String() : null,
                'allDay' => $task->all_day,
                'backgroundColor' => $task->type_color,
                'borderColor' => $task->type_color,
                'extendedProps' => [
                    'type' => $task->task_type,
                    'icon' => $task->type_icon,
                    'status' => $task->status,
                    'priority' => $task->priority,
                    'client' => $task->client ? $task->client->name : null,
                    'project' => $task->subscription ? $task->subscription->service->name : null,
                    'assigned_to' => $task->assigned_to,
                    'location' => $task->location,
                    'notes' => $task->notes,
                ],
            ];
        });
        
        return response()->json($events);
    }

    public function create(Request $request)
    {
        $clients = Client::orderBy('name')->get();
        $subscriptions = Subscription::with(['client', 'service'])->orderBy('created_at', 'desc')->get();
        
        // Pre-fill if coming from project or invoice page
        $preselected = [
            'subscription_id' => $request->input('subscription_id'),
            'client_id' => $request->input('client_id'),
            'invoice_id' => $request->input('invoice_id'),
            'date' => $request->input('date'),
        ];
        
        return view('tasks.create', compact('clients', 'subscriptions', 'preselected'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subscription_id' => 'nullable|exists:subscriptions,id',
            'client_id' => 'nullable|exists:clients,id',
            'invoice_id' => 'nullable|exists:invoices,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'task_type' => 'required|in:meeting,photoshoot,delivery,payment,development,posting,revision,other',
            'start_datetime' => 'required|date',
            'end_datetime' => 'nullable|date|after:start_datetime',
            'all_day' => 'nullable',
            'priority' => 'required|in:low,medium,high,urgent',
            'assigned_to' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);
        
        // Ensure all_day is boolean
        $validated['all_day'] = $request->input('all_day', false) == '1' || $request->input('all_day') === true;
        
        $task = Task::create($validated);
        
        return redirect()->route('calendar.index')
            ->with('success', 'Task berhasil ditambahkan!');
    }

    public function show(Task $task)
    {
        $task->load(['client', 'subscription', 'invoice']);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $clients = Client::orderBy('name')->get();
        $subscriptions = Subscription::with(['client', 'service'])->orderBy('created_at', 'desc')->get();
        
        return view('tasks.edit', compact('task', 'clients', 'subscriptions'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'subscription_id' => 'nullable|exists:subscriptions,id',
            'client_id' => 'nullable|exists:clients,id',
            'invoice_id' => 'nullable|exists:invoices,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'task_type' => 'required|in:meeting,photoshoot,delivery,payment,development,posting,revision,other',
            'start_datetime' => 'required|date',
            'end_datetime' => 'nullable|date|after:start_datetime',
            'all_day' => 'nullable',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'assigned_to' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);
        
        // Ensure all_day is boolean
        $validated['all_day'] = $request->input('all_day', false) == '1' || $request->input('all_day') === true;
        
        $task->update($validated);
        
        return redirect()->route('calendar.index')
            ->with('success', 'Task berhasil diupdate!');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        
        return redirect()->route('calendar.index')
            ->with('success', 'Task berhasil dihapus!');
    }

    public function complete(Task $task)
    {
        $task->update(['status' => 'completed']);
        
        return back()->with('success', 'Task marked as completed!');
    }

    public function byDate($date)
    {
        $date = Carbon::parse($date);
        
        $tasks = Task::with(['client', 'subscription', 'invoice'])
            ->forDate($date)
            ->orderBy('start_datetime')
            ->get();
        
        return view('calendar.day-tasks', compact('tasks', 'date'));
    }
}
