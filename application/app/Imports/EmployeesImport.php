<?php

namespace App\Imports;

use App\Models\xin_employees;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;



class EmployeesImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        if (empty($row['full_name']) || empty($row['employee_id'])) {
            return null;
        }
        // --- 1️⃣ Create User (users table) ---
        $userId = DB::table('users')->insertGetId([
            'first_name'  => $row['full_name'] ?? '',
            'phone'       => $row['contact_no'] ?? '',
            'email'       => $row['work_email'] ?? '',
            'role_id'     => $row['user_role_id'] ?? '',
            'created'     => now(),
            'creatorid'   => auth()->id() ?? 1, // optional fallback
            'username'    => $row['username'] ?? '',
            'password'    => Hash::make($row['password'] ?? '123456'),
            'type'        => 'team',
        ]);

        // --- 2️⃣ Create Employee (xin_employees table) ---
        DB::table('xin_employees')->insert([
            'user_id'              => $userId,
            'employee_id'          => $row['employee_id'] ?? '',
            'first_name'           => $row['full_name'] ?? '',
            'gender'               => $row['gender'] ?? '',
            'father_name'          => $row['father_name'] ?? '',
            'blood_group'          => $row['blood_group'] ?? '',
            'nationality_id'       => $row['nationality_id'] ?? 99,
            'contact_no'           => $row['contact_no'] ?? '',
            'email'                => $row['personal_email'] ?? '',
            'uaz'                  => $row['uan'] ?? '',
            'esip'                 => $row['esic'] ?? '',
            'lwf'                  => $row['lwf'] ?? '',
            // 'id_type'              => $row['id_type'] ?? '',
            // 'id_no'                => $row['id_no'] ?? '',
            'address'              => implode(',', array_filter([
                $row['address_village'] ?? '',
                $row['address_post_office'] ?? '',
                $row['address_police_station'] ?? '',
                $row['address_district'] ?? '',
                $row['address_state'] ?? '',
                $row['address_zip'] ?? ''
            ])),
            'permanent_address'    => implode(',', array_filter([
                $row['permanent_village'] ?? '',
                $row['permanent_post_office'] ?? '',
                $row['permanent_police_station'] ?? '',
                $row['permanent_district'] ?? '',
                $row['permanent_state'] ?? '',
                $row['permanent_zip'] ?? ''
            ])),
            'ethnicity_type'       => $row['ethnicity_type'] ?? '',
            'company_id'           => $row['company_id'] ?? '',
            'location_id'          => $row['location_id'] ?? '',
            // 'date_of_birth'        => !empty($row['date_of_birth']) ? Carbon::parse($row['date_of_birth']) : null,
            // 'date_of_joining'      => !empty($row['date_of_joining']) ? Carbon::parse($row['date_of_joining']) : null,
            // 'date_of_exit'         => !empty($row['date_of_exit']) ? Carbon::parse($row['date_of_exit']) : null,
            'date_of_birth'        => $this->parseExcelDate($row['date_of_birth']),
            'date_of_joining'      => $this->parseExcelDate($row['date_of_joining']),
            'date_of_exit'         => $this->parseExcelDate($row['date_of_exit']),
            'department_id'        => $row['department_id'] ?? '',
            'designation_id'       => $row['designation_id'] ?? '',
            'skill_category'       => $row['skill_category'] ?? '',
            'type_of_employment'   => $row['type_of_employment'] ?? '',
            'user_role_id'         => $row['user_role_id'] ?? '',
            'username'             => $row['username'] ?? '',
            'password'             => Hash::make($row['password'] ?? '123456'),
            'reports_to'           => $row['reports_to'] ?? 0,
            'office_shift_id'      => $row['office_shift_id'] ?? '',
            'is_active'            => $row['status'] ?? 1,
            'reason_of_exit'       => $row['reason_of_exit'] ?? '',
            'servicebook'          => $row['servicebook'] ?? '',
            'uidia'                => $row['uidia'] ?? '',
            'pan'                  => $row['pan'] ?? '',
            'mark_of_identification' => $row['mark_of_identification'] ?? '',
            'user_id'              => $userId,
            'created_at'           => now(),
        ]);

        // --- 3️⃣ Qualification Table (xin_employee_qualification) ---
        if (!empty($row['education_level_id'])) {
            DB::table('xin_employee_qualification')->insert([
                'education_level_id' => $row['education_level_id'],
                'employee_id'        => $userId,
                'created_at'         => now(),
            ]);
        }

        // --- 4️⃣ Bank Account Table (xin_employee_bankaccount) ---
        if (!empty($row['bank_name']) || !empty($row['account_number'])) {
            DB::table('xin_employee_bankaccount')->insert([
                'bank_name'       => $row['bank_name'] ?? '',
                'bank_branch'     => $row['bank_branch'] ?? '',
                'account_number'  => $row['account_number'] ?? '',
                'bank_code'       => $row['bank_code'] ?? '',
                'employee_id'     => $userId,
                'created_at'      => now(),
            ]);
        }

        // --- 5️⃣ Contact Table (xin_employee_contacts) ---
        if (!empty($row['contact_name'])) {
            DB::table('xin_employee_contacts')->insert([
                'contact_name' => $row['emergency_contact_name'] ?? '',
                'work_email'   => $row['emergency_work_email'] ?? '',
                'work_phone'   => $row['emergency_work_phone'] ?? '',
                'relation'     => $row['relation'] ?? '',
                'employee_id'  => $userId,
                'created_at'   => now(),
            ]);
        }

        // Immigration Status
        DB::table('xin_employee_immigration_status')->insert([
            'employee_id' => $userId,
            'immigration_id'  => 1, // Default to 1, can be modified as needed
            'created_at'  => now(),
        ]);

        return null;
    }

    private function parseExcelDate($value)
    {
        if (empty($value)) return '';

        return is_numeric($value)
            ? ExcelDate::excelToDateTimeObject($value)->format('Y-m-d')
            : Carbon::parse($value)->format('Y-m-d');
    }
}
