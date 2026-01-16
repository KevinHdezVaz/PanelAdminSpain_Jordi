<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Kreait\Firebase\Auth as FirebaseAuth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    protected $firebaseAuth;

    public function __construct()
    {
        // Configuración de Firebase
        $serviceAccountPath = storage_path('app/firebase/finara-829cf-firebase-adminsdk-fbsvc-12b4c996d6.json');

        if (!file_exists($serviceAccountPath)) {
            throw new \RuntimeException("Archivo de configuración de Firebase no encontrado");
        }

        $this->firebaseAuth = (new Factory)
            ->withServiceAccount($serviceAccountPath)
            ->createAuth();
    }

    /**
     * Registra un nuevo usuario.
     */



public function updateProfile(Request $request)
{
    try {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:500',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other,prefer_not_to_say',
            'occupation' => 'nullable|string|max:100',
        ]);

        // Actualizar nombre del usuario si se proporciona
        if (isset($validated['name'])) {
            $user->update(['name' => $validated['name']]);
            unset($validated['name']);
        }

        // Actualizar o crear perfil
        if ($user->profile) {
            $user->profile->update($validated);
        } else {
            $user->profile()->create($validated);
        }

        // Recargar relaciones
        $user->load('profile');

        return response()->json([
            'user' => $user,
            'message' => 'Perfil actualizado exitosamente'
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'message' => 'Error de validación',
            'errors' => $e->errors()
        ], 422);

    } catch (\Exception $e) {
        \Log::error('Error actualizando perfil:', [
            'user_id' => $request->user()->id,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'message' => 'Error al actualizar perfil',
            'error' => $e->getMessage()
        ], 500);
    }
}

 // app/Http/Controllers/AuthController.php

