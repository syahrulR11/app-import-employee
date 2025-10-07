<?php

namespace App\Imports;

use App\Models\Family;
use App\Models\Employee;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class FamiliesImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnFailure
{
    use SkipsFailures;

    private $skippedRows = [];
    private $importedCount = 0;
    private $updatedCount = 0;

    public function model(array $row)
    {
        $employee = Employee::where('employee_code', $row['employee_code'])->first();

        if (!$employee) {
            $this->skippedRows[] = [
                'employee_code' => $row['employee_code'],
                'name' => $row['name'] ?? 'N/A',
                'reason' => 'Employee code not found'
            ];
            return null;
        }

        // Check if family member already exists
        $existing = Family::where('employee_id', $employee->id)
            ->where('name', $row['name'])
            ->where('relationship', $row['relationship'])
            ->first();

        if ($existing) {
            // Update existing record
            $existing->update([
                'date_of_birth' => !empty($row['date_of_birth']) ? $this->transformDate($row['date_of_birth']) : null,
                'phone' => $row['phone'] ?? null,
                'gender' => $row['gender'] ?? null,
                'notes' => $row['notes'] ?? null,
            ]);
            $this->updatedCount++;
            return null; // Return null to prevent creating new record
        }

        $this->importedCount++;

        return new Family([
            'employee_id' => $employee->id,
            'name' => $row['name'],
            'relationship' => $row['relationship'],
            'date_of_birth' => !empty($row['date_of_birth']) ? $this->transformDate($row['date_of_birth']) : null,
            'phone' => $row['phone'] ?? null,
            'gender' => $row['gender'] ?? null,
            'notes' => $row['notes'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'employee_code' => 'required',
            'name' => 'required|string',
            'relationship' => 'required|in:spouse,child,parent,sibling,other',
            'gender' => 'nullable|in:male,female,other',
        ];
    }

    private function transformDate($value)
    {
        if (is_numeric($value)) {
            return Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value));
        }

        return Carbon::parse($value);
    }

    public function getSkippedRows()
    {
        return $this->skippedRows;
    }

    public function getImportedCount()
    {
        return $this->importedCount;
    }

    public function getUpdatedCount()
    {
        return $this->updatedCount;
    }
}
