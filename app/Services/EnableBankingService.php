<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class EnableBankingService
{
    private string $apiUrl;
    private string $clientId;
    private string $privateKeyPath;
    private string $redirectUrl;

    public function __construct()
    {
        $this->apiUrl = config('enablebanking.api_url');
        $this->clientId = config('enablebanking.client_id');
        $this->privateKeyPath = config('enablebanking.private_key_path');
        $this->redirectUrl = config('enablebanking.redirect_url');
    }

    /**
     * Genera un JWT para autenticación con Enable Banking
     */
    private function generateJWT(): string
    {
        try {
            $privateKey = file_get_contents($this->privateKeyPath);
            
            if (!$privateKey) {
                throw new Exception('No se pudo leer la clave privada');
            }

            $header = [
                'typ' => 'JWT',
                'alg' => 'RS256',
                'kid' => $this->clientId
            ];

            $payload = [
                'iss' => 'enablebanking.com',
                'aud' => 'api.enablebanking.com',
                'iat' => time(),
                'exp' => time() + 3600 // Expira en 1 hora
            ];

            return JWT::encode($payload, $privateKey, 'RS256', $this->clientId);
        } catch (Exception $e) {
            Log::error('Error generando JWT: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Obtiene los headers para las peticiones a la API
     */
    private function getHeaders(): array
    {
        $jwt = $this->generateJWT();
        
        return [
            'Authorization' => 'Bearer ' . $jwt,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    /**
     * Obtiene los detalles de la aplicación
     */
    public function getApplicationDetails(): array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->get($this->apiUrl . '/application');

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Error al obtener detalles de la aplicación: ' . $response->body());
        } catch (Exception $e) {
            Log::error('Error en getApplicationDetails: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Obtiene la lista de bancos disponibles (ASPSPs)
     * 
     * @param string|null $country Código de país (MX, ES, FI, etc)
     * @return array
     */
    public function getAvailableASPSPs(?string $country = null): array
    {
        try {
            $url = $this->apiUrl . '/aspsps';
            
            if ($country) {
                $url .= '?country=' . $country;
            }

            $response = Http::withHeaders($this->getHeaders())
                ->get($url);

            if ($response->successful()) {
                $aspsps = $response->json();
                
                // Filtrar por país si se especificó
                if ($country && isset($aspsps['aspsps'])) {
                    return array_filter($aspsps['aspsps'], function($aspsp) use ($country) {
                        return $aspsp['country'] === $country;
                    });
                }
                
                return $aspsps['aspsps'] ?? $aspsps;
            }

            throw new Exception('Error al obtener ASPSPs: ' . $response->body());
        } catch (Exception $e) {
            Log::error('Error en getAvailableASPSPs: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Inicia el proceso de autorización con un banco
     * 
     * @param string $aspspName Nombre del banco
     * @param string $country Código del país
     * @param string $state Estado único para verificación
     * @param string $psuType Tipo de usuario (personal o business)
     * @param int $validDays Días de validez del acceso (default: 90)
     * @return array
     */
    public function initiateAuthorization(
        string $aspspName,
        string $country,
        string $state,
        string $psuType = 'personal',
        int $validDays = 90
    ): array {
        try {
            $validUntil = now()->addDays($validDays)->toIso8601String();

            $body = [
                'access' => [
                    'valid_until' => $validUntil
                ],
                'aspsp' => [
                    'name' => $aspspName,
                    'country' => $country
                ],
                'state' => $state,
                'redirect_url' => $this->redirectUrl,
                'psu_type' => $psuType
            ];

            $response = Http::withHeaders($this->getHeaders())
                ->post($this->apiUrl . '/auth', $body);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Error al iniciar autorización: ' . $response->body());
        } catch (Exception $e) {
            Log::error('Error en initiateAuthorization: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Crea una sesión de usuario con el código de autorización
     * 
     * @param string $authCode Código de autorización recibido del callback
     * @return array
     */
    public function createSession(string $authCode): array
    {
        try {
            $body = ['code' => $authCode];

            $response = Http::withHeaders($this->getHeaders())
                ->post($this->apiUrl . '/sessions', $body);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Error al crear sesión: ' . $response->body());
        } catch (Exception $e) {
            Log::error('Error en createSession: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Obtiene las cuentas del usuario
     * 
     * @param string $sessionId ID de la sesión
     * @return array
     */
    public function getAccounts(string $sessionId): array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->get($this->apiUrl . '/sessions/' . $sessionId . '/accounts');

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Error al obtener cuentas: ' . $response->body());
        } catch (Exception $e) {
            Log::error('Error en getAccounts: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Obtiene el balance de una cuenta
     * 
     * @param string $accountUid UID de la cuenta
     * @return array
     */
    public function getBalances(string $accountUid): array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->get($this->apiUrl . '/accounts/' . $accountUid . '/balances');

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Error al obtener balances: ' . $response->body());
        } catch (Exception $e) {
            Log::error('Error en getBalances: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Obtiene las transacciones de una cuenta
     * 
     * @param string $accountUid UID de la cuenta
     * @param string|null $dateFrom Fecha desde (Y-m-d)
     * @param string|null $dateTo Fecha hasta (Y-m-d)
     * @param string|null $continuationKey Clave para paginación
     * @return array
     */
    public function getTransactions(
        string $accountUid,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        ?string $continuationKey = null
    ): array {
        try {
            $params = [];
            
            if ($dateFrom) {
                $params['date_from'] = $dateFrom;
            }
            
            if ($dateTo) {
                $params['date_to'] = $dateTo;
            }
            
            if ($continuationKey) {
                $params['continuation_key'] = $continuationKey;
            }

            $url = $this->apiUrl . '/accounts/' . $accountUid . '/transactions';
            
            if (!empty($params)) {
                $url .= '?' . http_build_query($params);
            }

            $response = Http::withHeaders($this->getHeaders())
                ->get($url);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Error al obtener transacciones: ' . $response->body());
        } catch (Exception $e) {
            Log::error('Error en getTransactions: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Obtiene todas las transacciones usando paginación
     * 
     * @param string $accountUid UID de la cuenta
     * @param string $dateFrom Fecha desde
     * @param string|null $dateTo Fecha hasta
     * @return array
     */
    public function getAllTransactions(
        string $accountUid,
        string $dateFrom,
        ?string $dateTo = null
    ): array {
        $allTransactions = [];
        $continuationKey = null;

        do {
            $response = $this->getTransactions(
                $accountUid,
                $dateFrom,
                $dateTo,
                $continuationKey
            );

            if (isset($response['transactions'])) {
                $allTransactions = array_merge($allTransactions, $response['transactions']);
            }

            $continuationKey = $response['continuation_key'] ?? null;

        } while ($continuationKey);

        return $allTransactions;
    }

    /**
     * Refresca una sesión existente
     * 
     * @param string $sessionId ID de la sesión
     * @return array
     */
    public function refreshSession(string $sessionId): array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->put($this->apiUrl . '/sessions/' . $sessionId . '/refresh');

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('Error al refrescar sesión: ' . $response->body());
        } catch (Exception $e) {
            Log::error('Error en refreshSession: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Elimina una sesión
     * 
     * @param string $sessionId ID de la sesión
     * @return bool
     */
    public function deleteSession(string $sessionId): bool
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->delete($this->apiUrl . '/sessions/' . $sessionId);

            return $response->successful();
        } catch (Exception $e) {
            Log::error('Error en deleteSession: ' . $e->getMessage());
            throw $e;
        }
    }
}