<x-layouts::app title="Mi Perfil">
    <div class="mb-6 w-full">
        <flux:heading size="xl">Mi Perfil Institucional</flux:heading>
        <p class="text-sm text-gray-500 mt-1">Actualiza tu información personal y credenciales de acceso.</p>
        <flux:separator variant="subtle" class="my-4" />
    </div>

    <form action="{{ route('admin.perfil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="bg-white dark:bg-neutral-800 p-6 rounded-lg border border-gray-200 dark:border-gray-700 space-y-6">

            {{-- Foto de Perfil --}}
            <div>
                <flux:label>Fotografía</flux:label>
                <div class="flex items-center gap-6 mt-2">
                    <div class="h-20 w-20 flex-shrink-0 relative">
                        <div class="h-full w-full rounded-2xl border-2 border-slate-100 overflow-hidden bg-slate-50 flex items-center justify-center shadow-inner">
                            <img id="image-preview"
                                 src="{{ $usuario->foto_perfil ? asset('storage/' . $usuario->foto_perfil) : '#' }}"
                                 alt="Preview"
                                 class="{{ $usuario->foto_perfil ? '' : 'hidden' }} h-full w-full object-cover">
                            <flux:icon id="placeholder-icon" name="photo" class="{{ $usuario->foto_perfil ? 'hidden' : '' }} text-slate-300 h-8 w-8" />
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <input type="file" name="foto_perfil" id="foto-input" class="hidden" accept="image/*">
                        <label for="foto-input" class="cursor-pointer flex items-center gap-2 px-6 py-3 bg-white border-2 border-slate-200 rounded-2xl text-slate-600 font-bold hover:border-indigo-500 transition-all text-sm">
                            <flux:icon name="cloud-arrow-up" variant="micro" />
                            <span>Cambiar Fotografía</span>
                        </label>
                        <span id="file-chosen" class="text-sm text-slate-400 italic">
                            {{ $usuario->foto_perfil ? 'Foto actual cargada' : 'Ningún archivo seleccionado' }}
                        </span>
                    </div>
                </div>
                <flux:error name="foto_perfil" class="mt-2" />
            </div>

            {{-- Formulario de Datos --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- Rol (Solo informativo, no editable por seguridad) --}}
                <div>
                    <flux:input label="Rol Asignado" value="{{ $usuario->getRoleNames()->join(', ') }}" disabled />
                </div>

                <flux:input name="name" label="Nombre completo (*)" value="{{ old('name', $usuario->name) }}" required />
                <flux:input name="email" label="Correo Electrónico (*)" type="email" value="{{ old('email', $usuario->email) }}" required />

                <flux:select name="tipo_documento" label="Tipo de Documento (*)" required>
                    <flux:select.option value="cedula de identidad" :selected="old('tipo_documento', $usuario->tipo_documento) == 'cedula de identidad'">Cédula de Identidad</flux:select.option>
                    <flux:select.option value="Pasaporte" :selected="old('tipo_documento', $usuario->tipo_documento) == 'Pasaporte'">Pasaporte</flux:select.option>
                </flux:select>

                <flux:input name="numero_documento" label="Nro. Documento (*)" value="{{ old('numero_documento', $usuario->numero_documento) }}" required />
                <flux:input name="celular" label="Celular (*)" value="{{ old('celular', $usuario->celular) }}" required />

                <div class="md:col-span-3">
                    <flux:input name="direccion" label="Dirección (*)" value="{{ old('direccion', $usuario->direccion) }}" required />
                </div>

                <flux:input name="fecha_nacimiento" label="Fecha de Nacimiento (*)" type="date" value="{{ old('fecha_nacimiento', $usuario->fecha_nacimiento) }}" required />

                <flux:select name="genero" label="Género (*)" required>
                    <flux:select.option value="Masculino" :selected="old('genero', $usuario->genero) == 'Masculino'">Masculino</flux:select.option>
                    <flux:select.option value="Femenino" :selected="old('genero', $usuario->genero) == 'Femenino'">Femenino</flux:select.option>
                </flux:select>

                {{-- Campos de Contraseña --}}
                <flux:input name="password" label="Nueva Contraseña (opcional)" type="password" placeholder="••••••••" />
                <flux:input name="password_confirmation" label="Confirmar Nueva Contraseña" type="password" placeholder="••••••••" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <flux:button type="submit" variant="primary" color="blue">Guardar Cambios</flux:button>
            </div>
        </div>
    </form>

    {{-- Alerta SweetAlert para éxito --}}
    @if (session('mensaje'))
        <script>
            Swal.fire({
                icon: '{{ session('icono', 'success') }}',
                title: '¡Aviso!',
                text: '{{ session('mensaje') }}',
                confirmButtonColor: '#3b82f6',
                timer: 3000,
                timerProgressBar: true
            });
        </script>
    @endif

    <script>
        (function() {
            const actualBtn = document.getElementById('foto-input');
            const fileChosen = document.getElementById('file-chosen');
            const preview = document.getElementById('image-preview');
            const placeholderIcon = document.getElementById('placeholder-icon');

            actualBtn.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    fileChosen.textContent = file.name;
                    fileChosen.classList.add('text-indigo-600', 'font-medium');
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.classList.remove('hidden');
                        placeholderIcon.classList.add('hidden');
                    }
                    reader.readAsDataURL(file);
                }
            });
        })();
    </script>
</x-layouts::app>
