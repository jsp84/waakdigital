<?php

use Illuminate\Support\Facades\Route;

// 1. EL PANEL DE ADS (El más específico)
// Este debe ir primero para que Laravel no lo confunda con un dominio de cliente
Route::domain('ads.waakdigital.test')->group(function () {
    Route::get('/', function () {
        return "Master Panel: Aquí es donde gestionaremos los 17 hoteles.";
    });
});

// 2. LA LANDING (Tu web comercial)
Route::domain('waakdigital.test')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    });
});

// 3. LOS CLIENTES (El comodín)
// Este captura todo lo demás, como ads.hotelluganobarcelona.test
Route::domain('{domain}')
    ->where(['domain' => '.*']) // Esto permite que el dominio contenga puntos
    ->group(function () {
        Route::get('/', function ($domain) {
            return "Portal del Cliente: " . $domain;
        });
    });
