<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Expense;
use App\Models\Subscription;
use App\Models\Ticket;
use App\Exports\ClientsExport;
use App\Exports\InvoicesExport;
use App\Exports\ExpensesExport;
use App\Exports\SubscriptionsExport;
use App\Exports\TicketsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    // ==================== CLIENTS ====================
    
    public function clientsExcel()
    {
        return Excel::download(new ClientsExport, 'clients_' . date('Y-m-d') . '.xlsx');
    }

    public function clientsPdf()
    {
        $clients = Client::orderBy('name')->get();
        $pdf = Pdf::loadView('exports.clients-pdf', compact('clients'));
        return $pdf->download('clients_' . date('Y-m-d') . '.pdf');
    }

    // ==================== INVOICES ====================
    
    public function invoicesExcel(Request $request)
    {
        $status = $request->get('status');
        return Excel::download(new InvoicesExport($status), 'invoices_' . date('Y-m-d') . '.xlsx');
    }

    public function invoicesPdf(Request $request)
    {
        $query = Invoice::with(['client', 'subscription'])->orderBy('created_at', 'desc');
        
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        $invoices = $query->get();
        $totalAmount = $invoices->sum('amount');
        $totalPaid = $invoices->where('status', 'paid')->sum('amount');
        $totalUnpaid = $invoices->where('status', '!=', 'paid')->sum('amount');
        
        $pdf = Pdf::loadView('exports.invoices-pdf', compact('invoices', 'totalAmount', 'totalPaid', 'totalUnpaid'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('invoices_' . date('Y-m-d') . '.pdf');
    }

    public function invoiceSinglePdf(Invoice $invoice)
    {
        $pdf = Pdf::loadView('exports.invoice-single-pdf', compact('invoice'));
        return $pdf->download('invoice_' . $invoice->invoice_number . '.pdf');
    }

    // ==================== EXPENSES ====================
    
    public function expensesExcel(Request $request)
    {
        $category = $request->get('category');
        return Excel::download(new ExpensesExport($category), 'expenses_' . date('Y-m-d') . '.xlsx');
    }

    public function expensesPdf(Request $request)
    {
        $query = Expense::orderBy('expense_date', 'desc');
        
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }
        
        $expenses = $query->get();
        $totalExpenses = $expenses->sum('amount');
        $categoryBreakdown = $expenses->groupBy('category')->map->sum('amount');
        
        $pdf = Pdf::loadView('exports.expenses-pdf', compact('expenses', 'totalExpenses', 'categoryBreakdown'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('expenses_' . date('Y-m-d') . '.pdf');
    }

    // ==================== SUBSCRIPTIONS ====================
    
    public function subscriptionsExcel()
    {
        return Excel::download(new SubscriptionsExport, 'subscriptions_' . date('Y-m-d') . '.xlsx');
    }

    public function subscriptionsPdf()
    {
        $subscriptions = Subscription::with(['client', 'service'])->orderBy('expired_at')->get();
        $pdf = Pdf::loadView('exports.subscriptions-pdf', compact('subscriptions'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('subscriptions_' . date('Y-m-d') . '.pdf');
    }

    // ==================== TICKETS ====================
    
    public function ticketsExcel(Request $request)
    {
        $status = $request->get('status');
        return Excel::download(new TicketsExport($status), 'tickets_' . date('Y-m-d') . '.xlsx');
    }

    public function ticketsPdf(Request $request)
    {
        $query = Ticket::with('client')->orderBy('created_at', 'desc');
        
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        $tickets = $query->get();
        
        $pdf = Pdf::loadView('exports.tickets-pdf', compact('tickets'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('tickets_' . date('Y-m-d') . '.pdf');
    }

    // ==================== FINANCIAL REPORT ====================
    
    public function financialReportPdf(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        $invoices = Invoice::where('status', 'paid')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->with('client')
            ->get();
        
        $expenses = Expense::whereBetween('expense_date', [$startDate, $endDate])->get();
        
        $totalIncome = $invoices->sum('amount');
        $totalExpenses = $expenses->sum('amount');
        $netProfit = $totalIncome - $totalExpenses;
        
        $pdf = Pdf::loadView('exports.financial-report-pdf', compact(
            'invoices', 'expenses', 'totalIncome', 'totalExpenses', 'netProfit', 'startDate', 'endDate'
        ));
        
        return $pdf->download('financial_report_' . $startDate . '_to_' . $endDate . '.pdf');
    }
}
