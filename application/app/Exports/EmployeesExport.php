<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class EmployeesExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    ShouldAutoSize,
    WithEvents
{
    private $index = 0;

    public function collection()
    {
        return DB::table('xin_employees as e')
            ->leftJoin('users as users', 'users.id', '=', 'e.user_id')
            ->leftJoin('xin_companies as company', 'company.company_id', '=', 'e.company_id')
            ->leftJoin('xin_departments as departments', 'departments.department_id', '=', 'e.department_id') // FIXED
            ->leftJoin('xin_designations as designation', 'designation.designation_id', '=', 'e.designation_id')
            ->leftJoin('xin_employee_bankaccount as bank', 'bank.employee_id', '=', 'e.user_id')
            ->leftJoin('xin_office_location as location', 'location.location_id', '=', 'e.location_id')
            ->leftJoin('xin_user_roles as role', 'role.role_id', '=', 'e.user_role_id')
            ->leftJoin('xin_office_shift as shift', 'shift.office_shift_id', '=', 'e.office_shift_id')
            ->leftJoin('xin_ethnicity_type as ethnicity', 'ethnicity.ethnicity_type_id', '=', 'e.ethnicity_type')
            ->leftJoin('xin_countries as country', 'country.country_id', '=', 'e.nationality_id')
            ->leftJoin('xin_employees as report', 'report.user_id', '=', 'e.reports_to')
            ->select(
                'e.*',
                'users.first_name',
                'users.gender',
                'users.email as work_email',
                'bank.bank_name',
                'bank.account_number',
                'bank.bank_branch',
                'bank.bank_code',
                'company.trading_name',
                'departments.department_name',
                'designation.designation_name',
                'role.role_name',
                'location.location_name',
                'shift.shift_name',
                'ethnicity.type as religion',
                'country.country_name',
                'report.first_name as reporting_manager'
            )
            ->get();
    }


    public function headings(): array
    {

        return [
            'Sl.No.',
            'Employee ID',
            'Name of Employee',
            'Username',
            "Father's Name",
            'Mobile No.',
            'Email',
            'Sex',
            'Marital Status',
            'Date of Birth',
            'Blood Group',
            'Religion',
            'Permanent Address',
            'Present Address',
            'Zip code',
            'Nationality',
            'Company',
            'Department',
            'Designation',
            'Location',
            'Role',
            'Office Shift',
            'Report To',
            'Date of Joining',
            'Skill Category',
            'Basic Salary',
            'Bank Name',
            'Branch',
            'Bank A/C No.',
            'IFSC Code',
            'ESIC',
            'UAN',
            'Aadhar No.',
            'PAN',
            'LWF',
            'Type of Employment',
            'Date of Exit',
            'Reason of Exit',
        ];
    }

    public function map($row): array
    {

        $this->index++;

        return [
            $this->index,
            $row->employee_id,
            $row->first_name,
            $row->username,
            $row->father_name,
            $row->contact_no,
            $row->email,
            $row->gender,
            $row->marital_status ?? '',
            $this->format($row->date_of_birth),
            $row->blood_group,
            $row->religion ?? '',
            $row->permanent_address,
            $row->address,
            $row->zipcode ?? '',
            $row->country_name,
            $row->trading_name,
            $row->department_name,
            $row->designation_name,
            $row->location_name,
            $row->role_name,
            $row->shift_name,
            $row->reporting_manager,
            $this->format($row->date_of_joining),
            $row->skill_category,
            $row->basic_salary ?? '',
            $row->bank_name ?? '',
            $row->bank_branch ?? '',
            $row->account_number ?? '',
            $row->bank_code ?? '',
            $row->esip,
            $row->uaz,
            $row->uidia,
            $row->pan,
            $row->lwf,
            $row->type_of_employment,
            $this->format($row->date_of_exit),
            $row->reason_of_exit ?? '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'alignment' => ['horizontal' => 'center'],
                'fill' => [
                    'fillType' => 'solid',
                    'color' => ['rgb' => 'D28B8B'], // pinkish header
                ]
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                // Freeze top row
                $sheet->freezePane('A2');

                // Auto filter
                $sheet->setAutoFilter($sheet->calculateWorksheetDimension());

                // Apply border around all cells
                $cellRange = 'A1:AC' . ($sheet->getHighestRow());
                $sheet->getStyle($cellRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                            'color' => ['argb' => '000000']
                        ]
                    ]
                ]);

                // Vertically center every cell
                $sheet->getStyle($cellRange)->getAlignment()->setVertical('center');
            }
        ];
    }

    private function format($date)
    {
        if (!$date) return '';
        try {
            return Carbon::parse($date)->format('d-m-Y');
        } catch (\Exception $e) {
            return '';
        }
    }
}
