<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreAttendanceRequest;
use App\Http\Resources\Api\AttendanceResource;
use App\Services\AttendanceService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()
            ->attendances()
            ->with('project:id,name,code')
            ->orderByDesc('date')
            ->orderByDesc('id');

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->integer('project_id'));
        }

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date('date'));
        }

        $records = $query->paginate($request->integer('per_page', 15));

        return ApiResponse::success(
            AttendanceResource::collection($records->getCollection())->resolve(),
            'Attendance retrieved.',
            200,
            [
                'current_page' => $records->currentPage(),
                'per_page' => $records->perPage(),
                'total' => $records->total(),
                'last_page' => $records->lastPage(),
            ]
        );
    }

    public function store(StoreAttendanceRequest $request, AttendanceService $attendanceService)
    {
        try {
            $attendance = $attendanceService->markSelfAttendance(
                $request->user(),
                $request->safe()->only(['project_id', 'date', 'type', 'latitude', 'longitude']),
                $request->file('selfie')
            );
        } catch (ValidationException $e) {
            return ApiResponse::error(
                collect($e->errors())->flatten()->first() ?: 'Unable to mark attendance.',
                422,
                null,
                ['errors' => $e->errors()]
            );
        }

        $attendance->load('project:id,name,code');
        $type = $request->validated('type');
        $status = $type === 'check_out' ? 200 : 201;
        $message = $type === 'check_out'
            ? 'Checked out successfully.'
            : 'Checked in successfully.';

        return ApiResponse::success(
            (new AttendanceResource($attendance))->resolve(),
            $message,
            $status
        );
    }
}
