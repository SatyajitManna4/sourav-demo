<?php

<<<<<<< HEAD
use App\Controllers\EmployeeController;
=======
>>>>>>> d03ae9d05bfa2682e53a3ccc212146b995c9afb9
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
// $routes->get('data','Home::prac');
$routes->get('employee','EmployeeController::data');
<<<<<<< HEAD
$routes->get('employee-add','EmployeeController::create');
$routes->post('employee-store','EmployeeController::store');
$routes->put('employee-edit','EmployeeController::edit');

=======
>>>>>>> d03ae9d05bfa2682e53a3ccc212146b995c9afb9


