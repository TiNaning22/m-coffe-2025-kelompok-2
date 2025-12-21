<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class FaceRecognitionController extends Controller
{
    private $mlServiceUrl;

    public function __construct()
    {
        // URL Python ML Service (sesuaikan dengan config Anda)
        $this->mlServiceUrl = env('ML_MICROSERVICE_URL', 'http://localhost:5000');
    }

    /**
     * Register wajah user
     * POST /api/face/register
     * 
     * Body:
     * {
     *   "user_id": 1,
     *   "image": "data:image/jpeg;base64,..."
     * }
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id',
            'image' => 'required|string|min:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Log image size untuk debugging
            $imageLength = strlen($request->image);
            Log::info('Face registration attempt', [
                'user_id' => $request->user_id,
                'image_size' => $imageLength,
                'image_prefix' => substr($request->image, 0, 50)
            ]);

            // Validasi base64 format
            $image = $request->image;
            
            // Pastikan ada prefix data:image
            if (!str_starts_with($image, 'data:image/')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Format gambar tidak valid. Harus berupa data URI (data:image/...)'
                ], 400);
            }

            // Panggil Python ML Service dengan timeout lebih lama
            $response = Http::timeout(45)
                ->withOptions([
                    'verify' => false, // Disable SSL verification untuk dev
                ])
                ->post("{$this->mlServiceUrl}/api/v1/face/register", [
                    'user_id' => $request->user_id,
                    'image' => $image
                ]);

            $result = $response->json();

            if ($response->successful() && $result['success']) {
                Log::info('Face registered successfully', [
                    'user_id' => $request->user_id,
                    'encoding_size' => $result['encoding_size'] ?? null
                ]);

                return response()->json($result, 200);
            }

            Log::warning('Face registration failed', [
                'user_id' => $request->user_id,
                'response' => $result
            ]);

            return response()->json($result, $response->status());

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('ML Service connection error', [
                'error' => $e->getMessage(),
                'user_id' => $request->user_id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat terhubung ke ML Service. Pastikan service berjalan di ' . $this->mlServiceUrl
            ], 503);
            
        } catch (\Exception $e) {
            Log::error('Face registration error', [
                'error' => $e->getMessage(),
                'user_id' => $request->user_id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Autentikasi dengan face recognition
     * POST /api/face/authenticate
     * 
     * Body:
     * {
     *   "image": "data:image/jpeg;base64,...",
     *   "tolerance": 0.6  // optional
     * }
     */
    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|string',
            'tolerance' => 'nullable|numeric|min:0|max:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Panggil Python ML Service
            $response = Http::timeout(30)
                ->post("{$this->mlServiceUrl}/api/v1/face/authenticate", [
                    'image' => $request->image,
                    'tolerance' => $request->tolerance ?? 0.6
                ]);

            $result = $response->json();

            if ($response->successful() && $result['success'] && $result['authenticated']) {
                // Authentication berhasil
                $user = User::find($result['user']['id']);

                if (!$user || !$user->is_active) {
                    return response()->json([
                        'success' => false,
                        'authenticated' => false,
                        'message' => 'User tidak aktif atau tidak ditemukan'
                    ], 401);
                }

                // Auth::login($user);

                // Generate token (jika pakai Sanctum)
                $token = $user->createToken('face-recognition-login')->plainTextToken;

                Log::info('Face authentication successful', [
                    'user_id' => $user->id,
                    'confidence' => $result['confidence'] ?? null
                ]);

                return response()->json([
                    'success' => true,
                    'authenticated' => true,
                    'message' => 'Login berhasil',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                        'outlet_id' => $user->outlet_id,
                    ],
                    'token' => $token,
                    'confidence' => $result['confidence'] ?? null
                ], 200);
            }

            // Authentication gagal
            Log::warning('Face authentication failed', [
                'distance' => $result['best_distance'] ?? null
            ]);

            return response()->json([
                'success' => false,
                'authenticated' => false,
                'message' => $result['message'] ?? 'Wajah tidak dikenali'
            ], 401);

        } catch (\Exception $e) {
            Log::error('Face authentication error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'authenticated' => false,
                'message' => 'Error connecting to ML service: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check apakah user sudah register face
     * GET /api/face/check/{user_id}
     */
    public function check($userId)
    {
        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        try {
            $response = Http::timeout(10)
                ->get("{$this->mlServiceUrl}/api/v1/face/check/{$userId}");

            return response()->json($response->json(), $response->status());

        } catch (\Exception $e) {
            Log::error('Face check error', [
                'error' => $e->getMessage(),
                'user_id' => $userId
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error connecting to ML service: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus face encoding (untuk re-register)
     * DELETE /api/face/delete
     * 
     * Body:
     * {
     *   "user_id": 1
     * }
     */
    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $response = Http::timeout(10)
                ->delete("{$this->mlServiceUrl}/api/v1/face/delete", [
                    'user_id' => $request->user_id
                ]);

            $result = $response->json();

            if ($response->successful() && $result['success']) {
                Log::info('Face encoding deleted', [
                    'user_id' => $request->user_id
                ]);
            }

            return response()->json($result, $response->status());

        } catch (\Exception $e) {
            Log::error('Face delete error', [
                'error' => $e->getMessage(),
                'user_id' => $request->user_id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error connecting to ML service: ' . $e->getMessage()
            ], 500);
        }
    }
}