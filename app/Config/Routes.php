<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('spalten', 'Home::spalten');
$routes->get('spalten/erstellen', 'Home::spaltenErstellen');
$routes->get('index123', 'Task::index123');