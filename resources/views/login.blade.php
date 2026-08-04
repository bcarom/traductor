@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <section class="mx-auto w-full max-w-md">
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-8">
            <div class="text-center">
                <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">
                    Te damos la bienvenida
                </p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                    Iniciar sesión
                </h1>
                <p class="mt-2 text-slate-600">
                    Ingresa tus datos para continuar al traductor.
                </p>
            </div>

            <form method="GET" action="{{ route('traductor') }}" class="mt-8 flex flex-col gap-5">
                <div>
                    <label for="login-email" class="block text-sm font-medium text-slate-700">
                        Correo electrónico
                    </label>
                    <input
                        id="login-email"
                        type="email"
                        autocomplete="email"
                        required
                        placeholder="nombre@ejemplo.com"
                        class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                    >
                </div>

                <div>
                    <label for="login-password" class="block text-sm font-medium text-slate-700">
                        Contraseña
                    </label>
                    <input
                        id="login-password"
                        type="password"
                        autocomplete="current-password"
                        required
                        placeholder="Tu contraseña"
                        class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                    >
                </div>

                <button
                    type="submit"
                    class="rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                >
                    Iniciar sesión
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                ¿Todavía no tienes una cuenta?
                <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">
                    Créala aquí
                </a>
            </p>
        </div>
    </section>
@endsection
