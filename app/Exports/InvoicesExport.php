<?php

namespace App\Exports;

use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InvoicesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $status;

    public function __construct($status = null)
    {
        $this->status = $status;
    }

    public function collection()
    {
        $query = Invoice::with(['client', 'subscription'])->orderBy('created_at', 'desc');
        
        if ($this->status) {
            $query->where('status', $this->status);
        }
        
        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No. Invoice',
            'Klien',
            'Bisnis',
            'Subscription',
            'Jumlah',
            'Status',
            'Jatuh Tempo',
            'Dibayar Pada',
            'Tanggal Dibuat',
        ];
    }

    public function map($invoice): array
    {
        return [
            $invoice->invoice_number,
            $invoice->client->name,
            $invoice->client->business_name ?? '-',
            $invoice->subscription?->domain ?? '-',
            $invoice->amount,
            ucfirst($invoice->status),
            $invoice->due_date->format('d/m/Y'),
            $invoice->paid_at ? $invoice->paid_at->format('d/m/Y') : '-',
            $invoice->created_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
