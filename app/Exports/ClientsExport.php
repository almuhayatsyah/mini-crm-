<?php

namespace App\Exports;

use App\Models\Client;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ClientsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Client::orderBy('name')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama',
            'Nama Bisnis',
            'Telepon',
            'Alamat',
            'Status',
            'Catatan',
            'Tanggal Dibuat',
        ];
    }

    public function map($client): array
    {
        return [
            $client->id,
            $client->name,
            $client->business_name,
            $client->phone,
            $client->address,
            ucfirst($client->status),
            $client->notes,
            $client->created_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
