<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Services\GeoLocationService;
use App\Services\ShiftValidationService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttendanceController extends Controller
{
    public function __construct(
        private GeoLocationService $geoService,
        private ShiftValidationService $shiftService
    ) {}

    public function index()
{
    $employees = Employee::where('is_active', 1)->get();

    return view('attendance.index', compact('employees'));
}

public function getEmployee($id)
{
    $employee = Employee::with('department')->findOrFail($id);

    return response()->json($employee);
}

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'photo' => 'required|string',
        ]);

        $shiftValidation = $this->shiftService->validateCurrentShift();
        if (! $shiftValidation['allowed']) {
            return response()->json([
                'success' => false,
                'message' => $shiftValidation['message'],
            ], 403);
        }

        $shift = $shiftValidation['shift'];

        if ($this->shiftService->hasAlreadyCheckedIn($validated['employee_id'], $shift->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absensi untuk shift ini hari ini.',
            ], 422);
        }

        $geoCheck = $this->geoService->isWithinOfficeRadius(
            (float) $validated['latitude'],
            (float) $validated['longitude']
        );

        if (! $geoCheck['allowed']) {
            return response()->json([
                'success' => false,
                'message' => sprintf(
                    'Anda berada %.0f meter dari kantor. Absensi hanya diizinkan dalam radius %d meter.',
                    $geoCheck['distance'],
                    $geoCheck['max_radius']
                ),
                'distance' => $geoCheck['distance'],
            ], 403);
        }

        $photoPath = $this->savePhoto($validated['photo'], $validated['employee_id']);

        $employee = Employee::findOrFail($validated['employee_id']);
        $now = Carbon::now('Asia/Jakarta');

        $attendance = Attendance::create([
            'employee_id' => $validated['employee_id'],
            'shift_id' => $shift->id,
            'attendance_date' => $now->toDateString(),
            'check_in_time' => $now->format('H:i:s'),
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'distance_from_office' => $geoCheck['distance'],
            'photo_path' => $photoPath,
            'status' => $shiftValidation['is_late'] ? 'late' : 'on_time',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil dicatat!',
            'data' => [
                'employee_name' => $employee->name,
                'department' => $employee->department->name,
                'check_in_time' => $now->format('H:i'),
                'status' => $attendance->status === 'on_time' ? 'Tepat Waktu' : 'Terlambat',
                'distance' => $geoCheck['distance'],
            ],
        ]);
    }

    public function checkStatus(): JsonResponse
    {
        $shiftValidation = $this->shiftService->validateCurrentShift();

        return response()->json([
            'allowed' => $shiftValidation['allowed'],
            'message' => $shiftValidation['message'],
            'shift' => $shiftValidation['shift'] ? [
                'name' => $shiftValidation['shift']->name,
                'start' => $shiftValidation['shift_start'] ?? null,
                'deadline' => $shiftValidation['deadline'] ?? null,
            ] : null,
            'current_time' => Carbon::now('Asia/Jakarta')->format('H:i:s'),
        ]);
    }

    private function savePhoto(string $base64Photo, int $employeeId): string
    {
        $image = preg_replace('/^data:image\/\w+;base64,/', '', $base64Photo);
        $image = str_replace(' ', '+', $image);
        $imageData = base64_decode($image);

        $filename = sprintf(
            'attendance/%s/%s_%d.jpg',
            Carbon::now('Asia/Jakarta')->format('Y-m-d'),
            Str::random(16),
            $employeeId
        );

        Storage::disk('public')->put($filename, $imageData);

        return $filename;
    }
}
