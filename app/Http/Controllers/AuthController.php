<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Shift;
use App\Traits\ApiResponse;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

/**
 * @OA\Info(
 *     title="Auth API",
 *     version="1.0.0",
 *     description="API untuk manajemen autentikasi dan pengguna"
 * )
 * 
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 * )
 */

class AuthController extends Controller
{
    use ApiResponse;

    private $mlServiceUrl;

    public function __construct()
    {
        $this->mlServiceUrl = env('ML_MICROSERVICE_URL', 'http://localhost:5000');
    }
    /**
     * @OA\Post(
     *     path="/api/login",
     *     tags={"Authentication"},
     *     summary="Login pengguna",
     *     description="Mendapatkan token akses",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password"},
     *             @OA\Property(property="email", type="string", format="email", example="user@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="password123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Login berhasil",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="user", ref="#/components/schemas/User"),
     *                 @OA\Property(property="token", type="string", example="1|abcdefghijklmnopqrstuvwxyz")
     *             ),
     *             @OA\Property(property="message", type="string", example="Login success")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     */

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return $this->errorResponse('Email or password is incorrect');
        }

        $user = User::where('email', $request->email)->firstOrFail();

        // Blokir login bila tenant user sedang dinonaktifkan (superadmin dikecualikan).
        if (! $user->isSuperAdmin()) {
            $tenant = $user->tenant()->first();
            if (! $tenant || ! $tenant->is_active) {
                Auth::logout();
                return $this->errorResponse('Tenant Anda sedang dinonaktifkan. Hubungi administrator.', 403);
            }
        }

        // Revoke all existing tokens
        // $user->tokens()->delete();

        $data = [
            'user' => $user->load(['outlet', 'lastShift', 'tenant']),
            'token' => $user->createToken('auth_token')->plainTextToken
        ];

        return $this->successResponse($data, 'Login success');
    }

    // public function login(Request $request)
    // {
    //     $credentials = $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     if (Auth::attempt($credentials, $request->remember)) {
    //         $user = Auth::user();
    //         $token = $user->createToken('auth_token')->plainTextToken;
            
    //         // Check if user has a valid role
    //         $validRoles = ['admin', 'manajer', 'kasir'];
            
    //         if (!in_array($user->role, $validRoles)) {
    //             Auth::logout();
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Anda tidak memiliki akses yang diperlukan',
    //             ], 403);
    //         }
            
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Login berhasil',
    //             'data' => [
    //                 'token' => $token,
    //                 'user' => $user,
    //                 'role' => $user->role,
    //                 'outlet' => $user->outlet,
    //                 'shift' => $user->lastShift,
    //             ]
    //         ]);
    //     }

    //     return response()->json([
    //         'success' => false,
    //         'message' => 'Email atau password salah',
    //     ], 401);
    // }

    /**
     * Get authenticated user info
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function meOld(Request $request)
    {
        try {

            $user = $request->user()->load(['outlet', 'lastShift']);

            return $this->successResponse($user, 'User profile retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve user profile: ' . $e->getMessage(), 500);
        }
    }

    public function me(Request $request)
    {
        try {
            $user = $request->user()->load(['outlet', 'lastShift', 'tenant']);

            // Format response untuk kebutuhan frontend
            $userData = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'tenant_id' => $user->tenant_id, // null untuk superadmin platform
                'tenant' => $user->tenant ? [
                    'id' => $user->tenant->id,
                    'name' => $user->tenant->name,
                    'slug' => $user->tenant->slug,
                    'is_active' => $user->tenant->is_active,
                ] : null,
                'outlet_id' => $user->outlet_id, // null atau ID outlet
                'outlet' => $user->outlet ? [
                    'id' => $user->outlet->id,
                    'name' => $user->outlet->name,
                    'address' => $user->outlet->address,
                    'is_active' => $user->outlet->is_active,
                ] : null,
                'last_shift' => $user->lastShift,
                'permissions' => [
                    'is_platform_admin' => $user->isSuperAdmin(),
                    'can_switch_outlets' => is_null($user->outlet_id), // true jika outlet_id = null
                    'can_manage_products' => in_array($user->role, ['superadmin', 'admin']),
                    'can_manage_staff' => in_array($user->role, ['superadmin', 'admin']),
                    'can_view_reports' => true, // Semua role bisa lihat laporan
                ]
            ];

            return $this->successResponse($userData, 'User profile retrieved successfully');
            
        } catch (\Exception $e) {
            \Log::error('User profile fetch error: ' . $e->getMessage());
            return $this->errorResponse('Failed to retrieve user profile: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Logout user (revoke token)
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->successResponse(null, 'Successfully logged out');
    }

    /**
     * Register user
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function registerOld(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|string|in:admin,kasir,supervisor',
            'outlet_id' => 'nullable|exists:outlets,id',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
        ]);

        try {
            DB::beginTransaction();
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'outlet_id' => $request->outlet_id,
            ]);

            if ($request->outlet_id) {
                Shift::create([
                    'user_id' => $user->id,
                    'outlet_id' => $request->outlet_id,
                    'start_time' => $request->start_time,
                    'end_time' => $request->end_time,
                ]);
            }
            DB::commit();
            return $this->successResponse($user, 'User created successfully');
        } catch (\Exception $e) {
            DB::rollBack();
           return $this->errorResponse('Terjadi kesalahan saat menyimpan data. Silakan periksa kembali input Anda.');
        }
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|string|in:admin,kasir,supervisor,manajer',
            'outlet_id' => ['required', Rule::exists('outlets', 'id')->where('tenant_id', TenantContext::id())],
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'face_image' => 'nullable|string', // Base64 image (optional)
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'outlet_id' => $request->outlet_id,
                'is_active' => true,
            ]);

            // Create shift
            Shift::create([
                'user_id' => $user->id,
                'outlet_id' => $request->outlet_id,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'is_active' => true,
            ]);

            DB::commit();

            // Jika ada face_image, kirim ke ML service
            $faceRegistrationResult = null;
            if ($request->has('face_image') && !empty($request->face_image)) {
                $faceRegistrationResult = $this->registerFaceToML($user->id, $request->face_image);
                
                // Update user dengan info face registration
                if ($faceRegistrationResult['success']) {
                    $user->update([
                        'face_encoding' => $faceRegistrationResult['encoding'] ?? null,
                        // 'face_encoding' => $updatedUser->face_encoding,
                        'face_registered_at' => now(),
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => $request->has('face_image') ? 
                    'Staff berhasil ditambahkan' . ($faceRegistrationResult['success'] ? ' dengan Face ID' : ' (gagal registrasi wajah)') : 
                    'Staff berhasil ditambahkan',
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'outlet_id' => $user->outlet_id,
                    'has_face_registered' => $faceRegistrationResult['success'] ?? false,
                    'face_registered_at' => $faceRegistrationResult['success'] ? now() : null,
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('User registration error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Register face to ML service
     */
    private function registerFaceToML($userId, $base64Image)
    {
        try {
            // Validasi base64 format
            if (!str_starts_with($base64Image, 'data:image/')) {
                Log::warning('Invalid base64 format', ['user_id' => $userId]);
                return ['success' => false, 'message' => 'Format gambar tidak valid'];
            }

            // Kirim ke ML service
            $response = Http::timeout(45)
                ->withOptions(['verify' => false])
                ->post("{$this->mlServiceUrl}/api/v1/face/register", [
                    'user_id' => $userId,
                    'image' => $base64Image
                ]);

            $result = $response->json();
            
            Log::info('ML Service response', [
                'user_id' => $userId,
                'response' => $result,
                'status' => $response->status()
            ]);

            if ($response->successful() && $result['success']) {
                return [
                    'success' => true,
                    'encoding' => $result['encoding'] ?? null,
                    'message' => $result['message'] ?? 'Face registered successfully'
                ];
            }

            return [
                'success' => false,
                'message' => $result['message'] ?? 'Face registration failed'
            ];

        } catch (\Exception $e) {
            Log::error('ML Service error', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Error connecting to ML service: ' . $e->getMessage()
            ];
        }
    }


    public function getAllUsers($outletId)
    {
        try {
            $users = User::with('outlet', 'lastShift')->where('outlet_id', $outletId)->get();
            return $this->successResponse($users, 'Users retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|string|in:admin,kasir,supervisor',
            'outlet_id' => ['nullable', Rule::exists('outlets', 'id')->where('tenant_id', TenantContext::id())],
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
        ]);

        try {
            DB::beginTransaction();
            if ($request->filled('password')) {
                $request->merge(['password' => Hash::make($request->password)]);
            }

            $user->update($request->all());
            $user->shifts()->update([
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
            ]);
            DB::commit();
            return $this->successResponse($user, 'User updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage());
        }
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $request->user()->id,
            'password' => 'nullable|string|min:6',
        ]);

        try {
            if ($request->has('password')) {
                $request->merge(['password' => Hash::make($request->password)]);
            }

            $request->user()->update($request->all());
            return $this->successResponse($request->user(), 'Profile updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function destroy(User $user)
    {
        try {
            $user->delete();
            return $this->successResponse(null, 'User deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function validateToken(Request $request)
    {
        return $this->successResponse($request->user(), 'Token is valid');
    }
}
