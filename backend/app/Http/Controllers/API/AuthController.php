<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $payload = $request->payload();
        $payload['role'] = $payload['role'] ?? 'Usuario';

        $user = User::create($payload);
        $token = $user->createToken('frontend')->plainTextToken;

        $this->auditLogger->log(
            module: 'Autenticación',
            action: 'Registro',
            user: $user,
            description: 'Registro de usuario desde el frontend'
        );

        return response()->json([
            'token' => $token,
            'user' => new UserResource($user),
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->credentials();
        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        /** @var User|null $user */
        $user = User::where($loginField, $credentials['login'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'login' => __('auth.failed'),
            ]);
        }

        if (! $user->active) {
            throw ValidationException::withMessages([
                'login' => __('Tu cuenta está desactivada.'),
            ]);
        }

        $user->forceFill(['last_accessed_at' => now()])->save();

        $token = $user->createToken(
            name: 'frontend',
            abilities: ['*'],
            expiresAt: $credentials['remember'] ? now()->addMonth() : now()->addDay()
        );

        $this->auditLogger->log(
            module: 'Autenticación',
            action: 'Login',
            user: $user,
            description: 'Inicio de sesión vía API'
        );

        return response()->json([
            'token' => $token->plainTextToken,
            'user' => new UserResource($user),
        ]);
    }

    public function me(): UserResource
    {
        return new UserResource(Auth::user());
    }

    public function logout(): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $user?->currentAccessToken()?->delete();

        $this->auditLogger->log(
            module: 'Autenticación',
            action: 'Logout',
            user: $user,
            description: 'Cierre de sesión desde el frontend'
        );

        return response()->json(['message' => 'Sesión finalizada.']);
    }
}
