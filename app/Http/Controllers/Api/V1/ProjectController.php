<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ProjectResource;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = $request->user()
            ->projects()
            ->with(['site.client'])
            ->orderBy('name')
            ->paginate($request->integer('per_page', 15));

        return ApiResponse::success(
            ProjectResource::collection($projects->getCollection())->resolve(),
            'Assigned projects retrieved.',
            200,
            [
                'current_page' => $projects->currentPage(),
                'per_page' => $projects->perPage(),
                'total' => $projects->total(),
                'last_page' => $projects->lastPage(),
            ]
        );
    }

    public function show(Request $request, int $id)
    {
        $project = $request->user()
            ->projects()
            ->with(['site.client'])
            ->where('projects.id', $id)
            ->first();

        if (! $project) {
            return ApiResponse::error('Project not found or not assigned to you.', 404);
        }

        return ApiResponse::success(
            (new ProjectResource($project))->resolve(),
            'Project retrieved.'
        );
    }
}
