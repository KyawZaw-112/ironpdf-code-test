<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| IronPDF for C++ — Route Configuration
|--------------------------------------------------------------------------
*/

$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Main landing page
$route['home']      = 'home/index';

// Email signup AJAX endpoint
$route['signup']    = 'home/signup';
$route['signup/']   = 'home/signup';
