<?php

namespace App\Exports;

use App\Models\Expense;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExpensesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $category;

    public function __construct($category = null)
    {
        $this->category = $category;
    }

    public function collection()
    {
        $query = Expense::orderBy('expense_date', 'desc');
        
        if ($this->category) {
            $query->where('category', $this->category);
        }
        
        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Deskripsi',
            'Kategori',
            'Jumlah',
            'Tanggal',
            'Tanggal Dibuat',
        ];
    }

    public function map($expense): array
    {
        return [
            $expense->id,
            $expense->description,
            ucfirst($expense->category),
            $expense->amount,
            $expense->expense_date->format('d/m/Y'),
            $expense->created_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
