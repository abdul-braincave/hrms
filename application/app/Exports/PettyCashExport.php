<?php

namespace App\Exports;

use App\Models\pettyCashTransactions;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class PettyCashExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithEvents
{
    private $serial = 0;
    private $runningBalance = 0;
    private $openingBalance = 0;
    private $start_date;
    private $end_date;
    private $search;

    public function __construct($start_date = null, $end_date = null, $search = null)
    {
        $this->start_date = $start_date;
        $this->end_date   = $end_date;
        $this->search     = $search;
    }

    // Third
    public function collection()
    {
        $query = pettyCashTransactions::orderBy('date', 'asc');

        // Apply search filter
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('description', 'like', '%' . $this->search . '%')
                    ->orWhere('category', 'like', '%' . $this->search . '%');
            });
        }
        if (Gate::allows('permission', ['105.5.4.4'])) {
            $query->where('created_by', auth()->id());
        }

        // Apply date filters
        if ($this->start_date) {
            $query->where('date', '>=', $this->start_date);
        }

        if ($this->end_date) {
            $query->where('date', '<=', $this->end_date);
        }

        $filteredRecords = $query->get();

        /* -------------------------------------------------
        CASE A: Filter Applied → Calculate Opening Balance
        -------------------------------------------------- */
        if ($this->start_date) {
            $this->openingBalance = pettyCashTransactions::where('date', '<', $this->start_date)
                ->selectRaw("
                    COALESCE(
                        SUM(CASE WHEN transaction_type = 'cr' THEN amount ELSE 0 END), 0
                    ) -
                    COALESCE(
                        SUM(CASE WHEN transaction_type = 'dr' THEN amount ELSE 0 END), 0
                    ) as balance
                ")
                ->value('balance');
        } else {

            /* -------------------------------------------------
            CASE B: No Filter → Opening balance should be 0
            -------------------------------------------------- */
            // $this->runningBalance = 0;
            $this->openingBalance = 0;
        }
        // $this->openingBalance = $this->runningBalance;
        $this->runningBalance = $this->openingBalance;
        return $filteredRecords;
    }

    // Second
    public function headings(): array
    {
        return [
            ['Opening Balance', ''],
            [
                'S.No',
                'Date',
                'Category',
                'Site',
                'Account Type',
                'Mode',
                'Description',
                'Debit',
                'Credit',
                'Balance',
                'Remark'
            ]
        ];
    }

    // Fourth
    public function map($record): array
    {
        $this->serial++;

        if ($record->transaction_type === 'cr') {
            $credit = $record->amount;
            $debit  = '';
            $this->runningBalance += $record->amount;
        } else {
            $credit = '';
            $debit  = $record->amount;
            $this->runningBalance -= $record->amount;
        }

        return [
            $this->serial,
            $record->date?->format('d/m/Y'),
            $record->category,
            $record->site,
            strtoupper($record->ac_type),
            $record->mode,
            $record->description,
            $debit !== '' ? number_format($debit, 2) : '',
            $credit !== '' ? number_format($credit, 2) : '',
            number_format($this->runningBalance, 2),
            $record->remark
        ];
    }

    // Fifth
    public function styles(Worksheet $sheet)
    {
        // Header row styling
        $sheet->getStyle('A2:K2')->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => 'solid',
                'color' => ['rgb' => 'FFD700']
            ]
        ]);

        // Opening balance styling
        $sheet->getStyle('A1:B1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14]
        ]);

        return [];
    }

    // first
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->setCellValue(
                    'B1',
                    number_format($this->openingBalance, 2)
                );
            },
        ];
    }
}
