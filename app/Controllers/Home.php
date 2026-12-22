<?php

namespace App\Controllers;

use App\Models\EstadisticasModel;

class Home extends BaseController
{
    public function index(): string
    {
        // El landing es un documento autocontenido (HTML/CSS/JS propios).
        // Se renderiza solo, sin layouts/index: ese layout carga el diseño
        // anterior (styles.css con .hero propio + main.js) y descuadra el hero.
        // Las estadísticas se leen de MySQL en cada carga (datos reales).
        $estadisticas = (new EstadisticasModel())->resumen();

        return view('home/index', ['estadisticas' => $estadisticas]);
    }
}