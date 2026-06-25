<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\JsonResponse;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('department')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('attendance.index', compact('employees'));
    }

    public function show(int $id): JsonResponse
    {
        $employee = Employee::with('department')->findOrFail($id);

        return response()->json([
            'id' => $employee->id,
            'name' => $employee->name,
            'employee_code' => $employee->employee_code,
            'department' => [
                'id' => $employee->department->id,
                'name' => $employee->department->name,
                'code' => $employee->department->code,
            ],
        ]);
    }
}
