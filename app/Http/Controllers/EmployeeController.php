<?php
namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\EmployeesExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\EmployeeEducation;
use App\Models\EmployeeExperience;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller {
    public function dashboard() {
        $totalEmployees = Employee::count();
        $todayAttendance = DB::table('attendance')->whereDate('date', now()->toDateString())->count();
        $currentMonth = now()->format('Y-m');
        $monthSalary = DB::table('salary')->where('month', $currentMonth)->sum('total');
        $totalUsers = DB::table('users')->count();

        $monthlyAttendance = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyAttendance[] = DB::table('attendance')
                ->whereMonth('date', $i)
                ->whereYear('date', now()->year)
                ->count();
        }

        return view('dashboard', compact('totalEmployees', 'todayAttendance', 'monthSalary', 'totalUsers', 'monthlyAttendance'));
    }
    public function export()
{
    return Excel::download(
        new EmployeesExport,
        'employees_' . date('Y-m-d') . '.xlsx'
    );
}
public function downloadPdf($id)
{
    $employee = Employee::with([
        'education',
        'experience'
    ])->findOrFail($id);

    $pdf = Pdf::loadView('employees.profile-pdf', compact('employee'));

    return $pdf->download(
        'employee_profile_' . $employee->employee_code . '.pdf'
    );
}

    public function index(Request $request) {
        $search = $request->input('search');
        $employees = Employee::when($search, function($query, $search) {
            return $query->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
        })->orderBy('id', 'desc')->paginate(5);

        return view('employees.index', compact('employees', 'search'));
    }

    public function ajax(Request $request) {
        $query = Employee::query();
        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
        }
        if ($request->department) {
            $query->where('department', $request->department);
        }
        $employees = $query->orderBy('name', 'asc')->paginate(5);
        return view('employees.ajax', compact('employees'))->render();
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

    if ($employee->photo && file_exists(public_path('uploads/employees/'.$employee->photo))) {
    unlink(public_path('uploads/employees/'.$employee->photo));
}

$employee->delete();

    return response()->json([
        'success' => true,
        'message' => 'Employee deleted successfully'
    ]);
}

public function create()
{
    return view('employees.form');
}

public function store(Request $request)
{
    $request->validate([
    'name' => 'required|max:255',
    'email' => 'nullable|email|unique:employees,email',
    'phone' => 'required|max:20',
    'salary' => 'nullable|numeric',
    'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
]);
    DB::beginTransaction();

    try {
        $lastEmployee = Employee::latest('id')->first();
        $nextId = $lastEmployee ? $lastEmployee->id + 1 : 1;
        $employeeCode = 'EMP' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        $data = [
    'employee_code'       => $employeeCode,
    'name'                => $request->name,
    'guardian_name'       => $request->guardian_name,
    'guardian_profession' => $request->guardian_profession,
    'email'               => $request->email,
    'phone'               => $request->phone,
    'emergency_contact'   => $request->emergency_contact,
    'address'             => $request->address,
    'cnic'                => $request->cnic,
    'position'            => $request->position,
    'department'          => $request->department,
    'date_joined'         => $request->date_joined,
    'salary'              => $request->salary,
    'marital_status'      => $request->marital_status,
    'religion'            => $request->religion,
    'bank_account'        => $request->bank_account,
    'referred_by'         => $request->referred_by,
];

        // Photo upload
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/employees'), $filename);
            $data['photo'] = $filename;
        }

        // Save employee
        $employee = Employee::create($data);

        // Save Education
if ($request->has('edu_institute')) {
    foreach ($request->edu_institute as $key => $institute) {

        if (!empty(trim($institute))) {

            $employee->education()->create([
                'employee_id' => $employee->id,
                'institute'   => $institute,
                'degree'      => $request->edu_degree[$key] ?? '',
                'duration'    => $request->edu_duration[$key] ?? '',
                'division'    => $request->edu_division[$key] ?? '',
            ]);
        }
    }
}

// Save Experience
if ($request->has('exp_company')) {
    foreach ($request->exp_company as $key => $company) {
        if (!empty($company)) {
            $employee->experience()->create([
                'company'         => $company,
                'position'        => $request->exp_position[$key] ?? null,
                'duration'        => $request->exp_duration[$key] ?? null,
                'responsibilities'=> $request->exp_responsibilities[$key] ?? null,
            ]);
        }
    }
}

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Employee saved successfully'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function update(Request $request, $id)
{
    $request->validate([
    'name' => 'required|max:255',
    'email' => 'nullable|email|unique:employees,email,'.$id,
    'phone' => 'required|max:20',
    'salary' => 'nullable|numeric',
    'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
]);
    DB::beginTransaction();

    try {
        $employee = Employee::findOrFail($id);

        $data = [
            'name'                => $request->input('name'),
            'guardian_name'       => $request->input('guardian_name'),
            'guardian_profession' => $request->input('guardian_profession'),
            'email'               => $request->input('email'),
            'phone'               => $request->input('phone'),
            'emergency_contact'   => $request->input('emergency_contact'),
            'address'             => $request->input('address'),
            'cnic'                => $request->input('cnic'),
            'position'            => $request->input('position'),
            'department'          => $request->input('department'),
            'date_joined'         => $request->input('date_joined'),
            'salary'              => $request->input('salary'),
            'marital_status'      => $request->input('marital_status'),
            'religion'            => $request->input('religion'),
            'bank_account'        => $request->input('bank_account'),
            'referred_by'         => $request->input('referred_by'),
        ];

        // Photo upload
        if ($request->hasFile('photo')) {

    if ($employee->photo && file_exists(public_path('uploads/employees/'.$employee->photo))) {
        unlink(public_path('uploads/employees/'.$employee->photo));
    }

    $file = $request->file('photo');
    $filename = time().'_'.$file->getClientOriginalName();
    $file->move(public_path('uploads/employees'), $filename);

    $data['photo'] = $filename;
}

        // Update main employee
        $employee->update($data);

        /*
        =================================
        UPDATE EDUCATION RECORDS
        =================================
        */

        // Delete old education rows
        $employee->education()->delete();

        // Insert new education rows
        if ($request->has('edu_institute')) {
            foreach ($request->edu_institute as $key => $institute) {

                if (!empty(trim($institute))) {
                    $employee->education()->create([
                        'employee_id' => $employee->id,
                        'institute'   => $institute,
                        'degree'      => $request->edu_degree[$key] ?? '',
                        'duration'    => $request->edu_duration[$key] ?? '',
                        'division'    => $request->edu_division[$key] ?? '',
                    ]);
                }
            }
        }

        /*
        =================================
        UPDATE EXPERIENCE RECORDS
        =================================
        */

        // Delete old experience rows
        $employee->experience()->delete();

        // Insert new experience rows
        if ($request->has('exp_company')) {
            foreach ($request->exp_company as $key => $company) {

                if (!empty(trim($company))) {
                    $employee->experience()->create([
                        'employee_id'      => $employee->id,
                        'company'          => $company,
                        'position'         => $request->exp_position[$key] ?? '',
                        'duration'         => $request->exp_duration[$key] ?? '',
                        'responsibilities' => $request->exp_responsibilities[$key] ?? '',
                    ]);
                }
            }
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Employee updated successfully'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function edit($id)
{
    $employee = Employee::findOrFail($id);

    return view('employees.edit-modal', compact('employee'));
}

public function profile(Request $request)
{
    $employee = Employee::with(['education', 'experience'])
        ->findOrFail($request->id);

    return view('employees.profile', compact('employee'));
}
}