<?php

namespace App\Imports;

use App\Models\pettyCashTransactions;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class PettyCashImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public int $inserted = 0;
    public int $skipped  = 0;
    public array $skippedRows = [];

    public function model(array $row)
    {
        // Skip empty rows
        if (
            empty($row['date']) &&
            empty($row['debit']) &&
            empty($row['credit'])
        ) {
            $this->skipped++;
            return null;
        }

        // Determine transaction type
        if (!empty($row['credit']) && $row['credit'] > 0) {
            $type   = 'cr';
            $amount = $row['credit'];
        } elseif (!empty($row['debit']) && $row['debit'] > 0) {
            $type   = 'dr';
            $amount = $row['debit'];
        } else {
            // Neither debit nor credit valid
            $this->skipped++;
            return null;
        }

        $this->inserted++;

        return new pettyCashTransactions([
            'transaction_type' => $type,
            'date' => $this->formatDate($row['date']),
            'category'         => $row['category'] ?? null,
            'site'             => $row['site'] ?? null,
            'ac_type'          => strtolower($row['account_type'] ?? ''),
            'mode'             => $row['mode'] ?? null,
            'description'      => $row['description'] ?? null,
            'amount'           => $amount,
            'remark'           => $row['remark'] ?? null,
            'created_by'       => auth()->id(),
        ]);
    }

    public function rules(): array
    {

        return [
            '*.date'   => 'required',
            '*.debit'  => 'nullable|numeric|required_without:*.credit',
            '*.credit' => 'nullable|numeric|required_without:*.debit',
        ];
    }

    public function customValidationMessages()
    {

        return [
            '*.date.required'   => 'Date is required.',
            '*.debit.numeric'   => 'Debit must be a number.',
            '*.credit.numeric'  => 'Credit must be a number.',
            '*.debit.required_without'  => 'Either debit or credit is required.',
            '*.credit.required_without' => 'Either debit or credit is required.',
        ];
    }

    private function formatDate($value)
    {
        // Excel numeric date (e.g. 45123)
        if (is_numeric($value)) {
            return Carbon::instance(
                ExcelDate::excelToDateTimeObject($value)
            )->format('Y-m-d');
        }

        // String date (dd-mm-yyyy, dd/mm/yyyy, etc.)
        return Carbon::parse($value)->format('Y-m-d');
    }
}
