<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class EmployeeDataImport implements WithMultipleSheets
{
    private $employeesImport;
    private $familiesImport;
    private $addressesImport;
    private $educationsImport;

    public function __construct()
    {
        $this->employeesImport = new EmployeesImport();
        $this->familiesImport = new FamiliesImport();
        $this->addressesImport = new AddressesImport();
        $this->educationsImport = new EducationsImport();
    }

    public function sheets(): array
    {
        return [
            'Employees' => $this->employeesImport,
            'Families' => $this->familiesImport,
            'Addresses' => $this->addressesImport,
            'Educations' => $this->educationsImport,
        ];
    }

    public function getImportSummary()
    {
        return [
            'employees' => [
                'imported' => $this->employeesImport->getImportedCount(),
                'updated' => $this->employeesImport->getUpdatedCount(),
            ],
            'families' => [
                'imported' => $this->familiesImport->getImportedCount(),
                'updated' => $this->familiesImport->getUpdatedCount(),
                'skipped' => count($this->familiesImport->getSkippedRows()),
                'skipped_details' => $this->familiesImport->getSkippedRows(),
            ],
            'addresses' => [
                'imported' => $this->addressesImport->getImportedCount(),
                'updated' => $this->addressesImport->getUpdatedCount(),
                'skipped' => count($this->addressesImport->getSkippedRows()),
                'skipped_details' => $this->addressesImport->getSkippedRows(),
            ],
            'educations' => [
                'imported' => $this->educationsImport->getImportedCount(),
                'updated' => $this->educationsImport->getUpdatedCount(),
                'skipped' => count($this->educationsImport->getSkippedRows()),
                'skipped_details' => $this->educationsImport->getSkippedRows(),
            ],
        ];
    }
}
