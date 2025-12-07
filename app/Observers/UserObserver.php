<?php

namespace App\Observers;

use App\Models\User;
use App\Services\GHLService;

class UserObserver
{
    protected $ghlService;

    /**
     * Constructor - Inyecta el servicio GHL automáticamente
     */
    public function __construct(GHLService $ghlService)
    {
        $this->ghlService = $ghlService;
    }

    /**
     * Se ejecuta CUANDO SE CREA un nuevo usuario
     */
    public function created(User $user)
    {
        $this->syncToGHL($user);
    }

    /**
     * Se ejecuta CUANDO SE ACTUALIZA un usuario existente
     */
    public function updated(User $user)
    {
        // Solo sincronizar si cambian campos relevantes
        // isDirty() verifica si el campo cambió desde la última sincronización
        if ($user->isDirty(['name', 'email', 'phone'])) {
            $this->syncToGHL($user);
        }
    }

    /**
     * Función privada que contiene la lógica de sincronización con GHL
     */
    protected function syncToGHL(User $user)
    {
        // Separar el nombre completo en nombre y apellido
        // Ejemplo: "Juan Pérez" → $firstName = "Juan", $lastName = "Pérez"
        $nameParts = explode(' ', $user->name, 2);
        $firstName = $nameParts[0];
        $lastName = $nameParts[1] ?? ''; // Si no hay apellido, queda vacío

        // Preparar datos para enviar a GHL
        $data = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $user->email,
            'phone' => $user->phone ?? '', // Si no tiene teléfono, envía vacío
        ];

        // Llamar al servicio GHL para crear/actualizar contacto
        $response = $this->ghlService->createOrUpdateContact($data);

        // Si GHL devuelve un ID de contacto, guardarlo en el usuario
        if ($response && isset($response['contact']['id'])) {
            // saveQuietly() guarda sin disparar eventos del Observer
            // Esto evita un bucle infinito (guardar → observer → guardar → ...)
            $user->ghl_contact_id = $response['contact']['id'];
            $user->saveQuietly();
        }
    }
}