<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function comoFunciona(): string
    {
        return $this->content('sections/como_funciona', [
            'page_title'       => 'Cómo funciona — MUVIA',
            'page_description' => 'Descubre los tres pasos para pedir tu moto Torito con MUVIA en Ayaviri.',
            'active_nav'       => 'como-funciona',
        ]);
    }

    public function preguntasFrecuentes(): string
    {
        return $this->content('sections/preguntas_frecuentes', [
            'page_title'       => 'Preguntas frecuentes — MUVIA',
            'page_description' => 'Resolvemos las dudas sobre MUVIA: solicitudes, precios, pagos y registro como conductor.',
            'active_nav'       => 'preguntas-frecuentes',
        ]);
    }

    public function descargar(): string
    {
        return $this->content('sections/descargar', [
            'page_title'       => 'Descargar — MUVIA',
            'page_description' => 'Descarga directa de MUVIA para Android en Ayaviri, Puno.',
            'active_nav'       => 'descargar',
        ]);
    }

    public function terminos(): string
    {
        return $this->content('sections/terminos', [
            'page_title'       => 'Muvia - Términos y Condiciones',
            'page_description' => 'Términos y condiciones de uso de MUVIA, aplicación de movilidad local en Ayaviri.',
            'active_nav'       => '',
        ]);
    }
}