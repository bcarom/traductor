@extends('layouts.app')

@section('titulo', 'Contacto')

@section('contenido')
    <section class="mx-auto grid w-full max-w-3xl gap-8 lg:grid-cols-2 lg:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">
                Estamos para ayudarte
            </p>
            <h1 class="mt-2 text-4xl font-bold tracking-tight text-slate-900">
                Contacto
            </h1>
            <p class="mt-4 text-lg leading-8 text-slate-600">
                Si tienes preguntas sobre el traductor o quieres compartir una sugerencia,
                puedes escribirnos mediante nuestros canales de contacto.
            </p>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-8">
            <dl class="flex flex-col gap-6">
                <div>
                    <dt class="text-sm font-semibold text-slate-500">Correo electrónico</dt>
                    <dd class="mt-1 text-lg font-medium text-slate-900">contacto@traductor.test</dd>
                </div>

                <div>
                    <dt class="text-sm font-semibold text-slate-500">Horario de atención</dt>
                    <dd class="mt-1 text-lg font-medium text-slate-900">Lunes a viernes, 9:00 a 18:00</dd>
                </div>

                <div>
                    <dt class="text-sm font-semibold text-slate-500">Tiempo de respuesta</dt>
                    <dd class="mt-1 text-lg font-medium text-slate-900">Dentro de un día hábil</dd>
                </div>
            </dl>
        </div>
    </section>
@endsection
