
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Iniciar Sesión - Sistema Clínico</title>

    @include('partials.head')
    @fluxStyles
</head>

<body class="min-h-screen bg-[#050b18] text-white font-sans antialiased">

    <div class="min-h-screen flex flex-col">

        <!-- CONTENIDO PRINCIPAL -->
        <main class="flex-1 grid grid-cols-1 lg:grid-cols-[55%_45%]">

            <!-- ===================================== -->
            <!-- COLUMNA IZQUIERDA -->
            <!-- ===================================== -->

            <section
                class="relative flex flex-col justify-end min-h-[480px] lg:min-h-0 bg-cover bg-center overflow-hidden"
                style="background-image: url('{{ asset('img/portada.png') }}');"
            >

                <!-- Oscurecimiento de imagen -->
                <div class="absolute inset-0 bg-gradient-to-t from-[#020817] via-[#020817]/50 to-[#020817]/10"></div>

                <div class="absolute inset-0 bg-gradient-to-r from-blue-950/20 to-transparent"></div>

                <!-- Branding -->
                <div class="relative z-10 px-6 sm:px-10 lg:px-12 pb-12 lg:pb-16">

                    <div class="flex items-center gap-5 sm:gap-7">

                        <!-- Logo corazón -->
                        <div class="w-24 h-24 sm:w-32 sm:h-32 shrink-0 flex items-center justify-center">

                            <img
                                src="{{ asset('img/fondo.png') }}"
                                alt="Sistema Clínico"
                                class="w-full h-full object-contain drop-shadow-[0_0_15px_rgba(0,174,255,0.35)]"
                            >

                        </div>

                        <!-- Nombre y eslogan -->
                        <div class="min-w-0">

                            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white drop-shadow-lg">
                                Sistema <span class="text-[#079df5]">Clínico</span>
                            </h1>

                            <div class="flex items-center gap-3 mt-3">

                                <span class="hidden sm:block w-12 h-[2px] bg-cyan-500"></span>

                                <p class="text-sm sm:text-lg italic text-blue-100/90 whitespace-nowrap">
                                    Tu salud, nuestra prioridad
                                </p>

                                <span class="hidden sm:block w-12 h-[2px] bg-cyan-500"></span>

                            </div>

                        </div>

                    </div>

                </div>

            </section>


            <!-- ===================================== -->
            <!-- COLUMNA DERECHA - LOGIN -->
            <!-- ===================================== -->

            <section class="relative flex items-center justify-center bg-[#080f20] px-5 py-12 sm:px-10 lg:px-12">

                <!-- Luces decorativas -->
                <div class="absolute top-0 right-0 w-72 h-72 bg-blue-600/10 blur-[120px] rounded-full pointer-events-none"></div>

                <div class="absolute bottom-0 left-0 w-64 h-64 bg-cyan-500/5 blur-[100px] rounded-full pointer-events-none"></div>


                <!-- TARJETA DE LOGIN -->
                <div class="relative z-10 w-full max-w-xl">

                    <div class="bg-[#0d172b]/90 border border-blue-400/50 rounded-[28px] shadow-[0_0_35px_rgba(0,100,255,0.12)] px-6 py-9 sm:px-10 sm:py-10">

                        <!-- LOGO Y TITULO -->
                        <div class="text-center mb-8">

                            <div class="w-24 h-24 mx-auto mb-4 flex items-center justify-center">

                                <img
                                    src="{{ asset('img/logo.png') }}"
                                    alt="Logo Sistema Clínico"
                                    class="w-full h-full object-contain drop-shadow-[0_0_15px_rgba(0,174,255,0.25)]"
                                >

                            </div>

                            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                                Iniciar <span class="text-[#079df5]">Sesión</span>
                            </h2>

                            <p class="text-sm sm:text-base text-blue-100/80 mt-2">
                                Accede al sistema para continuar
                            </p>

                        </div>


                        <!-- MENSAJES -->
                        <x-auth-session-status
                            class="mb-4 text-center text-sm text-red-400"
                            :status="session('status')"
                        />

                        <x-passkey-verify />


                        <!-- FORMULARIO -->
                        <form
                            method="POST"
                            action="{{ route('login.store') }}"
                            class="space-y-5"
                        >

                            @csrf


                            <!-- USUARIO -->
                            <div class="relative">

                                <flux:input
                                    name="email"
                                    :label="__('Correo electrónico')"
                                    :value="old('email')"
                                    type="email"
                                    required
                                    autofocus
                                    autocomplete="email"
                                    placeholder="Usuario"
                                    class="w-full"
                                />

                            </div>


                            <!-- CONTRASEÑA -->
                            <div class="relative">

                                <flux:input
                                    name="password"
                                    :label="__('Contraseña')"
                                    type="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Contraseña"
                                    viewable
                                    class="w-full"
                                />

                            </div>


                            <!-- RECORDAR Y RECUPERAR -->
                            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">

                                <flux:checkbox
                                    name="remember"
                                    :label="__('Recordar sesión')"
                                    :checked="old('remember')"
                                />

                                @if (Route::has('password.request'))

                                    <flux:link
                                        class="text-sm font-medium text-cyan-400 hover:text-cyan-300 transition-colors"
                                        :href="route('password.request')"
                                        wire:navigate
                                    >
                                        ¿Olvidaste tu contraseña?
                                    </flux:link>

                                @endif

                            </div>


                            <!-- BOTON INGRESAR -->
                            <div class="pt-2">

                                <button
                                    type="submit"
                                    data-test="login-button"
                                    class="group w-full py-3.5 px-5 rounded-xl
                                    bg-gradient-to-r from-[#078cf0] to-[#0865ed]
                                    hover:from-[#16a5ff] hover:to-[#087df5]
                                    text-white font-bold text-lg
                                    shadow-[0_5px_20px_rgba(0,119,255,0.25)]
                                    hover:shadow-[0_5px_25px_rgba(0,119,255,0.45)]
                                    transition-all duration-300
                                    flex items-center justify-center gap-3
                                    active:scale-[0.98] cursor-pointer"
                                >

                                    <!-- Icono -->
                                    <svg
                                        class="w-6 h-6 group-hover:translate-x-1 transition-transform"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5m5 5H3"
                                        />
                                    </svg>

                                    <span>Ingresar</span>

                                </button>

                            </div>

                        </form>


                        <!-- SEPARADOR -->
                        <div class="flex items-center gap-4 my-6">

                            <div class="flex-1 h-px bg-gradient-to-r from-transparent via-blue-400/30 to-transparent"></div>

                            <span class="text-blue-200 text-sm">o</span>

                            <div class="flex-1 h-px bg-gradient-to-r from-transparent via-blue-400/30 to-transparent"></div>

                        </div>


                        <!-- SEGURIDAD -->
                        <div class="flex items-center justify-center gap-3">

                            <svg
                                class="w-6 h-6 text-emerald-400 shrink-0"
                                fill="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path d="M12 2 3 6v6c0 5.5 3.8 9.7 9 11 5.2-1.3 9-5.5 9-11V6l-9-4zm-1.1 13.8-3.2-3.2 1.4-1.4 1.8 1.8 4.2-4.2 1.4 1.4-5.6 5.6z"/>
                            </svg>

                            <span class="text-sm text-blue-100/80">
                                Sistema Seguro y Confiable
                            </span>

                        </div>

                    </div>

                </div>

            </section>

        </main>


        <!-- ===================================== -->
        <!-- PIE DE PAGINA INSTITUCIONAL -->
        <!-- ===================================== -->

        <footer class="relative z-20 bg-[#101b30] border-t border-blue-400/20 px-5 sm:px-10 py-4">

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">

                <!-- Institución -->
                <div class="flex items-center gap-4">

                    <svg
                        class="w-10 h-10 text-blue-200"
                        fill="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path d="M12 2 9 5H4v17h16V5h-5l-3-3zm-1 5h2v3h3v2h-3v3h-2v-3H8v-2h3V7zM7 17h2v3H7zm4 0h2v3h-2zm4 0h2v3h-2z"/>
                    </svg>

                    <div class="flex flex-wrap items-center gap-3 text-sm text-blue-100/80">

                        <span class="font-semibold text-white">
                            Sistema Clínico
                        </span>

                        <span class="hidden sm:block text-blue-400/50">|</span>

                        <span>
                            Hospital y Centro Médico
                        </span>

                    </div>

                </div>


                <!-- Ubicación -->
                <div class="flex items-center gap-3 text-sm text-blue-100/80">

                    <svg
                        class="w-5 h-5 text-blue-300"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2z"
                        />
                    </svg>

                    <span>
                        Santa Cruz de la Sierra - Bolivia
                    </span>

                    <span class="text-xl">🇧🇴</span>

                </div>

            </div>

        </footer>

    </div>

    @fluxScripts

</body>
</html>
