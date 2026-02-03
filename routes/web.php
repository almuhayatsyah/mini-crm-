<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TaskController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Clients
Route::resource('clients', ClientController::class);

// Subscriptions (Technical Assets)
Route::resource('subscriptions', SubscriptionController::class);
Route::get('api/subscriptions/expiring', [SubscriptionController::class, 'expiringDomains'])->name('subscriptions.expiring');

// Services
Route::resource('services', ServiceController::class)->except(['show']);

// Invoices
Route::resource('invoices', InvoiceController::class);
Route::post('invoices/{invoice}/mark-paid', [InvoiceController::class, 'markAsPaid'])->name('invoices.mark-paid');
Route::post('invoices/{invoice}/mark-dp-paid', [InvoiceController::class, 'markDpAsPaid'])->name('invoices.mark-dp-paid');
Route::post('invoices/{invoice}/mark-remaining-paid', [InvoiceController::class, 'markRemainingAsPaid'])->name('invoices.mark-remaining-paid');
Route::get('invoices/{invoice}/wa-reminder', [InvoiceController::class, 'sendWhatsAppReminder'])->name('invoices.wa-reminder');
Route::get('api/invoices/{invoice}/wa-link', [InvoiceController::class, 'getWhatsAppLink'])->name('invoices.wa-link');

// Expenses
Route::resource('expenses', ExpenseController::class);

// Tickets
Route::resource('tickets', TicketController::class);
Route::post('tickets/{ticket}/update-status', [TicketController::class, 'updateStatus'])->name('tickets.update-status');
Route::post('tickets/{ticket}/resolve', [TicketController::class, 'markAsResolved'])->name('tickets.resolve');

// Calendar & Tasks
Route::get('/calendar', [TaskController::class, 'index'])->name('calendar.index');
Route::get('/calendar/events', [TaskController::class, 'events'])->name('calendar.events');
Route::get('/calendar/date/{date}', [TaskController::class, 'byDate'])->name('calendar.date');
Route::resource('tasks', TaskController::class);
Route::post('tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');

// Exports
use App\Http\Controllers\ExportController;

Route::prefix('export')->name('export.')->group(function () {
    // Clients
    Route::get('clients/excel', [ExportController::class, 'clientsExcel'])->name('clients.excel');
    Route::get('clients/pdf', [ExportController::class, 'clientsPdf'])->name('clients.pdf');
    
    // Invoices
    Route::get('invoices/excel', [ExportController::class, 'invoicesExcel'])->name('invoices.excel');
    Route::get('invoices/pdf', [ExportController::class, 'invoicesPdf'])->name('invoices.pdf');
    Route::get('invoices/{invoice}/pdf', [ExportController::class, 'invoiceSinglePdf'])->name('invoice.pdf');
    
    // Expenses
    Route::get('expenses/excel', [ExportController::class, 'expensesExcel'])->name('expenses.excel');
    Route::get('expenses/pdf', [ExportController::class, 'expensesPdf'])->name('expenses.pdf');
    
    // Subscriptions
    Route::get('subscriptions/excel', [ExportController::class, 'subscriptionsExcel'])->name('subscriptions.excel');
    Route::get('subscriptions/pdf', [ExportController::class, 'subscriptionsPdf'])->name('subscriptions.pdf');
    
    // Tickets
    Route::get('tickets/excel', [ExportController::class, 'ticketsExcel'])->name('tickets.excel');
    Route::get('tickets/pdf', [ExportController::class, 'ticketsPdf'])->name('tickets.pdf');
    
    // Financial Report
    Route::get('financial-report/pdf', [ExportController::class, 'financialReportPdf'])->name('financial-report.pdf');
});
