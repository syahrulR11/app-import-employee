<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class EmployeeTemplateExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Employees' => new Sheets\EmployeesSheet(),
            'Families' => new Sheets\FamiliesSheet(),
            'Addresses' => new Sheets\AddressesSheet(),
            'Educations' => new Sheets\EducationsSheet(),
        ];
    }
}
