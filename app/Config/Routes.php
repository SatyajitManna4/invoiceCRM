<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('details', 'InvoiceController::details');
$routes->get('details-store', 'InvoiceController::detailsstore');

$routes->get('preview', 'InvoiceController::preview');
