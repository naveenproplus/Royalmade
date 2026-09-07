<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Resources\Api\UserResource;
use App\Models\Setting;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $login = $request->validated('email');

        $user = User::query()
            ->where('user_type', 'supervisor')
            ->where(function ($query) use ($login) {
                $query->where('email', $login)->orWhere('mobile', $login);
            })
            ->first();

        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            return ApiResponse::error('Invalid credentials.', 401);
        }

        if ((int) $user->is_active !== 1) {
            return ApiResponse::error('Your account is inactive.', 403);
        }

        $token = $user->createToken('mobile')->plainTextToken;

        return ApiResponse::success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => (new UserResource($user))->resolve(),
            'attendance' => Setting::attendancePolicy(),
        ], 'Logged in successfully.');
    }

    public function logout(Request $request)
    {
        $token = $request->user()?->currentAccessToken();
        if ($token) {
            $token->delete();
        }

        return ApiResponse::success(null, 'Logged out successfully.');
    }

    public function me(Request $request)
    {
        $user = $request->user()->loadCount('projects');

        return ApiResponse::success([
            'user' => (new UserResource($user))->resolve(),
            'assigned_projects_count' => $user->projects_count,
            'attendance' => Setting::attendancePolicy(),
        ]);
    }
}