public function register(Request $request)
{
    try {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:usuarios',
            'password' => 'required|string|min:6',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',  // ✅ NUEVO
        ]);

        Log::info('Datos validados para registro:', $validated);

        // Extraer datos del perfil
        $country = $validated['country'] ?? null;
        $phone = $validated['phone'] ?? null;
        unset($validated['country'], $validated['phone']);

        $validated['password'] = Hash::make($validated['password']);
        $validated['auth_provider'] = 'email';

        // Crear el usuario
        $user = User::create($validated);

        Log::info('Usuario creado:', ['id' => $user->id, 'email' => $user->email]);

        // Crear el perfil del usuario con país y teléfono
        $user->profile()->create([
            'country' => $country,
            'phone' => $phone,  // ✅ NUEVO
        ]);

        Log::info('Perfil de usuario creado.');

        // Cargar la relación del perfil
        $user->load('profile');

        // Crear token
        $token = $user->createToken('auth_token')->plainTextToken;
        Log::info('Token generado para el usuario.');

        return response()->json([
            'user' => $user,
            'token' => $token,
            'message' => 'Usuario registrado exitosamente'
        ], 201);

    } catch (\Exception $e) {
        Log::error('Error en registro:', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'message' => 'Error al registrar usuario',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function getBiometricStatus(Request $request)
{
    try {
        $user = $request->user();

        return response()->json([
            'biometric_enabled' => $user->biometric_enabled ?? false,
            'message' => 'Estado de biometría obtenido exitosamente'
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error obteniendo estado de biometría:', [
            'user_id' => $request->user()->id ?? null,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'message' => 'Error al obtener estado de biometría',
            'error' => $e->getMessage()
        ], 500);
    }
}

/**
 * Habilitar biometría
 */
public function enableBiometric(Request $request)
{
    try {
        $user = $request->user();

        $user->update([
            'biometric_enabled' => true,
        ]);

        Log::info('Biometría habilitada para usuario:', [
            'user_id' => $user->id,
            'email' => $user->email
        ]);

        return response()->json([
            'user' => $user,
            'message' => 'Autenticación biométrica habilitada exitosamente'
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error habilitando biometría:', [
            'user_id' => $request->user()->id,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'message' => 'Error al habilitar autenticación biométrica',
            'error' => $e->getMessage()
        ], 500);
    }
}

/**
 * Deshabilitar biometría
 */
public function disableBiometric(Request $request)
{
    try {
        $user = $request->user();

        $user->update([
            'biometric_enabled' => false,
        ]);

        Log::info('Biometría deshabilitada para usuario:', [
            'user_id' => $user->id,
            'email' => $user->email
        ]);

        return response()->json([
            'user' => $user,
            'message' => 'Autenticación biométrica deshabilitada exitosamente'
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error deshabilitando biometría:', [
            'user_id' => $request->user()->id,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'message' => 'Error al deshabilitar autenticación biométrica',
            'error' => $e->getMessage()
        ], 500);
    }
}

/**
 * Actualizar estado de biometría (toggle)
 */
public function updateBiometricStatus(Request $request)
{
    try {
        $validated = $request->validate([
            'enabled' => 'required|boolean',
        ]);

        $user = $request->user();

        $user->update([
            'biometric_enabled' => $validated['enabled'],
        ]);

        Log::info('Estado de biometría actualizado:', [
            'user_id' => $user->id,
            'enabled' => $validated['enabled']
        ]);

        return response()->json([
            'user' => $user,
            'biometric_enabled' => $user->biometric_enabled,
            'message' => 'Estado de biometría actualizado exitosamente'
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error actualizando estado de biometría:', [
            'user_id' => $request->user()->id,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'message' => 'Error al actualizar estado de biometría',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function get2FAStatus(Request $request)
{
    try {
        $user = $request->user();

        return response()->json([
            'two_factor_enabled' => $user->two_factor_enabled ?? false,
            'two_factor_phone' => $user->two_factor_phone,
            'message' => 'Estado de 2FA obtenido exitosamente'
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error obteniendo estado de 2FA:', [
            'user_id' => $request->user()->id ?? null,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'message' => 'Error al obtener estado de 2FA',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function enable2FA(Request $request)
{
    try {
        $validated = $request->validate([
            'phone' => 'required|string|max:20',
        ]);

        $user = $request->user();

        // Guardar teléfono y habilitar 2FA
        $user->update([
            'two_factor_enabled' => true,
            'two_factor_phone' => $validated['phone'],
        ]);

        Log::info('2FA habilitado para usuario:', [
            'user_id' => $user->id,
            'email' => $user->email,
            'phone' => $validated['phone']
        ]);

        return response()->json([
            'user' => $user,
            'message' => 'Verificación en dos pasos habilitada exitosamente'
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error habilitando 2FA:', [
            'user_id' => $request->user()->id,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'message' => 'Error al habilitar verificación en dos pasos',
            'error' => $e->getMessage()
        ], 500);
    }
}

/**
 * Deshabilitar 2FA
 */
public function disable2FA(Request $request)
{
    try {
        $user = $request->user();

        $user->update([
            'two_factor_enabled' => false,
            'two_factor_phone' => null,
        ]);

        Log::info('2FA deshabilitado para usuario:', [
            'user_id' => $user->id,
            'email' => $user->email
        ]);

        return response()->json([
            'user' => $user,
            'message' => 'Verificación en dos pasos deshabilitada exitosamente'
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error deshabilitando 2FA:', [
            'user_id' => $request->user()->id,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'message' => 'Error al deshabilitar verificación en dos pasos',
            'error' => $e->getMessage()
        ], 500);
    }
}

/**
 * Login actualizado - Verificar si requiere 2FA
 */
public function login(Request $request)
{
    try {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'firebase_2fa_verified' => 'nullable|boolean', // ✅ NUEVO
        ]);

        $user = User::where('email', $validated['email'])->first();

        // Verificar credenciales
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Credenciales inválidas'
            ], 401);
        }

        // ✅ Verificar si requiere 2FA
        if ($user->two_factor_enabled) {
            // Si no ha verificado con Firebase, indicar que necesita 2FA
            if (!isset($validated['firebase_2fa_verified']) || !$validated['firebase_2fa_verified']) {
                Log::info('Usuario requiere verificación 2FA', [
                    'user_id' => $user->id,
                    'phone' => $user->two_factor_phone
                ]);

                return response()->json([
                    'requires_2fa' => true,
                    'phone' => $user->two_factor_phone,
                    'message' => 'Se requiere verificación por SMS'
                ], 200);
            }

            Log::info('Usuario completó verificación 2FA', ['user_id' => $user->id]);
        }

        // Cargar el perfil del usuario
        $user->load('profile');

        // Crear token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'message' => 'Inicio de sesión exitoso'
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'message' => 'Error de validación',
            'errors' => $e->errors()
        ], 422);

    } catch (\Exception $e) {
        Log::error('Error en login:', [
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'message' => 'Error al iniciar sesión',
            'error' => $e->getMessage()
        ], 500);
    }
}

    /**
     * Login con Apple usando Firebase
     */
    public function appleLogin(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id_token' => 'required|string',
                'apple_id' => 'nullable|string',
                'email' => 'nullable|email',
                'given_name' => 'nullable|string',
                'family_name' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $idToken = $request->input('id_token');
            $appleId = $request->input('apple_id');
            $email = $request->input('email');
            $givenName = $request->input('given_name');
            $familyName = $request->input('family_name');

            Log::info("Token de Apple recibido", [
                'apple_id' => $appleId,
                'email' => $email,
                'token_sample' => substr($idToken, 0, 30) . "..."
            ]);

            try {
                // Verificar el token con Firebase
                $verifiedIdToken = $this->firebaseAuth->verifyIdToken($idToken, true);
                $claims = $verifiedIdToken->claims();

                $firebaseUid = $claims->get('sub');
                $emailFromToken = $claims->get('email') ?? $email;

                if (!$emailFromToken) {
                    // Si no hay email, usar apple_id como identificador único
                    Log::warning("Apple Sign In sin email, usando Apple ID", [
                        'apple_id' => $appleId
                    ]);
                }

                // ✅ BUSCAR USUARIO EXISTENTE
                // Primero intentar por email
                $user = null;
                if ($emailFromToken) {
                    $user = User::where('email', $emailFromToken)->first();
                }

                // Si no existe por email, buscar por firebase_uid o apple_id
                if (!$user && $firebaseUid) {
                    $user = User::where('firebase_uid', $firebaseUid)->first();
                }

                $isNewUser = false;

                if (!$user) {
                    // ✅ USUARIO NUEVO
                    $name = trim(($givenName ?? '') . ' ' . ($familyName ?? '')) ?: 'Usuario Apple';

                    $userData = [
                        'name' => $name,
                        'password' => Hash::make(uniqid()),
                        'firebase_uid' => $firebaseUid,
                        'auth_provider' => 'apple',
                    ];

                    // Solo agregar email si existe
                    if ($emailFromToken) {
                        $userData['email'] = $emailFromToken;
                    } else {
                        // Generar email único basado en apple_id
                        $userData['email'] = $appleId . '@privaterelay.appleid.com';
                    }

                    $user = User::create($userData);
                    $isNewUser = true;

                    Log::info("🆕 Usuario nuevo creado con Apple", [
                        'user_id' => $user->id,
                        'email' => $user->email
                    ]);
                } else {
                    // ✅ USUARIO EXISTENTE
                    Log::info("👤 Usuario existente con Apple", [
                        'user_id' => $user->id,
                        'email' => $user->email
                    ]);

                    // Actualizar firebase_uid si no lo tiene
                    if (!$user->firebase_uid) {
                        $user->update(['firebase_uid' => $firebaseUid]);
                    }
                }

                // Crear perfil si no existe
                if (!$user->profile) {
                    $user->profile()->create([]);
                }

                // Cargar relación del perfil
                $user->load('profile');

                // Crear token de autenticación
                $token = $user->createToken('auth_token')->plainTextToken;

                return response()->json([
                    'success' => true,
                    'user' => $user,
                    'token' => $token,
                    'is_new_user' => $isNewUser,
                    'message' => 'Login con Apple exitoso'
                ], 200);

            } catch (\Throwable $e) {
                Log::error("Error al verificar token de Apple", [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'token_sample' => substr($idToken, 0, 50)
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Error en verificación de token de Apple',
                    'error' => $e->getMessage(),
                ], 401);
            }

        } catch (\Exception $e) {
            Log::error("Error general en appleLogin: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error en autenticación con Apple',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Login con Google usando Firebase
     */

    /**
 * Login con Google usando Firebase
 */
public function googleLogin(Request $request)
{
    try {
        $validator = Validator::make($request->all(), [
            'id_token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $idToken = $request->input('id_token');

        Log::info("Token de Google recibido: " . substr($idToken, 0, 30) . "...");

        try {
            $verifiedIdToken = $this->firebaseAuth->verifyIdToken($idToken, true);
            $claims = $verifiedIdToken->claims();

            $firebaseUid = $claims->get('sub');
            $email = $claims->get('email');
            $name = $claims->get('name') ?? 'Usuario Google';

            // ✅ VERIFICAR SI EL USUARIO EXISTE ANTES DE CREARLO
            $user = User::where('email', $email)->first();
            $isNewUser = false;

            if (!$user) {
                // Usuario NUEVO
                $user = User::create([
                    'email' => $email,
                    'name' => $name,
                    'password' => Hash::make(uniqid()),
                    'firebase_uid' => $firebaseUid,
                    'auth_provider' => 'google',
                ]);
                $isNewUser = true;
                Log::info("🆕 Usuario nuevo creado con Google: $email");
            } else {
                // Usuario EXISTENTE - actualizar datos si es necesario
                Log::info("👤 Usuario existente con Google: $email");
            }

            // Crear perfil si no existe
            if (!$user->profile) {
                $user->profile()->create([]);
            }

            // Cargar la relación del perfil
            $user->load('profile');

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'user' => $user,
                'token' => $token,
                'is_new_user' => $isNewUser, // ✅ NUEVO CAMPO
                'message' => 'Login con Google exitoso'
            ], 200);

        } catch (\Throwable $e) {
            Log::error("Error al verificar token de Google:", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'token_sample' => substr($idToken, 0, 50)
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error en verificación de token',
                'error' => $e->getMessage(),
            ], 401);
        }

    } catch (\Exception $e) {
        Log::error("Error general en googleLogin: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Error en autenticación con Google',
            'error' => $e->getMessage(),
        ], 500);
    }
}

    /**
     * Obtener nombre del usuario autenticado
     */
    public function getUserName(Request $request)
    {
        return response()->json([
            'name' => $request->user()->name,
        ]);
    }

    /**
     * Cerrar sesión (elimina todos los tokens del usuario)
     */
    public function logout(Request $request)
    {
        try {
            // Eliminar todos los tokens del usuario
            $request->user()->tokens()->delete();

            Log::info('Usuario cerró sesión:', [
                'user_id' => $request->user()->id
            ]);

            return response()->json([
                'message' => 'Cierre de sesión exitoso'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al cerrar sesión:', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Error al cerrar sesión',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener perfil básico del usuario
     */
    public function profile(Request $request)
    {
        try {
            $user = $request->user();
            $user->load('profile');

            return response()->json([
                'user' => $user,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error obteniendo perfil:', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Error al obtener perfil',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener perfil completo del usuario con datos adicionales
     */
    public function getProfile(Request $request): JsonResponse
    {
        try {
            $user = $request->user();

            // Cargar la relación del perfil
            $user->load('profile');

            return response()->json([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'email_verified_at' => $user->email_verified_at,
                    'auth_provider' => $user->auth_provider ?? 'email',
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                    'profile' => $user->profile,
                ],
                'message' => 'Perfil obtenido exitosamente'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error obteniendo perfil completo:', [
                'user_id' => $request->user()->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'message' => 'Error al obtener el perfil',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar cuenta del usuario
     */
    public function deleteAccount(Request $request): JsonResponse
    {
        try {
            $user = $request->user();

            Log::info('Iniciando eliminación de cuenta', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);

            // Eliminar perfil (cascade eliminará lo relacionado)
            if ($user->profile) {
                $user->profile->delete();
            }

            // Eliminar tokens de autenticación
            $user->tokens()->delete();

            // Eliminar el usuario
            $user->delete();

            Log::info('Cuenta eliminada exitosamente', [
                'user_id' => $user->id
            ]);

            return response()->json([
                'message' => 'Cuenta eliminada exitosamente'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al eliminar cuenta', [
                'user_id' => $request->user()->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'message' => 'Error al eliminar la cuenta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Enviar enlace de recuperación de contraseña
     */
    public function forgotPassword(Request $request)
    {
        try {
            $request->validate(['email' => 'required|email']);

            $status = Password::sendResetLink($request->only('email'));

            if ($status === Password::RESET_LINK_SENT) {
                return response()->json([
                    'message' => 'Enlace de restablecimiento enviado a tu correo'
                ], 200);
            }

            return response()->json([
                'message' => 'No se pudo enviar el enlace. Verifica tu correo.'
            ], 400);

        } catch (\Exception $e) {
            Log::error('Error en forgot password:', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Error al enviar enlace de recuperación',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Restablecer contraseña
     */
    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'token' => 'required',
                'email' => 'required|email',
                'password' => 'required|min:6|confirmed',
            ]);

            $status = Password::reset(
                $request->only('email', 'token', 'password', 'password_confirmation'),
                function ($user, $password) {
                    $user->forceFill([
                        'password' => Hash::make($password)
                    ])->save();

                    // Eliminar todos los tokens antiguos
                    $user->tokens()->delete();
                }
            );

            if ($status === Password::PASSWORD_RESET) {
                return response()->json([
                    'message' => 'Contraseña restablecida exitosamente'
                ], 200);
            }

            return response()->json([
                'message' => 'No se pudo restablecer la contraseña. Token inválido o expirado.'
            ], 400);

        } catch (\Exception $e) {
            Log::error('Error en reset password:', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Error al restablecer contraseña',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
