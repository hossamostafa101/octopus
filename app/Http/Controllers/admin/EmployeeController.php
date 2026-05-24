<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['user.roles'])->orderByDesc('id');

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('job_title', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $employees = $query->paginate(20);

        return view('admin.sections.employees.index', compact('employees'));
    }

    public function create()
    {
        $roles = Role::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.sections.employees.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $this->validateEmployee($request);

        DB::transaction(function () use ($data) {
            $roleName = $data['role_name'] ?? null;

            $user = User::create([
                'name'      => $data['full_name'],
                'username'  => $data['username'],
                'email'     => $data['login_email'],
                'phone'     => $data['phone'] ?? null,
                'password'  => Hash::make($data['password']),
                'type'      => '1',
                'title'     => $data['job_title'] ?? 'employee',
                'is_admin'  => 0,
            ]);

            if ($roleName) {
                $user->syncRoles([$roleName]);
            }

            Employee::create([
                'user_id'           => $user->id,
                'employee_code'     => $data['employee_code'] ?? null,
                'full_name'         => $data['full_name'],
                'job_title'         => $data['job_title'] ?? null,
                'department'        => $data['department'] ?? null,
                'phone'             => $data['phone'] ?? null,
                'email'             => $data['work_email'] ?? null,
                'national_id'       => $data['national_id'] ?? null,
                'hire_date'         => $data['hire_date'] ?? null,
                'salary_type'       => $data['salary_type'],
                'basic_salary'      => $data['basic_salary'] ?? 0,
                'commission_type'   => $data['commission_type'] ?? null,
                'commission_value'  => $data['commission_value'] ?? null,
                'status'            => $data['status'] ?? 'active',
                'address'           => $data['address'] ?? null,
                'notes'             => $data['notes'] ?? null,
                'created_by'        => Auth::id(),
            ]);
        });

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'تم إضافة الموظف وحساب الدخول بنجاح');
    }

    public function show(Employee $employee)
    {
        $employee->load(['user.roles', 'assignedCustomers']);

        return view('admin.sections.employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $roles = Role::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        $employee->load('user.roles');

        return view('admin.sections.employees.edit', compact('employee', 'roles'));
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $this->validateEmployee($request, $employee->id, $employee->user_id);

        DB::transaction(function () use ($data, $employee) {
            $roleName = $data['role_name'] ?? null;

            $user = $employee->user;

            if (!$user) {
                $user = User::create([
                    'name'      => $data['full_name'],
                    'username'  => $data['username'],
                    'email'     => $data['login_email'],
                    'phone'     => $data['phone'] ?? null,
                    'password'  => Hash::make($data['password'] ?: '12345678'),
                    'type'      => '1',
                    'title'     => $data['job_title'] ?? 'employee',
                    'is_admin'  => 0,
                ]);

                $employee->user_id = $user->id;
            } else {
                $user->name     = $data['full_name'];
                $user->username = $data['username'];
                $user->email    = $data['login_email'];
                $user->phone    = $data['phone'] ?? null;
                $user->title    = $data['job_title'] ?? 'employee';

                if (!empty($data['password'])) {
                    $user->password = Hash::make($data['password']);
                }

                $user->save();
            }

            if ($roleName) {
                $user->syncRoles([$roleName]);
            } else {
                $user->syncRoles([]);
            }

            $employee->update([
                'user_id'           => $user->id,
                'employee_code'     => $data['employee_code'] ?? null,
                'full_name'         => $data['full_name'],
                'job_title'         => $data['job_title'] ?? null,
                'department'        => $data['department'] ?? null,
                'phone'             => $data['phone'] ?? null,
                'email'             => $data['work_email'] ?? null,
                'national_id'       => $data['national_id'] ?? null,
                'hire_date'         => $data['hire_date'] ?? null,
                'salary_type'       => $data['salary_type'],
                'basic_salary'      => $data['basic_salary'] ?? 0,
                'commission_type'   => $data['commission_type'] ?? null,
                'commission_value'  => $data['commission_value'] ?? null,
                'status'            => $data['status'] ?? 'active',
                'address'           => $data['address'] ?? null,
                'notes'             => $data['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'تم تعديل بيانات الموظف وحساب الدخول بنجاح');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->assignedCustomers()->exists()) {
            return redirect()
                ->route('admin.employees.index')
                ->with('error', 'لا يمكن حذف الموظف لأنه مرتبط بعملاء حاليًا');
        }

        DB::transaction(function () use ($employee) {
            $user = $employee->user;

            $employee->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'تم حذف الموظف وحساب الدخول بنجاح');
    }

    protected function validateEmployee(Request $request, ?int $employeeId = null, ?int $userId = null): array
    {
        $data = $request->validate([
            'employee_code'     => ['nullable', 'string', 'max:50', 'unique:employees,employee_code,' . ($employeeId ?? 'NULL') . ',id'],
            'full_name'         => ['required', 'string', 'max:255'],
            'job_title'         => ['nullable', 'string', 'max:255'],
            'department'        => ['nullable', 'string', 'max:100'],
            'phone'             => ['nullable', 'string', 'max:50'],
            'work_email'        => ['nullable', 'email', 'max:255'],
            'national_id'       => ['nullable', 'string', 'max:100'],
            'hire_date'         => ['nullable', 'date'],

            'salary_type'       => ['required', 'in:monthly,daily,commission,monthly_plus_commission'],
            'basic_salary'      => ['nullable', 'numeric', 'min:0'],
            'commission_type'   => ['nullable', 'in:fixed,percent'],
            'commission_value'  => ['nullable', 'numeric', 'min:0'],

            'status'            => ['nullable', 'in:active,inactive'],
            'address'           => ['nullable', 'string', 'max:255'],
            'notes'             => ['nullable', 'string'],

            'username'          => ['required', 'string', 'max:255', 'unique:users,username,' . ($userId ?? 'NULL') . ',id'],
            'login_email'       => ['required', 'email', 'max:255', 'unique:users,email,' . ($userId ?? 'NULL') . ',id'],
            'password'          => [$employeeId ? 'nullable' : 'required', 'string', 'min:6', 'confirmed'],

            'role_name'         => ['nullable', 'string', 'exists:roles,name'],
        ]);

        $data['basic_salary'] = $data['basic_salary'] ?? 0;
        $data['status'] = $data['status'] ?? 'active';

        if (!in_array($data['salary_type'], ['commission', 'monthly_plus_commission'])) {
            $data['commission_type'] = null;
            $data['commission_value'] = null;
        }

        return $data;
    }
}