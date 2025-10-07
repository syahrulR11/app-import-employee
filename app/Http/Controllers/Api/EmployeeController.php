<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Imports\EmployeeDataImport;
use App\Exports\EmployeeTemplateExport;
use App\Models\Employee;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['families', 'addresses', 'educations'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $employees
        ]);
    }

    public function show($id)
    {
        $employee = Employee::with(['families', 'addresses', 'educations'])->find($id);

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Employee not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $employee
        ]);
    }

    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $file = $request->file('file');

            $import = new EmployeeDataImport;
            Excel::import($import, $file);

            DB::commit();

            $summary = $import->getImportSummary();

            $totalImported = $summary['employees']['imported'] +
                           $summary['families']['imported'] +
                           $summary['addresses']['imported'] +
                           $summary['educations']['imported'];

            $totalUpdated = $summary['employees']['updated'] +
                          $summary['families']['updated'] +
                          $summary['addresses']['updated'] +
                          $summary['educations']['updated'];

            $totalSkipped = $summary['families']['skipped'] +
                          $summary['addresses']['skipped'] +
                          $summary['educations']['skipped'];

            if (empty($summary['families']['skipped_details'])) {
                unset($summary['families']['skipped_details']);
            }
            if (empty($summary['addresses']['skipped_details'])) {
                unset($summary['addresses']['skipped_details']);
            }
            if (empty($summary['educations']['skipped_details'])) {
                unset($summary['educations']['skipped_details']);
            }

            $response = [
                'success' => true,
                'message' => 'Employee data import completed',
                'summary' => [
                    'total_imported' => $totalImported,
                    'total_updated' => $totalUpdated,
                    'total_skipped' => $totalSkipped,
                ],
                'details' => $summary,
                'current_totals' => [
                    'employees' => Employee::count(),
                    'families' => DB::table('families')->count(),
                    'addresses' => DB::table('addresses')->count(),
                    'educations' => DB::table('educations')->count(),
                ],
            ];

            if ($totalSkipped > 0) {
                $response['warning'] = "Some data were skipped due to missing employee codes. Check 'details' for more information.";
            }

            return response()->json($response);

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            DB::rollBack();

            $failures = $e->failures();
            $errors = [];

            foreach ($failures as $failure) {
                $errors[] = [
                    'sheet' => $failure->attribute(),
                    'row' => $failure->row(),
                    'attribute' => $failure->attribute(),
                    'errors' => $failure->errors(),
                    'values' => $failure->values(),
                ];
            }

            return response()->json([
                'success' => false,
                'message' => 'Validation errors in Excel file',
                'errors' => $errors
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to import employee data',
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ], 500);
        }
    }

    public function destroy($id)
    {
        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Employee not found'
            ], 404);
        }

        $employee->delete();

        return response()->json([
            'success' => true,
            'message' => 'Employee deleted successfully'
        ]);
    }

    public function downloadTemplate()
    {
        return Excel::download(
            new EmployeeTemplateExport,
            'employee_import_template.xlsx'
        );
    }
}
