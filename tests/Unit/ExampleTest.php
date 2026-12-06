<?php

use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

uses(TestCase::class);

test('rechaza un correo sin arroba', function () {
    $datos = [
        'email' => 'usuarioejemplo.com',
        'password' => 'Prueba123',
    ];

    $validador = Validator::make($datos, (new LoginRequest)->rules());

    expect($validador->fails())->toBeTrue()
        ->and($validador->errors()->has('email'))->toBeTrue();
});

test('acepta un correo con formato válido', function () {
    $datos = [
        'email' => 'usuario@ejemplo.com',
        'password' => 'Prueba123',
    ];

    $validador = Validator::make($datos, (new LoginRequest)->rules());

    expect($validador->passes())->toBeTrue();
});

test('rechaza una contraseña vacía', function () {
    $datos = [
        'email' => 'usuario@ejemplo.com',
        'password' => '',
    ];

    $validador = Validator::make($datos, (new LoginRequest)->rules());

    expect($validador->fails())->toBeTrue()
        ->and($validador->errors()->has('password'))->toBeTrue();
});
