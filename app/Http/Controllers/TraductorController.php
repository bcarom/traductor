<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class TraductorController extends Controller
{
    /**
     * Traduce un texto de español a inglés utilizando Ollama Cloud.
     */
    public function traducir(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'texto' => ['required', 'string', 'max:5000'],
        ], [
            'texto.required' => 'Escribe algo para traducir.',
            'texto.string' => 'El texto debe ser una cadena de caracteres.',
            'texto.max' => 'El texto no puede superar los :max caracteres.',
        ]);

        $texto = trim($validated['texto']);

        $rol = <<<'PROMPT'
Eres un traductor profesional de español a inglés.

Traduce fielmente el texto proporcionado por el usuario.
Conserva el significado, el tono y la intención originales.
Usa un inglés natural y gramaticalmente correcto.

Responde únicamente con la traducción al inglés.
No incluyas explicaciones, comentarios, comillas ni formato Markdown.
PROMPT;

        try {
            $respuesta = Http::acceptJson()
                ->asJson()
                ->withToken(config('services.ollama.key'))
                ->connectTimeout(10)
                ->timeout(90)
                ->retry(
                    times: 2,
                    sleepMilliseconds: 500,
                    throw: false
                )
                ->post(config('services.ollama.url'), [
                    'model' => config('services.ollama.model'),

                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $rol,
                        ],
                        [
                            'role' => 'user',
                            'content' => $texto,
                        ],
                    ],

                    // Laravel necesita recibir un único JSON completo.
                    'stream' => false,

                    // GPT-OSS acepta low, medium o high.
                    'think' => config('services.ollama.think', 'low'),
                ]);
        } catch (ConnectionException $exception) {
            Log::error('No fue posible conectar con Ollama Cloud', [
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'texto' => 'No fue posible conectarse con el servicio de traducción.',
                ]);
        }

        if ($respuesta->failed()) {
            Log::error('Ollama Cloud devolvió un error', [
                'status' => $respuesta->status(),
                'response' => $respuesta->json() ?? $respuesta->body(),
            ]);

            $mensaje = match ($respuesta->status()) {
                401, 403 => 'La credencial de Ollama no es válida.',
                404 => 'El modelo solicitado no está disponible.',
                429 => 'Se alcanzó el límite de solicitudes. Intenta nuevamente más tarde.',
                default => 'No se pudo realizar la traducción. Intenta nuevamente.',
            };

            return back()
                ->withInput()
                ->withErrors([
                    'texto' => $mensaje,
                ]);
        }

        /*
         * La API nativa de Ollama responde:
         *
         * {
         *     "message": {
         *         "role": "assistant",
         *         "content": "Translated text"
         *     }
         * }
         */
        $traduccion = trim(
            (string) $respuesta->json('message.content')
        );

        if ($traduccion === '') {
            Log::warning('Ollama Cloud respondió sin traducción', [
                'model' => config('services.ollama.model'),
                'response' => $respuesta->json(),
            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'texto' => 'El servicio respondió sin una traducción.',
                ]);
        }

        return view('traductor', [
            'texto' => $texto,
            'traduccion' => $traduccion,
        ]);
    }
}