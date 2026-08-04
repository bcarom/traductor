@extends('layouts.app')

@section('titulo', 'Traductor')

@section('contenido')
    <section class="mx-auto w-full max-w-xl">
        <h1 class="text-center text-3xl font-bold text-slate-900">Traductor con IA</h1>

        <form
            method="POST"
            action="{{ route('traducir') }}"
            class="mt-5 flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200"
        >
            @csrf

            <div>
                <label for="language" class="block text-sm font-medium text-slate-700">
                    Idioma de destino
                </label>
                <input
                    id="language"
                    name="language"
                    type="text"
                    list="languages"
                    value="{{ old('language', $language ?? 'Inglés') }}"
                    placeholder="Escribe el idioma de destino..."
                    autocomplete="off"
                    spellcheck="true"
                    class="mt-2 w-full rounded-xl border border-slate-300 p-3 text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                >

                <datalist id="languages">
                    <option value="Español">
                    <option value="Inglés">
                    <option value="Francés">
                    <option value="Portugués">
                    <option value="Alemán">
                    <option value="Italiano">
                    <option value="LinkedIn">
                </datalist>

                @error('language')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="texto" class="block text-sm font-medium text-slate-700">
                    Texto en español
                </label>

                <div class="relative mt-2">
                    <textarea
                        id="texto"
                        name="texto"
                        rows="4"
                        maxlength="5000"
                        aria-describedby="character-counter"
                        placeholder="Escribe algo..."
                        class="w-full rounded-xl border border-slate-300 p-3 pb-9 text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                    >{{ old('texto', $texto ?? '') }}</textarea>

                    <span
                        id="character-counter"
                        aria-live="polite"
                        class="pointer-events-none absolute right-3 bottom-3 text-xs text-slate-500"
                    >
                        0 / 5000
                    </span>
                </div>

                @error('texto')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button
                id="translate-button"
                type="submit"
                class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 font-medium text-white transition hover:bg-indigo-700"
            >
                @if (old('language', $language ?? 'Inglés') === 'Español')
                    Mejorar escritura
                @elseif (old('language', $language ?? 'Inglés') === 'LinkedIn')
                    Mejorar para LinkedIn
                @else
                    Traducir a {{ old('language', $language ?? 'Inglés') }}
                @endif
            </button>
        </form>

        @isset($traduccion)
            <div class="mt-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    @if ($language === 'LinkedIn')
                        Texto para LinkedIn
                    @elseif ($language === 'Español')
                        Texto mejorado
                    @else
                        Traducción
                    @endif
                </p>
                <p class="mt-2 text-lg text-slate-900">{{ $traduccion }}</p>
            </div>
        @endisset
    </section>
@endsection

@push('scripts')
    <script>
        const languageInput = document.getElementById('language');
        const translateButton = document.getElementById('translate-button');
        const textInput = document.getElementById('texto');
        const characterCounter = document.getElementById('character-counter');

        function updateTranslateButton() {
            const language = languageInput.value.trim();

            if (language === 'Español') {
                translateButton.textContent = 'Mejorar escritura';

                return;
            }

            if (language === 'LinkedIn') {
                translateButton.textContent = 'Mejorar para LinkedIn';

                return;
            }

            translateButton.textContent = language ? `Traducir a ${language}` : 'Traducir';
        }

        function updateCharacterCounter() {
            characterCounter.textContent = `${textInput.value.length} / ${textInput.maxLength}`;
        }

        languageInput.addEventListener('input', updateTranslateButton);
        languageInput.addEventListener('change', updateTranslateButton);
        textInput.addEventListener('input', updateCharacterCounter);

        updateCharacterCounter();
    </script>
@endpush
