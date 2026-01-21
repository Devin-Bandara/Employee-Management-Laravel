<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empmast;
use App\Models\Sysmast;
use Inertia\Inertia;

class EmployeeController extends Controller
{
    // 1. Get all Employees (with Department name)
    public function index()
    {
        $employees = Empmast::with('department')->get();
        return response()->json($employees);
    }

    // 2. Add a new Employee
    public function store(Request $request)
    {
        $request->validate([
            'EMPEMP' => 'required|unique:EMPMAST,EMPEMP',
            'EMPNAM' => 'required',
            'EMPDEPSNO' => 'required|exists:SYSMAST,SYSSNO'
        ]);

        Empmast::create($request->all());
        return redirect('/search-employee',303)->with('success', 'Employee added successfully!');
    }

    // 3. Get Departments for your Combo Box
    public function getDepartments()
    {
        // SYSRTP 100 = Departments
        $depts = Sysmast::where('SYSRTP', 100)->get();
        return response()->json($depts);
    }

    // 4. Edit employee by ID
    public function editEmployeeById(Request $request, $id)
    {
        // Validate request data
        $request->validate([
            'EMPEMP' => 'required|numeric|unique:empmast,EMPEMP,' . $id . ',EMPSNO',
            'EMPNAM' => 'required|string',
            'EMPDEPSNO' => 'required|numeric|exists:sysmast,SYSSNO'
        ]);
        // Find employee
        $employee = Empmast::find($id);
        if (!$employee) {
            return response()->json([
                'message' => 'Employee not found'
            ], 404);
        }
        $employee->update($request->all());

        // return response()->json([
        //     'message' => 'Employee updated successfully',
        //     'data' => $employee
        // ], 200);
        return redirect('/search-employee',303)->with('success', 'Employee updated successfully!');
    }

    public function deleteEmployeeById($id)
    {
        $employee = Empmast::find($id);
        if (!$employee) {
            return response()->json([
                'message' => 'Employee not found'
            ], 404);
        }
        $employee->delete();
        return response()->json([
            'message' => 'Employee deleted successfully'
        ], 200);
    }

    public function search(Request $request)
    {
        $query = Empmast::query();

        // Search by employee code
        if ($request->filled('EMPEMP')) {
            $query->where('EMPEMP', 'like', '%' . $request->EMPEMP . '%');
        }

        // Search by employee name
        if ($request->filled('EMPNAM')) {
            $query->where('EMPNAM', 'like', '%' . $request->EMPNAM . '%');
        }

        // Search by department
        if ($request->filled('EMPDEPSNO')) {
            $query->where('EMPDEPSNO', $request->EMPDEPSNO);
        }

        // Search by active status
        if ($request->filled('EMPACTYN')) {
            $query->where('EMPACTYN', $request->EMPACTYN);
        }

        // Search by date of birth
        if ($request->filled('EMPDOB')) {
            $query->whereDate('EMPDOB', $request->EMPDOB);
        }

        // Execute query
        $employees = $query->get();

        return response()->json($employees, 200);
    }

    public function departmentById($id){
        $department= Sysmast::find($id);
        return response()->json($department, 200);
    }

    public function employeeById($id)  {
        $employee= Empmast::find($id);
        return response()->json($employee);
    }

    public function edit($id) {
    $employee = Empmast::with('department')->find($id);

    return Inertia::render('Employee/Create', [
        'employee' => $employee
    ]);
}
}
