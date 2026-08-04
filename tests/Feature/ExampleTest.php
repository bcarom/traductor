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

test('el registro simulado continúa hacia el inicio de sesión', function () {
    $this->get(route('register'))
        ->assertSuccessful()
        ->assertSee('<title>Crear cuenta</title>', false)
        ->assertSee('<form method="GET" action="'.route('login').'"', false)
        ->assertSee('id="register-name"', false)
        ->assertSee('id="register-email"', false)
        ->assertSee('id="register-password"', false)
        ->assertSee('id="register-password-confirmation"', false)
        ->assertSee('bg-indigo-50 font-semibold text-indigo-700', false);
});

test('el login simulado continúa hacia el traductor', function () {
    $this->get(route('login'))
        ->assertSuccessful()
        ->assertSee('<title>Iniciar sesión</title>', false)
        ->assertSee('<form method="GET" action="'.route('traductor').'"', false)
        ->assertSee('id="login-email"', false)
        ->assertSee('id="login-password"', false)
        ->assertSee('bg-indigo-50 font-semibold text-indigo-700', false);
});

test('la página de contacto usa el layout y marca su enlace activo', function () {
    $this->get(route('contacto'))
        ->assertSuccessful()
        ->assertSee('<title>Contacto</title>', false)
        ->assertSee('href="'.route('contacto').'"', false)
        ->assertSee('bg-indigo-50 font-semibold text-indigo-700', false)
        ->assertSee('<footer', false)
        ->assertSee('contacto@traductor.test');
});
