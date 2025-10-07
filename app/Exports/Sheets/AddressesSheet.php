<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AddressesSheet implements FromArray, WithTitle, WithHeadings, WithStyles
{
    public function array(): array
    {
        return [
            [
                'EMP001',
                'home',
                'Jl. Sudirman No. 123',
                'Jakarta',
                'DKI Jakarta',
                '12190',
                'Indonesia',
                'true',
            ],
            [
                'EMP001',
                'work',
                'Jl. Thamrin No. 45',
                'Jakarta',
                'DKI Jakarta',
                '10230',
                'Indonesia',
                'false',
            ],
            [
                'EMP002',
                'home',
                'Jl. Gatot Subroto No. 67',
                'Bandung',
                'Jawa Barat',
                '40123',
                'Indonesia',
                'true',
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'employee_code',
            'type',
            'street_address',
            'city',
            'state',
            'postal_code',
            'country',
            'is_primary',
        ];
    }

    public function title(): string
    {
        return 'Addresses';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
