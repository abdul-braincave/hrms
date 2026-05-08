<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\EmployeesImport;
use App\Exports\EmployeesExport;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function employeesImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls|max:2048',
        ]);

        try {
            Excel::import(new EmployeesImport, $request->file('file'));

            return response()->json([
                'status' => 'success',
                'result' => 'Employees imported successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'error' => 'Import failed: ' . $e->getMessage()
            ]);
        }
    }

    public function employeesExport()
    {
        return Excel::download(new EmployeesExport, 'employees.xlsx');
    }
}
