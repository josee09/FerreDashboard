<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::orderBy('role')->orderBy('name')->get();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/|min:3|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:admin,cajero',
        ], [
            'name.required'      => 'El nombre es obligatorio.',
            'name.regex'         => 'El nombre solo puede contener letras.',
            'name.min'           => 'El nombre debe tener al menos 3 caracteres.',
            'email.required'     => 'El email es obligatorio.',
            'email.unique'       => 'Este email ya está registrado.',
            'password.required'  => 'La contraseña es obligatoria.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'role.required'      => 'El rol es obligatorio.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'activo'   => true,
        ]);

        return redirect()->route('usuarios.index')
                         ->with('success', "Usuario '{$request->name}' creado correctamente.");
    }

    public function edit(User $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'name'  => 'required|string|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/|min:3|max:100',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
            'role'  => 'required|in:admin,cajero',
        ], [
            'name.required'  => 'El nombre es obligatorio.',
            'name.regex'     => 'El nombre solo puede contener letras.',
            'email.required' => 'El email es obligatorio.',
            'email.unique'   => 'Este email ya está en uso.',
            'role.required'  => 'El rol es obligatorio.',
        ]);

        // Evitar que el admin se quite su propio rol
        if ($usuario->id === auth()->id() && $request->role !== 'admin') {
            return redirect()->route('usuarios.edit', $usuario)
                             ->with('error', 'No puedes cambiar tu propio rol.');
        }

        $usuario->update([
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ]);

        return redirect()->route('usuarios.index')
                         ->with('success', "Usuario '{$usuario->name}' actualizado correctamente.");
    }

    public function toggleActivo(User $usuario)
    {
        // Evitar que el admin se desactive a sí mismo
        if ($usuario->id === auth()->id()) {
            return redirect()->route('usuarios.index')
                             ->with('error', 'No puedes desactivarte a ti mismo.');
        }

        $usuario->update(['activo' => !$usuario->activo]);
        $estado = $usuario->activo ? 'activado' : 'desactivado';

        return redirect()->route('usuarios.index')
                         ->with('success', "Usuario '{$usuario->name}' {$estado} correctamente.");
    }
}