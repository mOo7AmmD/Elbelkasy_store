<?php

namespace App\Http\Controllers;

use App\apiResponse;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    use apiResponse;

    /**
     * Login user and return JWT token.
     */
public function login(): JsonResponse
{
    $validator = Validator::make(request()->all(), [
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'errors' => $validator->errors(),
            'message' => 'Validation error',
            'status'=>422
        ], 422);
    }

    $credentials = $validator->validated();

    $user = User::where('email', $credentials['email'])->first();

    if (!$user) {
        return response()->json([
            'message' => 'Email or password is incorrect',
        ], 401);
    }

    if (!Hash::check($credentials['password'], $user->password)) {
        return response()->json([
            'message' => 'Email or password is incorrect',
        ], 401);
    }

    $token = auth('api')->login($user);

    return $this->respondWithToken($token);
}
       /**
     * Register a new user.
     */
  public function register(Request $request): JsonResponse
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|between:3,50',

        'email' => [
            'required',
            'string',
            'email',
            'between:12,150',
            'unique:users,email',
        ],

        'password' => 'required|string|between:6,50',

        'phone' => 'nullable|string|digits:11|unique:users,phone',
    ]);

    if ($validator->fails()) {
        return $this->apiResponse($validator->errors(),'Validation error',422);
    }

    $validated = $validator->validated();

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'phone' => $validated['phone'] ?? null,
    ]);

    $token = auth('api')->login($user);

    return $this->respondWithToken($token);
}
    /**
     * Get authenticated user.
     */
    public function me()
    {
        return new UserResource(auth('api')->user());
    }

    /**
     * Logout user and invalidate token.
     */
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Successfully logged out',
        ]);
    }

    /**
     * Refresh JWT token.
     */
    public function refresh(): JsonResponse
    {
        return $this->respondWithToken(
            auth('api')->refresh()
        );
    }

    /**
     * Return token information.
     */
    protected function respondWithToken(string $token): JsonResponse
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ]);
    }
}
