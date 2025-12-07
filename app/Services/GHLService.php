<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GHLService
{
    protected $apiKey;
    protected $locationId;
    protected $baseUrl;

    public function __construct()
    {
        // Leer credenciales del archivo .env
        $this->apiKey = env('GHL_API_KEY');
        $this->locationId = env('GHL_LOCATION_ID');
        $this->baseUrl = 'https://services.leadconnectorhq.com';
    }

    /**
     * Crear o actualizar un contacto en GHL
     * 
     * @param array $data Datos del contacto
     * @return array|null Respuesta de GHL o null si hay error
     */
    public function createOrUpdateContact($data)
    {
        $url = "{$this->baseUrl}/contacts/";

        try {
            // Hacer petición POST a la API de GHL
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Version' => '2021-07-28',
                'Content-Type' => 'application/json',
            ])->post($url, [
                'locationId' => $this->locationId,
                'firstName' => $data['first_name'] ?? '',
                'lastName' => $data['last_name'] ?? '',
                'email' => $data['email'] ?? '',
                'phone' => $data['phone'] ?? '',
            ]);

            // Si la respuesta no es exitosa, loguear error
            if (!$response->successful()) {
                Log::error('GHL API Error', [
                    'status' => $response->status(),
                    'response' => $response->json()
                ]);
                return null;
            }

            // Retornar respuesta JSON
            return $response->json();

        } catch (\Exception $e) {
            // Capturar cualquier excepción (red, timeout, etc.)
            Log::error('GHL API Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Buscar contacto por email en GHL
     * 
     * @param string $email Email a buscar
     * @return array|null Respuesta de GHL o null si hay error
     */
    public function findContactByEmail($email)
    {
        $url = "{$this->baseUrl}/contacts/search";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Version' => '2021-07-28',
                'Content-Type' => 'application/json',
            ])->post($url, [
                'locationId' => $this->locationId,
                'query' => [
                    'email' => $email
                ]
            ]);

            if (!$response->successful()) {
                return null;
            }

            return $response->json();

        } catch (\Exception $e) {
            Log::error('GHL Search Error: ' . $e->getMessage());
            return null;
        }
    }
}