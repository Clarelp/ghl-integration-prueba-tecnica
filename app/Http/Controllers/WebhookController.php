<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function handleContactUpdated(Request $request)
    {
        Log::info('📥 Webhook recibido de GHL', $request->all());
        
        $contact = $request->all();
        
        // 1. Validar que tenemos ID de contacto
        if (!isset($contact['id'])) {
            return response()->json(['error' => 'No contact ID'], 400);
        }
        
        // 2. Buscar o crear usuario por ghl_contact_id
        $user = User::where('ghl_contact_id', $contact['id'])->first();
        
        if (!$user) {
            $user = new User();
            $user->ghl_contact_id = $contact['id'];
        }
        
        // 3. Actualizar datos del usuario
        $user->name = ($contact['firstName'] ?? '') . ' ' . ($contact['lastName'] ?? '');
        $user->email = $contact['email'] ?? $user->email;
        $user->phone = $contact['phone'] ?? $user->phone;
        
        // 4. Si es nuevo usuario, asignar contraseña
        if (!$user->password) {
            $user->password = bcrypt('password123');
        }
        
        // 5. ¡GUARDAR EN LA BASE DE DATOS!
        $user->save();
        
        Log::info('✅ Usuario guardado', ['id' => $user->id]);
        
        return response()->json([
            'status' => 'success',
            'user_id' => $user->id,
            'contact_id' => $contact['id']
        ]);
    }
}