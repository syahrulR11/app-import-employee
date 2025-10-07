<?php

namespace App\Imports;

use App\Models\Employee;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithUpserts;

class EmployeesImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, WithUpserts, WithBatchInserts
{
    use Importable;

    private $importedCount = 0;
    private $updatedCount = 0;

    public function model(array $row)
    {
        $employee = Employee::where('employee_code', $row['employee_code'])->first();

        if ($employee) {
            $this->updatedCount++;
        } else {
            $this->importedCount++;
        }

        return new Employee([
            'employee_code' => $row['employee_code'],
            'first_name' => $row['first_name'],
            'last_name' => $row['last_name'],
            'email' => $row['email'] ?? null,
            'phone' => $row['phone'] ?? null,
            'date_of_birth' => !empty($row['date_of_birth']) ? $this->transformDate($row['date_of_birth']) : null,
            'gender' => $row['gender'] ?? null,
            'department' => $row['department'] ?? null,
            'position' => $row['position'] ?? null,
            'hire_date' => !empty($row['hire_date']) ? $this->transformDate($row['hire_date']) : null,
            'salary' => $row['salary'] ?? null,
            'status' => $row['status'] ?? 'active',
        ]);
    }

    public function rules(): array
    {
        return [
            'employee_code' => 'required',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'nullable|email',
            'gender' => 'nullable|in:male,female,other',
            'status' => 'nullable|in:active,inactive,terminated',
        ];
    }

    public function uniqueBy()
    {
        return 'employee_code';
    }

    public function batchSize(): int
    {
        return 100;
    }

    private function transformDate($value)
    {
        if (is_numeric($value)) {
            return Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value));
        }

        return Carbon::parse($value);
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
