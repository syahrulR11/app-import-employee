<?php

namespace App\Imports;

use App\Models\Address;
use App\Models\Employee;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class AddressesImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnFailure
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
                'city' => $row['city'] ?? 'N/A',
                'reason' => 'Employee code not found'
            ];
            return null;
        }

        $type = $row['type'] ?? 'home';

        // Check if address already exists
        $existing = Address::where('employee_id', $employee->id)
            ->where('type', $type)
            ->where('street_address', $row['street_address'])
            ->where('city', $row['city'])
            ->first();

        if ($existing) {
            // Update existing record
            $existing->update([
                'state' => $row['state'] ?? null,
                'postal_code' => $row['postal_code'] ?? null,
                'country' => $row['country'] ?? 'Indonesia',
                'is_primary' => isset($row['is_primary']) ? filter_var($row['is_primary'], FILTER_VALIDATE_BOOLEAN) : false,
            ]);
            $this->updatedCount++;
            return null; // Return null to prevent creating new record
        }

        $this->importedCount++;

        return new Address([
            'employee_id' => $employee->id,
            'type' => $type,
            'street_address' => $row['street_address'],
            'city' => $row['city'],
            'state' => $row['state'] ?? null,
            'postal_code' => $row['postal_code'] ?? null,
            'country' => $row['country'] ?? 'Indonesia',
            'is_primary' => isset($row['is_primary']) ? filter_var($row['is_primary'], FILTER_VALIDATE_BOOLEAN) : false,
        ]);
    }

    public function rules(): array
    {
        return [
            'employee_code' => 'required',
            'type' => 'nullable|in:home,work,other',
            'street_address' => 'required|string',
            'city' => 'required|string',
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
