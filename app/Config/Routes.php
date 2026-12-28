<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('tournaments', 'Home::tournaments');
$routes->get('tournaments/(:num)', 'Home::show/$1');

$routes->match(['get', 'post'], 'login', 'Auth::login');
$routes->match(['get', 'post'], 'register', 'Auth::register');
$routes->get('logout', 'Auth::logout');
$routes->match(['get', 'post'], 'adminz/login', 'Auth::adminLogin');
$routes->get('adminz/logout', 'Auth::logout');
$routes->get('profiles/(:num)', 'Member\Profile::view/$1', ['filter' => 'auth:admin,staff,team_manager,manager_level_2,coach,amateur_athlete,pro_athlete']);

$routes->get('api/game-players/(:num)', 'Admin\Tournaments::getGamePlayers/$1', ['filter' => 'auth:admin,staff']);

$routes->group('adminz', ['filter' => 'auth:admin,staff'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('reports', 'Admin\Reports::index');
    $routes->resource('tournaments', ['controller' => 'Admin\Tournaments']);
    $routes->resource('teams', ['controller' => 'Admin\Teams']);
    $routes->resource('people', ['controller' => 'Admin\People']);
    $routes->resource('registrations', ['controller' => 'Admin\Registrations']);
    $routes->post('schedules/generate-bracket', 'Admin\Schedules::generateBracket');
    $routes->get('schedules/bracket/(:num)', 'Admin\Schedules::bracket/$1');
    $routes->resource('schedules', ['controller' => 'Admin\Schedules']);
    $routes->get('references', 'Admin\References::index');
    $routes->get('references/(:segment)', 'Admin\References::index/$1');
    $routes->post('references/(:segment)/store', 'Admin\References::store/$1');
    $routes->post('references/(:segment)/update/(:num)', 'Admin\References::update/$1/$2');
    $routes->post('references/(:segment)/delete/(:num)', 'Admin\References::delete/$1/$2');
});

$routes->group('member', ['filter' => 'auth:team_manager,manager_level_2,coach,amateur_athlete,pro_athlete'], static function ($routes) {
    $routes->get('/', 'Member\Dashboard::index');
    $routes->match(['get', 'post'], 'profile', 'Member\Profile::index');
    $routes->get('profile/(:num)', 'Member\Profile::view/$1');
    $routes->match(['get', 'post'], 'team', 'Member\Team::index');
    $routes->post('team/add-member', 'Member\Team::addMember', ['filter' => 'auth:team_manager']);
    $routes->post('team/remove-member/(:num)', 'Member\Team::removeMember/$1', ['filter' => 'auth:team_manager']);
    $routes->get('tournaments', 'Member\Tournament::index');
    $routes->get('tournaments/register/(:num)', 'Member\Tournament::registerForm/$1', ['filter' => 'auth:team_manager,manager_level_2']);
    $routes->post('tournaments/register/(:num)', 'Member\Tournament::register/$1', ['filter' => 'auth:team_manager,manager_level_2']);
    $routes->get('tournaments/(:num)', 'Member\Tournament::show/$1');
    $routes->post('tournaments/cancel/(:num)', 'Member\Tournament::cancel/$1', ['filter' => 'auth:team_manager,manager_level_2']);
    $routes->get('reports', 'Member\Reports::index');
});
