<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EducationsSheet implements FromArray, WithTitle, WithHeadings, WithStyles
{
    public function array(): array
    {
        return [
            [
                'EMP001',
                'S1',
                'Universitas Indonesia',
                'Computer Science',
                '2008',
                '2012',
                '3.75',
                'Cum Laude',
            ],
            [
                'EMP001',
                'S2',
                'Institut Teknologi Bandung',
                'Software Engineering',
                '2013',
                '2015',
                '3.85',
                '',
            ],
            [
                'EMP002',
                'S1',
                'Universitas Gadjah Mada',
                'Psychology',
                '2010',
                '2014',
                '3.60',
                '',
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'employee_code',
            'level',
            'institution_name',
            'field_of_study',
            'start_year',
            'end_year',
            'gpa',
            'notes',
        ];
    }

    public function title(): string
    {
        return 'Educations';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
