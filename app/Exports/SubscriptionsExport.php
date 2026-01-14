<?php

namespace App\Exports;

use App\Models\Subscription;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SubscriptionsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Subscription::with(['client', 'service'])->orderBy('expired_at')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Klien',
            'Layanan',
            'Domain',
            'Hosting',
            'Repository',
            'Status',
            'Tanggal Mulai',
            'Expired',
            'Sisa Hari',
        ];
    }

    public function map($sub): array
    {
        return [
            $sub->id,
            $sub->client->name,
            $sub->service->name ?? '-',
            $sub->domain ?? '-',
            $sub->hosting_provider ?? '-',
            $sub->repo_link ?? '-',
            ucfirst($sub->status),
            $sub->start_date ? $sub->start_date->format('d/m/Y') : '-',
            $sub->expired_at ? $sub->expired_at->format('d/m/Y') : '-',
            $sub->days_until_expiry ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
