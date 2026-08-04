<?php

test('la página de inicio muestra la bienvenida y sus accesos principales', function () {
    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('<title>Inicio</title>', false)
        ->assertSee('Traduce y mejora tus textos en segundos')
        ->assertSee('href="'.route('login').'"', false)
        ->assertSee('href="'.route('register').'"', false)
        ->assertSee('bg-indigo-50 font-semibold text-indigo-700', false);
});
