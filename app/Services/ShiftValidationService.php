<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Shift;
use Carbon\Carbon;

class ShiftValidationService
{
    /**
     * Validasi apakah absensi masih diizinkan berdasarkan shift aktif.
     */
    public function validateCurrentShift(): array
    {
        $now = Carbon::now('Asia/Jakarta');
        $toleranceMinutes = (int) config('attendance.late_tolerance_minutes');

        $activeShift = Shift::where('is_active', true)
            ->get()
            ->first(function (Shift $shift) use ($now) {
                return $this->isWithinShiftWindow($shift, $now);
            });

        if (! $activeShift) {
            return [
                'allowed' => false,
                'message' => 'Saat ini bukan jam absensi. Silakan absen sesuai jadwal shift Anda.',
                'shift' => null,
            ];
        }

        $shiftStart = $this->resolveShiftStart($activeShift, $now);
        $deadline = $shiftStart->copy()->addMinutes($toleranceMinutes);

        if ($now->greaterThan($deadline)) {
            return [
                'allowed' => false,
                'message' => sprintf(
                    'Waktu absensi sudah ditutup. Batas toleransi keterlambatan (%d menit) telah lewat.',
                    $toleranceMinutes
                ),
                'shift' => $activeShift,
                'shift_start' => $shiftStart->format('H:i'),
                'deadline' => $deadline->format('H:i'),
            ];
        }

        $isLate = $now->greaterThan($shiftStart);

        return [
            'allowed' => true,
            'message' => $isLate
                ? 'Anda terlambat, tetapi masih dalam batas toleransi.'
                : 'Anda tepat waktu.',
            'shift' => $activeShift,
            'is_late' => $isLate,
            'shift_start' => $shiftStart->format('H:i'),
            'deadline' => $deadline->format('H:i'),
        ];
    }

    private function isWithinShiftWindow(Shift $shift, Carbon $now): bool
    {
        [$start, $end] = $this->resolveShiftWindow($shift, $now);

        return $now->between($start, $end);
    }

    private function resolveShiftStart(Shift $shift, Carbon $now): Carbon
    {
        [$start] = $this->resolveShiftWindow($shift, $now);

        return $start;
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function resolveShiftWindow(Shift $shift, Carbon $now): array
    {
        $start = Carbon::parse($shift->start_time, 'Asia/Jakarta')->setDateFrom($now);
        $end = Carbon::parse($shift->end_time, 'Asia/Jakarta')->setDateFrom($now);

        if ($end->lessThanOrEqualTo($start)) {
            if ($now->lessThan($start)) {
                $start->subDay();
            } else {
                $end->addDay();
            }
        }

        return [$start, $end];
    }

    public function hasAlreadyCheckedIn(int $employeeId, int $shiftId): bool
    {
        return Attendance::where('employee_id', $employeeId)
            ->where('shift_id', $shiftId)
            ->whereDate('attendance_date', Carbon::today('Asia/Jakarta'))
            ->exists();
    }
}
