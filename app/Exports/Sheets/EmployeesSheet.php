<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmployeesSheet implements FromArray, WithTitle, WithHeadings, WithStyles
{
    public function array(): array
    {
        return [
            [
                'EMP001',
                'John',
                'Doe',
                'john.doe@example.com',
                '081234567890',
                '1990-01-15',
                'male',
                'IT',
                'Senior Developer',
                '2020-01-01',
                '15000000',
                'active',
            ],
            [
                'EMP002',
                'Jane',
                'Smith',
                'jane.smith@example.com',
                '081234567891',
                '1992-05-20',
                'female',
                'HR',
                'HR Manager',
                '2019-06-15',
                '12000000',
                'active',
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'employee_code',
            'first_name',
            'last_name',
            'email',
            'phone',
            'date_of_birth',
            'gender',
            'department',
            'position',
            'hire_date',
            'salary',
            'status',
        ];
    }

    public function title(): string
    {
        return 'Employees';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
