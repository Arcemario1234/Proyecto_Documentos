<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
        @livewireStyles
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                @if(auth()->check() && auth()->user()->role === 'user')
                <flux:sidebar.group :heading="__('Plataforma')" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Inicio') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="book-open" :href="route('catalogo')" :current="request()->routeIs('catalogo')" wire:navigate>
                        {{ __('Catálogo de documentos') }}
                    </flux:sidebar.item>
                
                    <flux:sidebar.item icon="document-duplicate" :href="route('mis-documentos')" :current="request()->routeIs('mis-documentos')" wire:navigate>
                        {{ __('Mis documentos') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
    
                <flux:sidebar.group :heading="__('Finanzas')" class="grid mt-4">
                    <flux:sidebar.item icon="credit-card" :href="route('pagos.historial')" :current="request()->routeIs('pagos.historial')" wire:navigate>
                        {{ __('Historial de pagos') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
                @endif

                @if(auth()->check() && auth()->user()->role === 'admin')
                <flux:sidebar.group :heading="__('Administración')" class="grid mt-4">
                    <flux:sidebar.item icon="cog-6-tooth" :href="route('admin.dashboard')" :current="request()->routeIs('admin.*')" wire:navigate>
                        {{ __('Panel Administrador') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="users" :href="route('admin.users')" :current="request()->routeIs('admin.users')" wire:navigate>
                        {{ __('Gestión de Usuarios') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="document-check" :href="route('admin.payments')" :current="request()->routeIs('admin.payments')" wire:navigate>
                        {{ __('Verificar Pagos') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="lock-open" :href="route('admin.access')" :current="request()->routeIs('admin.access')" wire:navigate>
                        {{ __('Gestión de Accesos') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="document-plus" :href="route('admin.documents')" :current="request()->routeIs('admin.documents')" wire:navigate>
                        {{ __('Cargar Documento') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="user-plus" :href="route('admin.create-admin')" :current="request()->routeIs('admin.create-admin')" wire:navigate>
                        {{ __('Crear Admin') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
                @endif
            </flux:sidebar.nav>

            <flux:spacer />

            @if(auth()->check())
            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
            @endif
        </flux:sidebar>


        <!-- Mobile User Menu -->
        @if(auth()->check())
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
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
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Configuración') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Cerrar Sesión') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>
        @endif
        {{ $slot }}
        @fluxScripts
        @livewireScripts
    </body>
</html>