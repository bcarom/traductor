<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('titulo', 'Traductor con IA')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-900">
    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex w-full max-w-5xl flex-col gap-4 px-6 py-4 sm:flex-row sm:items-center sm:justify-between"
            aria-label="Navegación principal">
            <a href="{{ route('home') }}" class="text-lg font-bold text-slate-900">
                Traductor con IA
            </a>

            <div class="flex flex-wrap items-center gap-2 sm:gap-4">
                <a
                    href="{{ route('home') }}"
                    @class([
                        'rounded-lg px-3 py-2 text-sm transition hover:bg-indigo-50 hover:text-indigo-700',
                        'bg-indigo-50 font-semibold text-indigo-700' => request()->routeIs('home'),
                        'font-medium text-slate-600' => ! request()->routeIs('home'),
                    ])
                >
                    Inicio
                </a>

                <a
                    href="{{ route('contacto') }}"
                    @class([
                        'rounded-lg px-3 py-2 text-sm transition hover:bg-indigo-50 hover:text-indigo-700',
                        'bg-indigo-50 font-semibold text-indigo-700' => request()->routeIs('contacto'),
                        'font-medium text-slate-600' => ! request()->routeIs('contacto'),
                    ])
                >
                    Contacto
                </a>

                <a
                    href="{{ route('register') }}"
                    @class([
                        'rounded-lg px-3 py-2 text-sm transition hover:bg-indigo-50 hover:text-indigo-700',
                        'bg-indigo-50 font-semibold text-indigo-700' => request()->routeIs('register'),
                        'font-medium text-slate-600' => ! request()->routeIs('register'),
                    ])
                >
                    Crear cuenta
                </a>

                <a
                    href="{{ route('login') }}"
                    @class([
                        'rounded-lg px-3 py-2 text-sm transition hover:bg-indigo-50 hover:text-indigo-700',
                        'bg-indigo-50 font-semibold text-indigo-700' => request()->routeIs('login'),
                        'font-medium text-slate-600' => ! request()->routeIs('login'),
                    ])
                >
                    Iniciar sesión
                </a>

                <a
                    href="{{ route('traductor') }}"
                    @class([
                        'rounded-lg px-3 py-2 text-sm transition hover:bg-indigo-50 hover:text-indigo-700',
                        'bg-indigo-50 font-semibold text-indigo-700' => request()->routeIs('traductor', 'traducir'),
                        'font-medium text-slate-600' => ! request()->routeIs('traductor', 'traducir'),
                    ])
                >
                    Traductor
                </a>
            </div>
        </nav>
    </header>

    <main class="mx-auto flex w-full max-w-5xl flex-1 px-6 py-10">
        @yield('contenido')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto w-full max-w-5xl px-6 py-6 text-sm text-slate-500">
            Traductor con IA
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
