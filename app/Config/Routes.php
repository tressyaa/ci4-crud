<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('students', 'StudentController::index');
$routes->post('students/store', 'StudentController::store');
$routes->get('students/edit/(:num)', 'StudentController::edit/$1');
$routes->post('students/update/(:num)', 'StudentController::update/$1'); // Add this!
$routes->get('students/delete/(:num)', 'StudentController::delete/$1');
$routes->get('api/students', 'Api\StudentApi::index');