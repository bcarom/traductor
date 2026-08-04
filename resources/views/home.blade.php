@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <section class="grid w-full items-center gap-10 lg:grid-cols-2">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">
                Traducción asistida por inteligencia artesanal
            </p>

            <h1 class="mt-4 text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">
                Traduce y mejora tus textos en segundos (dependiendo de la api)
            </h1>

            <p class="mt-5 max-w-xl text-lg leading-8 text-slate-600">
                Crea una cuenta o inicia sesión para comenzar a traducir, mejorar tu escritura
                e inclusive, adaptar contenido profesional para LinkedIn.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a
                    href="{{ route('login') }}"
                    class="rounded-xl bg-indigo-600 px-5 py-3 text-center font-semibold text-white transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                >
                    Iniciar sesión
                </a>

                <a
                    href="{{ route('register') }}"
                    class="rounded-xl border border-slate-300 bg-white px-5 py-3 text-center font-semibold text-slate-700 transition hover:border-indigo-300 hover:text-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                >
                    Crear cuenta
                </a>
            </div>
        </div>

        <div class="rounded-3xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
            <div class="flex flex-col gap-6">
                <div>
                    <p class="text-sm font-semibold text-indigo-600">01</p>
                    <h2 class="mt-1 text-lg font-semibold text-slate-900">Escribe tu texto</h2>
                    <p class="mt-1 text-slate-600">Ingresa hasta 5000 caracteres en español.</p>
                </div>

                <div>
                    <p class="text-sm font-semibold text-indigo-600">02</p>
                    <h2 class="mt-1 text-lg font-semibold text-slate-900">Elige el resultado</h2>
                    <p class="mt-1 text-slate-600">Traduce, mejora la redacción o prepara una publicación.</p>
                </div>

                <div>
                    <p class="text-sm font-semibold text-indigo-600">03</p>
                    <h2 class="mt-1 text-lg font-semibold text-slate-900">Obtén una versión lista</h2>
                    <p class="mt-1 text-slate-600">Recibe una respuesta clara sin cambiar tu intención original.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
