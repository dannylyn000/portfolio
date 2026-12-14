<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('portfolio', 'Portfolio::index');
$routes->get('portfolio/member/(:segment)', 'Portfolio::index/$1');
$routes->get('portfolio/projects', 'Portfolio::projects');
$routes->get('portfolio/projects/(:segment)', 'Portfolio::projects/$1');
$routes->get('portfolio/contact', 'Portfolio::contact');
$routes->get('portfolio/contact/(:segment)', 'Portfolio::contact/$1');
$routes->get('portfolio/school', 'Portfolio::school');
$routes->get('portfolio/developers', 'Portfolio::developers');
$routes->get('portfolio/developers/(:segment)', 'Portfolio::developers/$1');
$routes->get('portfolio/school/(:segment)', 'Portfolio::school/$1');
$routes->post('portfolio/contact', 'Portfolio::send', ['filter' => 'csrf']);
