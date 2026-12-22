<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('como-funciona', 'Pages::comoFunciona');
$routes->get('preguntas-frecuentes', 'Pages::preguntasFrecuentes');
$routes->get('descargar', 'Pages::descargar');
$routes->get('terminos', 'Pages::terminos');
