<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'InvoiceController::details');

$routes->get('details', 'InvoiceController::details');
$routes->post('details-store', 'InvoiceController::detailsstore');

$routes->get('preview', 'InvoiceController::preview');
$routes->get('preview/(:num)', 'InvoiceController::preview/$1');

$routes->get('history', 'Invoicecontroller::history');

$routes->post('history/delete/(:num)', 'InvoiceController::delete/$1');

$routes->get('invoice/download/(:num)', 'InvoiceController::download/$1');
