<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FamiliesSheet implements FromArray, WithTitle, WithHeadings, WithStyles
{
    public function array(): array
    {
        return [
            [
                'EMP001',
                'Sarah Doe',
                'spouse',
                '1991-03-10',
                '081234567892',
                'female',
                '',
            ],
            [
                'EMP001',
                'Tom Doe',
                'child',
                '2015-07-20',
                '',
                'male',
                'First child',
            ],
            [
                'EMP002',
                'Michael Smith',
                'spouse',
                '1990-11-05',
                '081234567893',
                'male',
                '',
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'employee_code',
            'name',
            'relationship',
            'date_of_birth',
            'phone',
            'gender',
            'notes',
        ];
    }

    public function title(): string
    {
        return 'Families';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
