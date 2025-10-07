<?php

namespace App\Imports;

use App\Models\Education;
use App\Models\Employee;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class EducationsImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnFailure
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
                'institution_name' => $row['institution_name'] ?? 'N/A',
                'reason' => 'Employee code not found'
            ];
            return null;
        }

        // Check if education record already exists
        $existing = Education::where('employee_id', $employee->id)
            ->where('level', $row['level'])
            ->where('institution_name', $row['institution_name'])
            ->first();

        if ($existing) {
            // Update existing record
            $existing->update([
                'field_of_study' => $row['field_of_study'] ?? null,
                'start_year' => $row['start_year'] ?? null,
                'end_year' => $row['end_year'] ?? null,
                'gpa' => $row['gpa'] ?? null,
                'notes' => $row['notes'] ?? null,
            ]);
            $this->updatedCount++;
            return null; // Return null to prevent creating new record
        }

        $this->importedCount++;

        return new Education([
            'employee_id' => $employee->id,
            'level' => $row['level'],
            'institution_name' => $row['institution_name'],
            'field_of_study' => $row['field_of_study'] ?? null,
            'start_year' => $row['start_year'] ?? null,
            'end_year' => $row['end_year'] ?? null,
            'gpa' => $row['gpa'] ?? null,
            'notes' => $row['notes'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'employee_code' => 'required',
            'level' => 'required|in:SD,SMP,SMA,D3,S1,S2,S3',
            'institution_name' => 'required|string',
            'gpa' => 'nullable|numeric|min:0|max:4',
        ];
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
