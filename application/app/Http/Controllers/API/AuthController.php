<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login']]);
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login()
    {
        $credentials = request(['email', 'password']);

        $validator = Validator::make(request()->all(), [
            'email'     => 'bail|required|exists:users,email',
            'password'  => 'required'
        ], [
            'email.required'    => 'Please Enter Email',
            'password.required' => 'Please Enter Password'
        ])->stopOnFirstFailure(true);

        $validator->validate();
        if (! $token = auth('api')->attempt($credentials)) {
            return response()->json([
                'error' => 'Invalid email or password'
            ], 401);
        }

        return $this->respondWithToken($token);
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me_old()
    {
        $id = auth('api')->user()->id;

        $user = User::with(array('hrEmployee' => function ($query) {
            $query->select('user_id', 'office_shift_id', 'reports_to', 'first_name', 'last_name', 'username', 'email', 'date_of_birth', 'gender', 'user_role_id', 'department_id', 'date_of_joining', 'date_of_leaving', 'is_active');
        }))->find($id, ['id', 'email', 'first_name', 'last_name', 'type', 'status', 'role_id']);


        return response()->json($user);
    }

    public function profile(): JsonResponse
    {
        $user = auth('api')->user();

        // 🔹 Fetch employee record
        $employee = DB::table('xin_employees')
            ->where('user_id', $user->id)
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'error'   => 'Employee record not found.'
            ], 404);
        }

        // 🔹 Department
        $department = DB::table('xin_departments')
            ->where('department_id', $employee->department_id)
            ->first();

        // 🔹 Designation
        $designation = DB::table('xin_designations')
            ->where('designation_id', $employee->designation_id)
            ->first();

        // 🔹 Manager (reports_to → user_id in xin_employees)
        $manager = null;
        if (!empty($employee->reports_to) && $employee->reports_to > 0) {
            $managerEmp = DB::table('xin_employees')
                ->where('user_id', $employee->reports_to)
                ->first();

            if ($managerEmp) {
                $manager = [
                    'managerId' => (int) $managerEmp->user_id,
                    'name'      => trim($managerEmp->first_name . ' ' . $managerEmp->last_name),
                ];
            }
        }

        // 🔹 Profile Image URL (if exists)
        $profileImageUrl = null;
        if (!empty($employee->profile_picture)) {
            $profileImageUrl = url('hrms/uploads/profile/' . $employee->profile_picture);
        }

        // 🔹 Format Date of Joining (stored as varchar)
        $dateOfJoining = null;
        if (!empty($employee->date_of_joining)) {
            try {
                $dateOfJoining = Carbon::parse($employee->date_of_joining)->toDateString();
            } catch (\Exception $e) {
                $dateOfJoining = $employee->date_of_joining; // fallback as-is
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'userId'      => (int) $user->id,
                'employeeId'  => $employee->employee_id,
                'fullName'   => trim($employee->first_name . ' ' . $employee->last_name),
                'designation' => $designation ? $designation->designation_name : null,
                'department' => $department ? $department->department_name : null,
                'email'      => $employee->email ?? $user->email,
                'phone'      => $employee->contact_no,
                'dateOfJoining' => $dateOfJoining,
                'address'    => $employee->address,
                'manager'    => $manager,
                'profileImageUrl' => $profileImageUrl
            ]
        ]);
    }
    public function fullDetail_old(): JsonResponse
    {
        $user = auth('api')->user();

        // 🔹 Employee Master
        $emp = DB::table('xin_employees')
            ->where('user_id', $user->id)
            ->first();

        if (!$emp) {
            return response()->json([
                'success' => false,
                'error' => 'Employee record not found.'
            ], 404);
        }

        // 🔹 Related Masters
        $officeShift = DB::table('xin_office_shift')
            ->where('office_shift_id', $emp->office_shift_id)
            ->first();

        $nationalityName = DB::table('xin_countries')
            ->where('country_id', $emp->nationality_id)
            ->value('country_name');

        $religionName = DB::table('xin_ethnicity_type')
            ->where('ethnicity_type_id', $emp->ethnicity_type)
            ->value('type');

        // 🔹 Manager
        $managerName = null;
        if (!empty($emp->reports_to)) {
            $manager = DB::table('xin_employees')
                ->where('user_id', $emp->reports_to)
                ->first();

            if ($manager) {
                $managerName = trim($manager->first_name . ' ' . $manager->last_name);
            }
        }

        // 🔹 Emergency Contact
        $emergencyContact = DB::table('xin_employee_contacts')
            ->where('employee_id', $emp->employee_id)
            ->first();

        // 🔹 Bank Details
        $bankInfo = DB::table('xin_employee_bankaccount')
            ->where('employee_id', $emp->employee_id)
            ->first();

        // 🔹 Education Details
        $educationInfo = DB::table('xin_employee_qualification')
            ->join('xin_qualification_education_level as level', 'xin_employee_qualification.education_level_id', '=', 'level.education_level_id')
            ->where('xin_employee_qualification.employee_id', $emp->employee_id)
            ->select('level.name as education_level_name')
            ->first();

        // 🔹 Date of Birth Formatting
        $dob = null;
        if (!empty($emp->date_of_birth)) {
            try {
                $dob = Carbon::parse($emp->date_of_birth)->toDateString();
            } catch (\Exception $e) {
                $dob = $emp->date_of_birth;
            }
        }

        // 🔹 Present Address Parsing
        $presentParts = explode(',', $emp->address ?? '');
        $presentAddress = [
            'village'  => $presentParts[0] ?? null,
            'district' => $presentParts[3] ?? ($presentParts[1] ?? null),
            'state'    => $emp->state ?? ($presentParts[4] ?? null),
            'pinCode'  => $emp->zipcode ?? ($presentParts[5] ?? null),
        ];

        // 🔹 Permanent Address Parsing
        $permanentParts = explode(',', $emp->permanent_address ?? '');
        $permanentAddress = [
            'village'  => $permanentParts[0] ?? null,
            'district' => $permanentParts[3] ?? ($permanentParts[1] ?? null),
            'state'    => $permanentParts[4] ?? null,
            'pinCode'  => $permanentParts[5] ?? null,
        ];

        // 🔹 Final Response
        return response()->json([
            'success' => true,
            'data' => [

                // 🔹 BASIC DETAILS
                'basicDetails' => [
                    'fatherName' => $emp->father_name,
                    'gender' => $emp->gender,
                    'dateOfBirth' => $dob,
                    'bloodGroup' => $emp->blood_group,
                    'nationality' => $nationalityName,
                    'religion' => $religionName,
                    'identificationType' => 'Aadhar',
                    'aadharNumber' => $emp->uidia,
                    'panNumber' => $emp->pan,
                    'markOfIdentification' => $emp->mark_of_identification,
                ],

                // 🔹 CONTACT DETAILS
                'contactDetails' => [
                    'personalEmail' => $emp->email,
                    'emergencyContact' => [
                        'name' => $emergencyContact->contact_name ?? null,
                        'relationship' => $emergencyContact->relation ?? null,
                        'phone' => $emergencyContact->mobile_phone ?? null,
                        'email' => $emergencyContact->work_email ?? null,
                    ]
                ],

                // 🔹 ADDRESS DETAILS
                'addressDetails' => [
                    'presentAddress' => $presentAddress,
                    'permanentAddress' => $permanentAddress
                ],

                // 🔹 BANK DETAILS
                'bankDetails' => [
                    'bankName' => $bankInfo->bank_name ?? null,
                    'bankBranch' => $bankInfo->bank_branch ?? null,
                    'accountNumber' => $bankInfo->account_number ?? null,
                    'ifscCode' => $bankInfo->bank_code ?? null,
                ],

                // 🔹 STATUTORY DETAILS
                'statutoryDetails' => [
                    'uan'  => $emp->uaz,
                    'esic' => $emp->esip,
                    'lwf'  => $emp->lwf,
                ],

                // 🔹 EDUCATION DETAILS
                'educationDetails' => [
                    'qualification' => $educationInfo->education_level_name ?? null,
                    'qualificationDocumentUrl' => null,
                ],

                // 🔹 EMPLOYMENT DETAILS
                'employmentDetails' => [
                    'employmentType' => $emp->type_of_employment,
                    'skillCategory' => $emp->skill_category,
                    'officeShift' => $officeShift->shift_name ?? null,
                    'reportsTo' => $managerName,
                    'employmentStatus' => $emp->is_active == 1 ? 'Active' : 'Inactive'
                ]
            ]
        ]);
    }
    public function fullDetail(): JsonResponse
    {
        $user = auth('api')->user();

        // 🔹 Employee Master
        $emp = DB::table('xin_employees')
            ->where('user_id', $user->id)
            ->first();
        if (!$emp) {
            return response()->json([
                'success' => false,
                'error' => 'Employee record not found.'
            ], 404);
        }

        // 🔹 Related Masters
        $officeShift = DB::table('xin_office_shift')
            ->where('office_shift_id', $emp->office_shift_id)
            ->first();


        $nationalityName = DB::table('xin_countries')
            ->where('country_id', $emp->nationality_id)
            ->value('country_name');

        $religionName = DB::table('xin_ethnicity_type')
            ->where('ethnicity_type_id', $emp->ethnicity_type)
            ->value('type');

        // 🔹 Manager
        $managerName = null;
        if (!empty($emp->reports_to)) {
            $manager = DB::table('xin_employees')
                ->select('first_name', 'last_name')
                ->where('user_id', $emp->reports_to)
                ->first();

            if ($manager) {
                $managerName = trim($manager->first_name . ' ' . $manager->last_name);
            }
        }

        // 🔹 Emergency Contact
        $emergencyContact = DB::table('xin_employee_contacts')
            ->where('employee_id', $user->id)
            ->first();
        // 🔹 Bank Details
        $bankInfo = DB::table('xin_employee_bankaccount')
            ->where('employee_id', $user->id)
            ->first();

        // 🔹 Education Details
        $educationInfo = DB::table('xin_employee_qualification')
            ->join('xin_qualification_education_level as level', 'xin_employee_qualification.education_level_id', '=', 'level.education_level_id')
            ->where('xin_employee_qualification.employee_id', $user->id)
            ->select('level.name as education_level_name')
            ->first();

        // 🔹 Date of Birth Formatting
        $dob = null;
        if (!empty($emp->date_of_birth)) {
            try {
                $dob = Carbon::parse($emp->date_of_birth)->toDateString();
            } catch (\Exception $e) {
                $dob = $emp->date_of_birth;
            }
        }

        // 🔹 Present Address Parsing
        $presentParts = explode(',', $emp->address ?? '');
        $presentAddress = [
            'village'  => $presentParts[0] ?? null,
            'district' => $presentParts[3] ?? ($presentParts[1] ?? null),
            'state'    => $emp->state ?? ($presentParts[4] ?? null),
            'pinCode'  => $emp->zipcode ?? ($presentParts[5] ?? null),
        ];

        // 🔹 Permanent Address Parsing
        $permanentParts = explode(',', $emp->permanent_address ?? '');
        $permanentAddress = [
            'village'  => $permanentParts[0] ?? null,
            'district' => $permanentParts[3] ?? ($permanentParts[1] ?? null),
            'state'    => $permanentParts[4] ?? null,
            'pinCode'  => $permanentParts[5] ?? null,
        ];

        // 🔹 Final Response
        return response()->json([
            'success' => true,
            'data' => [

                // 🔹 BASIC DETAILS
                'basicDetails' => [
                    'fatherName' => $emp->father_name,
                    'gender' => $emp->gender,
                    'dateOfBirth' => $dob,
                    'bloodGroup' => $emp->blood_group,
                    'nationality' => $nationalityName,
                    'religion' => $religionName,
                    'identificationType' => 'Aadhar',
                    'aadharNumber' => $emp->uidia,
                    'panNumber' => $emp->pan,
                    'markOfIdentification' => $emp->mark_of_identification,
                ],

                // 🔹 CONTACT DETAILS
                'contactDetails' => [
                    'personalEmail' => $emp->email,
                    'emergencyContact' => [
                        'name' => $emergencyContact->contact_name ?? null,
                        'relationship' => $emergencyContact->relation ?? null,
                        'phone' => $emergencyContact->mobile_phone ?? null,
                        'email' => $emergencyContact->work_email ?? null,
                    ]
                ],

                // 🔹 ADDRESS DETAILS
                'addressDetails' => [
                    'presentAddress' => $presentAddress,
                    'permanentAddress' => $permanentAddress
                ],

                // 🔹 BANK DETAILS
                'bankDetails' => [
                    'bankName' => $bankInfo->bank_name ?? null,
                    'bankBranch' => $bankInfo->bank_branch ?? null,
                    'accountNumber' => $bankInfo->account_number ?? null,
                    'ifscCode' => $bankInfo->bank_code ?? null,
                ],

                // 🔹 STATUTORY DETAILS
                'statutoryDetails' => [
                    'uan'  => $emp->uaz,
                    'esic' => $emp->esip,
                    'lwf'  => $emp->lwf,
                ],

                // 🔹 EDUCATION DETAILS
                'educationDetails' => [
                    'qualification' => $educationInfo->education_level_name ?? null,
                    'qualificationDocumentUrl' => null,
                ],

                // 🔹 EMPLOYMENT DETAILS
                'employmentDetails' => [
                    'employmentType' => $emp->type_of_employment,
                    'skillCategory' => $emp->skill_category,
                    'officeShift' => $officeShift->shift_name ?? null,
                    'reportsTo' => $managerName,
                    'employmentStatus' => $emp->is_active == 1 ? 'Active' : 'Inactive'
                ]
            ]
        ]);
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth('api')->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->respondWithToken(auth('api')->refresh());
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken_old($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 90
        ]);
    }
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth('api')->factory()->getTTL() * 60,
            'user' => [
                'id'    => auth('api')->user()->id,
                'email' => auth('api')->user()->email,
            ]
        ]);
    }
}
