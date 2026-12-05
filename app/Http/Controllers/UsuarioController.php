<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Storage;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $usuarios = User::query();

        $usuarios = User::withTrashed()
                  ->when($buscar, function ($query) use ($buscar) {
                      $query->where('name', 'like', '%' . $buscar . '%')
                            ->orWhere('email', 'like', '%' . $buscar . '%');
                  })
                  ->paginate(10)
                  ->withQueryString();

    return view('admin.usuarios.index', compact('usuarios', 'buscar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::where('name', '!=', 'SUPER ADMIN')->get();
        return view('admin.usuarios.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validación de los datos
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'tipo_documento' => 'required|in:cedula de identidad,Pasaporte',
            'numero_documento' => 'required|string|unique:users,numero_documento',
            'celular' => 'required|string',
            'direccion' => 'required|string',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required|in:Masculino,Femenino',
            'estado' => 'required|in:Activo,Inactivo',
            'foto_perfil' => 'nullable|image|max:2048', // Max 2MB
            'rol' => 'required|string|exists:roles,name|not_in:SUPER ADMIN'
        ]);

        // 2. Manejo de la foto
        if ($request->hasFile('foto_perfil')) {
            $path = $request->file('foto_perfil')->store('usuarios', 'public');
            $validated['foto_perfil'] = $path;
        }

        // 3. Crear usuario (Hashear contraseña)
        $validated['password'] = bcrypt($validated['password']);
        $user = User::create($validated);

        // 4. Asignar rol (Spatie)
        $user->assignRole($request->rol);

        return redirect()->route('admin.usuarios.index')->with([
            'mensaje' => 'Usuario registrado con éxito',
            'icono'   => 'success'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $usuario = User::withTrashed()->findOrFail($id);
        return view('admin.usuarios.show', compact('usuario'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $usuario = User::findOrFail($id);

        // Bloqueo: Si el usuario a editar es SUPER ADMIN y el usuario logueado NO es SUPER ADMIN
        if ($usuario->hasRole('SUPER ADMIN') && !auth()->user()->hasRole('SUPER ADMIN')) {
            return redirect()->route('admin.usuarios.index')->with([
                'mensaje' => 'No tienes permisos para editar a un Super Admin',
                'icono' => 'error'
            ]);
        }

        if ($usuario->hasRole('SUPER ADMIN')) {
            $roles = Role::all();
        } else {
            $roles = Role::where('name', '!=', 'SUPER ADMIN')->get();
        }

        return view('admin.usuarios.edit', compact('usuario', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $usuario = User::findOrFail($id);

        // Bloqueo de seguridad: Nadie excepto otro SUPER ADMIN puede modificar a un SUPER ADMIN
        if ($usuario->hasRole('SUPER ADMIN') && !auth()->user()->hasRole('SUPER ADMIN')) {
            return redirect()->route('admin.usuarios.index')->with([
                'mensaje' => 'No tienes permisos para modificar los datos de un Super Admin',
                'icono' => 'error'
            ]);
        }

        // Si es SUPER ADMIN, permitimos que mantenga su rol sin restricciones
        $rolRule = $usuario->hasRole('SUPER ADMIN')
            ? 'required|string|exists:roles,name'
            : 'required|string|exists:roles,name|not_in:SUPER ADMIN';

        // 1. Validaciones
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
            'rol' => $rolRule,
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tipo_documento' => 'required',
            'numero_documento' => 'required',
            'celular' => 'required',
            'direccion' => 'required',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required',
            'estado' => 'required',
            // Validamos la contraseña solo si el usuario decide cambiarla
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // 2. Manejo de la foto
        if ($request->hasFile('foto_perfil')) {
            if ($usuario->foto_perfil) {
                Storage::disk('public')->delete($usuario->foto_perfil);
            }
            $path = $request->file('foto_perfil')->store('usuarios', 'public');
            $usuario->foto_perfil = $path;
        }

        // 3. Actualizar datos (Incluimos la foto si fue actualizada)
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->tipo_documento = $request->tipo_documento;
        $usuario->numero_documento = $request->numero_documento;
        $usuario->celular = $request->celular;
        $usuario->direccion = $request->direccion;
        $usuario->fecha_nacimiento = $request->fecha_nacimiento;
        $usuario->genero = $request->genero;
        $usuario->estado = $request->estado;

        // Solo actualizar contraseña si viene en el request
        if ($request->filled('password')) {
            $usuario->password = bcrypt($request->password);
        }

        $usuario->save();

        // 4. Sincronizar rol
        $usuario->syncRoles([$request->rol]);

        return redirect()->route('admin.usuarios.index')->with([
            'mensaje' => 'Usuario actualizado correctamente',
            'icono' => 'success'
        ]);
    }

    public function restaurar($id)
    {
        $usuario = User::withTrashed()->findOrFail($id);
        $usuario->restore();

        // Redirigir con el mensaje 'success'
        return redirect()->back()->with('success', 'Usuario restaurado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $usuario = User::findOrFail($id);
        if ($usuario->hasRole('SUPER ADMIN')) {
            return redirect()->route('admin.usuarios.index')->with([
                'mensaje' => 'No puedes eliminar a un Super Admin',
                'icono' => 'error'
            ]);
        }
        $usuario->delete();
        return redirect()->route('admin.usuarios.index')->with([
            'mensaje' => 'Usuario eliminado correctamente',
            'icono' => 'success'
        ]);
    }

    /**
     * Mostrar la vista del perfil del usuario autenticado.
     */
    public function miPerfil()
    {
        $usuario = auth()->user();
        return view('admin.usuarios.perfil', compact('usuario'));
    }

    /**
     * Actualizar los datos del perfil del usuario autenticado.
     */
    public function actualizarPerfil(Request $request)
    {
        $usuario = auth()->user();

        // Validaciones (el email y número de documento son únicos exceptuando al propio usuario)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tipo_documento' => 'required',
            'numero_documento' => 'required|unique:users,numero_documento,' . $usuario->id,
            'celular' => 'required',
            'direccion' => 'required',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required',
            // La contraseña es opcional, pero si la ponen debe tener mínimo 8 caracteres y confirmación
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Manejo de la foto de perfil
        if ($request->hasFile('foto_perfil')) {
            if ($usuario->foto_perfil) {
                Storage::disk('public')->delete($usuario->foto_perfil);
            }
            $path = $request->file('foto_perfil')->store('usuarios', 'public');
            $usuario->foto_perfil = $path;
        }

        // Actualizar datos permitidos
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->tipo_documento = $request->tipo_documento;
        $usuario->numero_documento = $request->numero_documento;
        $usuario->celular = $request->celular;
        $usuario->direccion = $request->direccion;
        $usuario->fecha_nacimiento = $request->fecha_nacimiento;
        $usuario->genero = $request->genero;

        // Actualizar contraseña si fue ingresada
        if ($request->filled('password')) {
            $usuario->password = bcrypt($request->password);
        }

        $usuario->save();

        return redirect()->route('admin.perfil.index')->with([
            'mensaje' => '¡Perfil actualizado correctamente!',
            'icono' => 'success'
        ]);
    }
}
