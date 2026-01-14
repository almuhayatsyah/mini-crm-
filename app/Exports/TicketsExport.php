<?php

namespace App\Exports;

use App\Models\Ticket;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TicketsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $status;

    public function __construct($status = null)
    {
        $this->status = $status;
    }

    public function collection()
    {
        $query = Ticket::with('client')->orderBy('created_at', 'desc');
        
        if ($this->status) {
            $query->where('status', $this->status);
        }
        
        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Klien',
            'Subject',
            'Deskripsi',
            'Status',
            'Dibuat',
            'Diselesaikan',
            'Waktu Penyelesaian',
        ];
    }

    public function map($ticket): array
    {
        return [
            $ticket->id,
            $ticket->client->name,
            $ticket->subject,
            $ticket->description ?? '-',
            $ticket->status_label,
            $ticket->created_at->format('d/m/Y H:i'),
            $ticket->resolved_at ? $ticket->resolved_at->format('d/m/Y H:i') : '-',
            $ticket->resolution_time ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
