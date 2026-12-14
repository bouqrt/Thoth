<?php
session_start();

require_once '../app/core/Router.php';
require_once '../app/controllers/StudentController.php';


define('BASE_PATH', preg_match('~^/thoth/public(?:/|$)~', $_SERVER['REQUEST_URI']) ? '/thoth/public' : '');

$router = new Router();

// Routes
$router->get('/', 'StudentController@home');
$router->get('/login', 'StudentController@login');
$router->get('/register', 'StudentController@register');
$router->get('/student/dashboard', 'StudentController@dashboard');
$router->get('/logout', 'StudentController@logout');

$router->post('/login', 'StudentController@login');
$router->post('/register', 'StudentController@register');

$router->dispatch();
