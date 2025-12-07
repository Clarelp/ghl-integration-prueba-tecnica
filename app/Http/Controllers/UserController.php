<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6'
        ]);
         $validated['password'] = bcrypt($validated['password']);

        try {
            // El Observer se encargará de sincronizar con GHL
            $user = User::create($validated);
            
            Log::info('Usuario creado desde interfaz web', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);

            return redirect()->route('users.index')
                ->with('success', 'Usuario creado exitosamente');
        } catch (\Exception $e) {
            Log::error('Error creando usuario', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return back()
                ->withInput()
                ->withErrors(['error' => 'Error al crear el usuario: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20'
        ]);

        try {
            $user->update($validated);
            
            Log::info('Usuario actualizado desde interfaz web', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);

            return redirect()->route('users.index')
                ->with('success', 'Usuario actualizado exitosamente');
        } catch (\Exception $e) {
            Log::error('Error actualizando usuario', [
                'error' => $e->getMessage(),
                'user_id' => $user->id
            ]);

            return back()
                ->withInput()
                ->withErrors(['error' => 'Error al actualizar el usuario: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        try {
            $userEmail = $user->email;
            $user->delete();

            Log::info('Usuario eliminado', [
                'email' => $userEmail
            ]);

            return redirect()->route('users.index')
                ->with('success', 'Usuario eliminado exitosamente');
        } catch (\Exception $e) {
            Log::error('Error eliminando usuario', [
                'error' => $e->getMessage(),
                'user_id' => $user->id
            ]);

            return back()
                ->withErrors(['error' => 'Error al eliminar el usuario: ' . $e->getMessage()]);
        }
    }

    /**
     * Método adicional: Forzar sincronización con GHL
     */
    public function syncWithGHL(User $user)
    {
        try {
            // Disparar evento para sincronizar
            event('eloquent.created: ' . User::class, $user);
            
            return redirect()->route('users.index')
                ->with('success', 'Sincronización con GHL iniciada para usuario: ' . $user->email);
        } catch (\Exception $e) {
            return redirect()->route('users.index')
                ->with('error', 'Error en sincronización: ' . $e->getMessage());
        }
    }
}