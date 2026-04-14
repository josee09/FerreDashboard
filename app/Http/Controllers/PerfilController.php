<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    public function index()
    {
        return view('perfil.index');
    }

    public function actualizarInfo(Request $request)
    {
        $usuario = auth()->user();

        $request->validate([
            'name'  => 'required|string|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/|min:3|max:100',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
        ], [
            'name.required'  => 'El nombre es obligatorio.',
            'name.regex'     => 'El nombre solo puede contener letras.',
            'name.min'       => 'El nombre debe tener al menos 3 caracteres.',
            'email.required' => 'El email es obligatorio.',
            'email.unique'   => 'Este email ya está en uso.',
        ]);

        $usuario->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('perfil.index')
                         ->with('success', 'Información actualizada correctamente.');
    }

    public function actualizarPassword(Request $request)
    {
        $request->validate([
            'password_actual'  => 'required',
            'password'         => 'required|min:8|confirmed',
        ], [
            'password_actual.required' => 'Ingresa tu contraseña actual.',
            'password.required'        => 'Ingresa una nueva contraseña.',
            'password.min'             => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed'       => 'Las contraseñas no coinciden.',
        ]);

        if (!Hash::check($request->password_actual, auth()->user()->password)) {
            return redirect()->route('perfil.index')
                             ->with('error', 'La contraseña actual es incorrecta.');
        }

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('perfil.index')
                         ->with('success', 'Contraseña actualizada correctamente.');
    }
}