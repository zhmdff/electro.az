<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

$route['default_controller'] = 'UserController';

$route['home']  = 'UserController/index';
$route['blank'] = 'UserController/blank';
$route['checkout'] = 'UserController/checkout';
$route['product/(:any)'] = 'UserController/product/$1';
$route['store/(:any)'] = 'UserController/store/$1';


$route['login'] = 'AdminController/index';
$route['dashboard'] = 'AdminController/dashboard';
$route['empty'] = 'AdminController/empty';


$route['laptop_list']           = 'AdminController/laptop_list';
$route['laptop_add']            = 'AdminController/laptop_add';
$route['laptop_add_act']        = 'AdminController/laptop_add_act';
$route['laptop_edit/(:any)']    = 'AdminController/laptop_edit/$1';
$route['laptop_edit_act/(:any)'] = 'AdminController/laptop_edit_act/$1';
$route['laptop_view/(:any)']    = 'AdminController/laptop_view/$1';
$route['laptop_delete/(:any)']  = 'AdminController/laptop_delete/$1';


$route['phone_list']            = 'AdminController/phone_list';
$route['phone_add']             = 'AdminController/phone_add';
$route['phone_add_act']         = 'AdminController/phone_add_act';
$route['phone_edit/(:any)']     = 'AdminController/phone_edit/$1';
$route['phone_edit_act/(:any)'] = 'AdminController/phone_edit_act/$1';
$route['phone_view/(:any)']     = 'AdminController/phone_view/$1';
$route['phone_delete/(:any)']   = 'AdminController/phone_delete/$1';


$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
