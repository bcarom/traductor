<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

it('muestra el selector de idioma conectado con el botón', function () {
    $this->get('/traductor')
        ->assertSuccessful()
        ->assertSee('<title>Traductor</title>', false)
        ->assertSee('aria-label="Navegación principal"', false)
        ->assertSee('<footer', false)
        ->assertSee('bg-indigo-50 font-semibold text-indigo-700', false)
        ->assertSee('action="'.route('traducir').'"', false)
        ->assertSee('list="languages"', false)
        ->assertSee('maxlength="5000"', false)
        ->assertSee('id="character-counter"', false)
        ->assertSee('0 / 5000')
        ->assertSee('id="translate-button"', false)
        ->assertSee('Traducir a Inglés');
});

it('redirige al formulario cuando se abre directamente la ruta de traducción', function () {
    $this->get('/traducir')
        ->assertRedirect(route('traductor'));
});

it('traduce al idioma seleccionado', function () {
    Http::preventStrayRequests();
    Http::fake([
        '*' => Http::response([
            'message' => [
                'role' => 'assistant',
                'content' => 'Bonjour le monde',
            ],
        ]),
    ]);

    $this->post('/traducir', [
        'language' => 'Francés',
        'texto' => 'Hola mundo',
    ])
        ->assertSuccessful()
        ->assertSee('Traducir a Francés')
        ->assertSee('Bonjour le monde');

    Http::assertSent(function (Request $request): bool {
        $prompt = $request->data()['messages'][0]['content'];

        return str_contains($prompt, 'traductor profesional de español a Francés')
            && str_contains($prompt, 'Responde únicamente con la traducción al Francés');
    });
});

it('mejora la escritura sin traducir cuando se selecciona español', function () {
    Http::preventStrayRequests();
    Http::fake([
        '*' => Http::response([
            'message' => [
                'role' => 'assistant',
                'content' => 'Este es el texto mejorado.',
            ],
        ]),
    ]);

    $this->post('/traducir', [
        'language' => 'Español',
        'texto' => 'este es texto a mejorar',
    ])
        ->assertSuccessful()
        ->assertSee('Mejorar escritura')
        ->assertSee('Texto mejorado')
        ->assertSee('Este es el texto mejorado.');

    Http::assertSent(function (Request $request): bool {
        $prompt = $request->data()['messages'][0]['content'];

        return str_contains($prompt, 'experto en escritura, redacción y gramática en español')
            && str_contains($prompt, 'Conserva estrictamente su significado, tono e intención originales')
            && ! str_contains($prompt, 'traductor profesional');
    });
});

it('adapta el texto para LinkedIn sin inventar información', function () {
    Http::preventStrayRequests();
    Http::fake([
        '*' => Http::response([
            'message' => [
                'role' => 'assistant',
                'content' => 'Texto profesional adaptado para LinkedIn.',
            ],
        ]),
    ]);

    $this->post('/traducir', [
        'language' => 'LinkedIn',
        'texto' => 'Quiero compartir lo que aprendí en mi proyecto.',
    ])
        ->assertSuccessful()
        ->assertSee('Mejorar para LinkedIn')
        ->assertSee('Texto para LinkedIn')
        ->assertSee('Texto profesional adaptado para LinkedIn.');

    Http::assertSent(function (Request $request): bool {
        $prompt = $request->data()['messages'][0]['content'];

        return str_contains($prompt, 'experto en comunicación profesional y redacción de contenido para LinkedIn')
            && str_contains($prompt, 'Conserva estrictamente el significado, tono e intención originales')
            && str_contains($prompt, 'No inventes logros, cargos, experiencias, cifras, resultados ni información')
            && ! str_contains($prompt, 'traductor profesional');
    });
});

it('rechaza idiomas que no están disponibles', function () {
    $this->from('/traductor')
        ->post('/traducir', [
            'language' => 'Idioma inventado',
            'texto' => 'Hola mundo',
        ])
        ->assertRedirect('/traductor')
        ->assertSessionHasErrors('language');
});
