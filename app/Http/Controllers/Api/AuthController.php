<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'phone' => $user->phone,
            'address' => $user->address,
            'avatar' => $user->avatar,
            'kyc_status' => $user->kyc_status ?? 'unverified',
            'store_name' => $user->store_name,
            'store_verified' => (bool) ($user->store_verified ?? false),
            'paylater_limit' => (int) ($user->paylater_limit ?? 0),
            'email_verified_at' => $user->email_verified_at,
        ];
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['sometimes', 'string', Rule::in(['petani', 'pembeli', 'admin'])],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'] ?? 'petani',
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $this->formatUser($user),
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'mode' => ['sometimes', 'string', Rule::in(['read', 'edit', 'delete', 'buyer', 'manage'])],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Credentials tidak valid.'],
            ]);
        }

        $mode = $data['mode'] ?? ($user->role === 'pembeli' ? 'buyer' : 'manage');
        $abilities = match ($mode) {
            'read' => ['products:read', 'orders:read'],
            'edit' => ['products:read', 'products:update'],
            'delete' => ['products:read', 'products:delete'],
            'buyer' => ['products:read', 'orders:read', 'orders:create'],
            'manage' => [
                'products:read',
                'products:create',
                'products:update',
                'products:delete',
                'orders:read',
                'orders:create',
                'orders:update',
            ],
        };

        $token = $user->createToken("agrimarket-{$mode}", $abilities)->plainTextToken;

        return response()->json([
            'token_type' => 'Bearer',
            'token' => $token,
            'abilities' => $abilities,
            'user' => $this->formatUser($user),
        ]);
    }

    public function profile(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'message' => 'User '.$user->name,
            'user' => $this->formatUser($user),
            'abilities' => $user->currentAccessToken()?->abilities ?? [],
        ]);
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $data = $request->safe()->except(['avatar']);

        if ($request->hasFile('avatar')) {
            $dir = public_path('uploads/avatars');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('avatar');
            $filename = 'avatar_'.$user->id.'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['avatar'] = '/uploads/avatars/'.$filename;
        }

        $user->update($data);

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'user' => $this->formatUser($user->fresh()),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil',
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        $user = User::where('email', $data['email'])->firstOrFail();
        $otp = (string) random_int(100000, 999999);
        $user->update(['otp_code' => $otp]);

        return response()->json([
            'message' => 'Kode OTP verifikasi telah dikirim ke email Anda.',
            'sandbox_otp' => $otp,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'otp_code' => ['required', 'string'],
            'new_password' => ['nullable', 'string', 'min:8'],
        ]);

        $user = User::where('email', $data['email'])->firstOrFail();

        if (! $user->otp_code || $user->otp_code !== $data['otp_code']) {
            throw ValidationException::withMessages([
                'otp_code' => ['Kode OTP tidak valid atau sudah kedaluwarsa.'],
            ]);
        }

        $updates = ['otp_code' => null, 'email_verified_at' => now()];
        if (! empty($data['new_password'])) {
            $updates['password'] = Hash::make($data['new_password']);
        }
        $user->update($updates);

        return response()->json([
            'message' => 'Verifikasi OTP berhasil.',
            'user' => $this->formatUser($user->fresh()),
        ]);
    }

    public function submitKyc(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'store_name' => ['required', 'string', 'min:3', 'max:120'],
            'kyc_document' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        $user->update([
            'store_name' => $data['store_name'],
            'kyc_document' => $data['kyc_document'],
            'kyc_status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Pengajuan KYC berhasil dikirim, menunggu verifikasi Admin.',
            'user' => $this->formatUser($user->fresh()),
        ]);
    }

    public function switchRole(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['pembeli', 'petani', 'admin'])],
        ]);

        $email = match ($data['role']) {
            'pembeli' => 'pembeli@tani.id',
            'petani' => 'petani@tani.id',
            'admin' => 'admin@tani.id',
        };

        $user = User::where('email', $email)->firstOrFail();
        $mode = $data['role'] === 'pembeli' ? 'buyer' : 'manage';
        $abilities = $mode === 'buyer'
            ? ['products:read', 'orders:read', 'orders:create']
            : ['products:read', 'products:create', 'products:update', 'products:delete', 'orders:read', 'orders:create', 'orders:update'];

        $token = $user->createToken("agrimarket-{$mode}", $abilities)->plainTextToken;

        return response()->json([
            'token_type' => 'Bearer',
            'token' => $token,
            'abilities' => $abilities,
            'user' => $this->formatUser($user),
        ]);
    }
}
