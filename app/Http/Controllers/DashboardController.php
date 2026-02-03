<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Expense;
use App\Models\Subscription;
use App\Models\Ticket;
use App\Models\Task;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Financial Summary
        $totalPaidInvoices = Invoice::paid()->sum('amount');
        $totalExpenses = Expense::sum('amount');
        $netProfit = $totalPaidInvoices - $totalExpenses;

        // Pending Invoices
        $totalUnpaid = Invoice::unpaid()->sum('amount');
        $unpaidCount = Invoice::unpaid()->count();
        $overdueInvoices = Invoice::overdue()->with('client')->limit(5)->get();

        // Expiring Domains
        $expiringDomains = Subscription::expiringSoon()
            ->with(['client', 'service'])
            ->orderBy('expired_at')
            ->limit(5)
            ->get();

        // Open Tickets
        $openTickets = Ticket::open()->with('client')->limit(5)->get();
        $openTicketCount = Ticket::open()->count();
        $inProgressTicketCount = Ticket::inProgress()->count();

        // Client Stats
        $totalClients = Client::count();
        $activeClients = Client::active()->count();
        $leadClients = Client::leads()->count();

        // Monthly Revenue Chart Data (last 6 months)
        $monthlyRevenue = [];
        $monthlyExpenses = [];
        $monthLabels = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthLabels[] = $date->format('M Y');
            
            $monthlyRevenue[] = Invoice::paid()
                ->whereYear('paid_at', $date->year)
                ->whereMonth('paid_at', $date->month)
                ->sum('amount');

            $monthlyExpenses[] = Expense::whereYear('expense_date', $date->year)
                ->whereMonth('expense_date', $date->month)
                ->sum('amount');
        }

        // Upcoming Tasks
        $upcomingTasks = Task::with(['client', 'subscription'])
            ->pending()
            ->upcoming(7)
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalPaidInvoices',
            'totalExpenses',
            'netProfit',
            'totalUnpaid',
            'unpaidCount',
            'overdueInvoices',
            'expiringDomains',
            'openTickets',
            'openTicketCount',
            'inProgressTicketCount',
            'totalClients',
            'activeClients',
            'leadClients',
            'monthlyRevenue',
            'monthlyExpenses',
            'monthLabels',
            'upcomingTasks'
        ));
    }
}
