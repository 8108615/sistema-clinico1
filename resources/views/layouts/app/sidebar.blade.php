<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Platform')" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        Dashboard
                    </flux:sidebar.item>

                    @can('Ver ajustes')
                    <flux:navlist.item icon="cog-6-tooth" :href="route('admin.ajustes.index')"
                        :current="request()->routeIs('admin.ajustes.index')" wire:navigate>{{ __('Ajustes') }}
                    </flux:navlist.item>
                    @endcan

                    @can('Ver listado de roles')
                    <flux:navlist.item icon="shield-check" :href="route('admin.roles.index')"
                        :current="request()->routeIs('admin.roles.index')" wire:navigate>Roles
                    </flux:navlist.item>
                    @endcan

                    @can('Ver listado de usuarios')
                    <flux:navlist.item icon="users" :href="route('admin.usuarios.index')"
                        :current="request()->routeIs('admin.usuarios.index')" wire:navigate>Usuarios
                    </flux:navlist.item>
                    @endcan

                    @can('Ver listado de pacientes')
                    <flux:navlist.item icon="user-group" :href="route('admin.pacientes.index')"
                        :current="request()->routeIs('admin.pacientes.index')" wire:navigate>Pacientes
                    </flux:navlist.item>
                    @endcan

                    @can('Ver listado de consultorios')
                    <flux:navlist.item icon="building-office-2" :href="route('admin.consultorios.index')"
                        :current="request()->routeIs('admin.consultorios.index')" wire:navigate>Consultorios
                    </flux:navlist.item>
                    @endcan

                    {{-- Grupo Atención Clínica --}}
                    @canany(['Ver listado de consultas', 'Ver listado de historias clinicas', 'Ver listado de recetas'])
                    <flux:navlist.group heading="Atención Clínica" expandable :expanded="request()->routeIs('admin.consultas.*', 'admin.historias_clinicas.*', 'admin.recetas.*')">

                        @can('Ver listado de consultas')
                        <flux:navlist.item icon="clipboard-document-list"
                                            href="{{ route('admin.consultas.index') }}"
                                            :current="request()->routeIs('admin.consultas.*')"
                                            wire:navigate>
                            Consultas
                        </flux:navlist.item>
                        @endcan

                        @can('Ver listado de historias clinicas')
                        <flux:navlist.item icon="document-text"
                            href="{{ route('admin.historias_clinicas.index') }}"
                                            :current="request()->routeIs('admin.historias_clinicas.*')"
                                            wire:navigate>
                            Historias Clínicas
                        </flux:navlist.item>
                        @endcan

                        @can('Ver listado de recetas')
                        <flux:navlist.item icon="receipt-percent"
                                    href="{{ route('admin.recetas.index') }}"
                                    :current="request()->routeIs('admin.recetas.*')"
                                    wire:navigate>
                            Recetas Médicas
                        </flux:navlist.item>
                        @endcan

                    </flux:navlist.group>
                    @endcanany

                    @can('Ver listado de cajas')
                    <flux:navlist.item icon="banknotes" :href="route('admin.cajas.index')"
                        :current="request()->routeIs('admin.cajas*')" wire:navigate>Cajas
                    </flux:navlist.item>
                    @endcan
                </flux:sidebar.group>

                @canany(['Ver listado de laboratorios', 'Ver listado de ordenes de laboratorio', 'Ver listado de resultados de laboratorio'])
                <flux:navlist.group heading="Laboratorios" expandable :expanded="request()->routeIs('admin.laboratorios.*', 'admin.orden_laboratorios.*', 'admin.resultados_laboratorios.*')">
                    @can('Ver listado de laboratorios')
                    <flux:navlist.item icon="beaker" href="{{ route('admin.laboratorios.index') }}" :current="request()->routeIs('admin.laboratorios.*')" wire:navigate>
                        Listado de Laboratorio
                    </flux:navlist.item>
                    @endcan

                    @can('Ver listado de ordenes de laboratorio')
                    <flux:navlist.item icon="clipboard-document-list" href="{{ route('admin.orden_laboratorios.index') }}" :current="request()->routeIs('admin.orden_laboratorios.*')" wire:navigate>
                        Realizar Laboratorio
                    </flux:navlist.item>
                    @endcan

                    @can('Ver listado de resultados de laboratorio')
                    <flux:navlist.item icon="document-check" href="{{ route('admin.resultados_laboratorios.index') }}" :current="request()->routeIs('admin.resultados_laboratorios.*')" wire:navigate>
                        Resultados de Laboratorios
                    </flux:navlist.item>
                    @endcan
                </flux:navlist.group>
                @endcanany

                @canany(['Ver listado de categorias', 'Ver listado de insumos'])
                <flux:navlist.group heading="Inventario" expandable :expanded="request()->routeIs('admin.categorias.*', 'admin.insumos.*')">
                    @can('Ver listado de categorias')
                    <flux:navlist.item icon="folder" href="{{ route('admin.categorias.index') }}" :current="request()->routeIs('admin.categorias.*')" wire:navigate>
                        Categorias
                    </flux:navlist.item>
                    @endcan

                    @can('Ver listado de insumos')
                    <flux:navlist.item icon="cube" href="{{ route('admin.insumos.index') }}" :current="request()->routeIs('admin.insumos.*')" wire:navigate>
                        Insumos
                    </flux:navlist.item>
                    @endcan
                </flux:navlist.group>
                @endcanany

            </flux:sidebar.nav>

            <flux:spacer />

            {{-- Menú inferior de usuario para Escritorio con Mi Perfil integrado --}}
            <div class="hidden lg:block px-2 mb-2">
                <flux:dropdown position="top" align="start" class="w-full">
                    <flux:profile
                        :name="auth()->user()->name"
                        :initials="auth()->user()->initials()"
                        :avatar="auth()->user()->foto_perfil ? asset('storage/' . auth()->user()->foto_perfil) : null"
                        icon-trailing="chevron-up"
                        class="w-full hover:bg-zinc-200 dark:hover:bg-zinc-800 p-2 rounded-lg transition cursor-pointer"
                    />

                    <flux:menu class="w-60">
                        <flux:menu.radio.group>
                            <div class="p-0 text-sm font-normal">
                                <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                    <flux:avatar
                                        :name="auth()->user()->name"
                                        :initials="auth()->user()->initials()"
                                        :src="auth()->user()->foto_perfil ? asset('storage/' . auth()->user()->foto_perfil) : null"
                                    />

                                    <div class="grid flex-1 text-start text-sm leading-tight">
                                        <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                        <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                    </div>
                                </div>
                            </div>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <flux:menu.radio.group>
                            <flux:menu.item :href="route('admin.perfil.index')" icon="user-circle" wire:navigate>
                                {{ __('Mi Perfil') }}
                            </flux:menu.item>

                            <flux:menu.item :href="route('admin.ajustes.index')" icon="cog" wire:navigate>
                                {{ __('Ajustes') }}
                            </flux:menu.item>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item
                                as="button"
                                type="submit"
                                icon="arrow-right-start-on-rectangle"
                                class="w-full cursor-pointer text-red-600 dark:text-red-400"
                                data-test="logout-button"
                            >
                                {{ __('Cerrar sesión') }}
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </div>
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    :avatar="auth()->user()->foto_perfil ? asset('storage/' . auth()->user()->foto_perfil) : null"
                    icon-trailing="chevron-down"
                />

                <flux:menu class="w-60">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                    :src="auth()->user()->foto_perfil ? asset('storage/' . auth()->user()->foto_perfil) : null"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('admin.perfil.index')" icon="user-circle" wire:navigate>
                            {{ __('Mi Perfil') }}
                        </flux:menu.item>

                        <flux:menu.item :href="route('admin.ajustes.index')" icon="cog" wire:navigate>
                            {{ __('Ajustes') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer text-red-600 dark:text-red-400"
                            data-test="logout-button"
                        >
                            {{ __('Cerrar sesión') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
