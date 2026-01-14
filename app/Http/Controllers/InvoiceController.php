<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Client;
use App\Models\Subscription;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    protected $waService;

    public function __construct()
    {
        $this->waService = new WhatsAppService();
    }

    public function index(Request $request)
    {
        $query = Invoice::with(['client', 'subscription']);

        if ($request->filled('status')) {
            if ($request->status === 'overdue') {
                $query->overdue();
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('invoice_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('client', function ($cq) use ($request) {
                      $cq->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $invoices = $query->latest()->paginate(10);

        // Stats
        $totalUnpaid = Invoice::unpaid()->sum('amount');
        $unpaidCount = Invoice::unpaid()->count();
        $overdueCount = Invoice::overdue()->count();

        return view('invoices.index', compact('invoices', 'totalUnpaid', 'unpaidCount', 'overdueCount'));
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();
        $subscriptions = Subscription::with('client')->get();
        
        return view('invoices.create', compact('clients', 'subscriptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'subscription_id' => 'nullable|exists:subscriptions,id',
            'amount' => 'required|numeric|min:0',
            'payment_type' => 'required|in:full,dp,installment',
            'dp_amount' => 'nullable|numeric|min:0',
            'remaining_amount' => 'nullable|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:unpaid,paid,overdue,partial',
        ]);

        // Handle DP payment type
        if ($validated['payment_type'] === 'dp') {
            if (!isset($validated['dp_amount']) || $validated['dp_amount'] <= 0) {
                return back()->withErrors(['dp_amount' => 'Jumlah DP harus diisi untuk pembayaran DP'])->withInput();
            }
            
            if ($validated['dp_amount'] >= $validated['amount']) {
                return back()->withErrors(['dp_amount' => 'Jumlah DP tidak boleh lebih besar atau sama dengan total'])->withInput();
            }
            
            $validated['remaining_amount'] = $validated['amount'] - $validated['dp_amount'];
        }

        if ($validated['status'] === 'paid') {
            $validated['paid_at'] = Carbon::now();
        }

        $invoice = Invoice::create($validated);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Invoice berhasil dibuat!');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['client', 'subscription.service']);
        
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $clients = Client::orderBy('name')->get();
        $subscriptions = Subscription::with('client')->get();
        
        return view('invoices.edit', compact('invoice', 'clients', 'subscriptions'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'subscription_id' => 'nullable|exists:subscriptions,id',
            'amount' => 'required|numeric|min:0',
            'payment_type' => 'required|in:full,dp,installment',
            'dp_amount' => 'nullable|numeric|min:0',
            'remaining_amount' => 'nullable|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:unpaid,paid,overdue,partial',
        ]);

        // Handle DP payment type
        if ($validated['payment_type'] === 'dp') {
            if (!isset($validated['dp_amount']) || $validated['dp_amount'] <= 0) {
                return back()->withErrors(['dp_amount' => 'Jumlah DP harus diisi untuk pembayaran DP'])->withInput();
            }
            
            $validated['remaining_amount'] = $validated['amount'] - $validated['dp_amount'];
        }

        if ($validated['status'] === 'paid' && !$invoice->paid_at) {
            $validated['paid_at'] = Carbon::now();
        }

        $invoice->update($validated);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Invoice berhasil diupdate!');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        
        return redirect()->route('invoices.index')
            ->with('success', 'Invoice berhasil dihapus!');
    }

    public function markAsPaid(Invoice $invoice)
    {
        $invoice->markAsPaid();
        
        return redirect()->back()
            ->with('success', 'Invoice berhasil ditandai sebagai lunas!');
    }

    public function sendWhatsAppReminder(Invoice $invoice)
    {
        $waLink = $this->waService->generatePaymentReminderLink($invoice);
        
        return redirect()->away($waLink);
    }

    public function getWhatsAppLink(Invoice $invoice)
    {
        $waLink = $this->waService->generatePaymentReminderLink($invoice);
        
        return response()->json([
            'success' => true,
            'wa_link' => $waLink,
        ]);
    }

    public function markDpAsPaid(Invoice $invoice)
    {
        if ($invoice->payment_type !== 'dp') {
            return redirect()->back()
                ->with('error', 'Invoice ini bukan tipe pembayaran DP!');
        }

        $invoice->markDpAsPaid();
        
        return redirect()->back()
            ->with('success', 'DP berhasil ditandai sebagai lunas!');
    }

    public function markRemainingAsPaid(Invoice $invoice)
    {
        if ($invoice->payment_type !== 'dp') {
            return redirect()->back()
                ->with('error', 'Invoice ini bukan tipe pembayaran DP!');
        }

        if (!$invoice->isDpPaid()) {
            return redirect()->back()
                ->with('error', 'DP harus dibayar terlebih dahulu!');
        }

        $invoice->markRemainingAsPaid();
        
        return redirect()->back()
            ->with('success', 'Sisa pembayaran berhasil ditandai sebagai lunas!');
    }
}
