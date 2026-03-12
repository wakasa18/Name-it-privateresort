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
$route['default_controller'] = 'redirecthome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
$route['resort'] = 'resort/index';
$route['resort/rooms'] = 'resort/rooms';
$route['resort/reserve'] = 'resort/reserve';
$route['resort/booked_dates'] = 'resort/booked_dates';
$route['resort/info'] = 'resort/info';
$route['resort/track'] = 'resort/track';

$route['admin'] = 'admin/login';
$route['admin/login'] = 'admin/login';
$route['admin/logout'] = 'admin/logout';
$route['admin/dashboard'] = 'admin/dashboard';

$route['admin/reservations'] = 'admin/reservations';
$route['admin/reservations/status/(:num)'] = 'admin/update_status/$1';
$route['admin/reservations/paid/(:num)'] = 'admin/mark_paid/$1';
$route['admin/reservations/verify/(:num)'] = 'admin/verify/$1';

$route['resort/payment/(:any)'] = 'resort/payment/$1';
$route['resort/upload_payment'] = 'resort/upload_payment';

$route['resort/track_status_json'] = 'resort/track_status_json';

$route['admin/stats_json'] = 'admin/stats_json';
$route['admin/reservations_json'] = 'admin/reservations_json';

$route['admin/calendar'] = 'admin/calendar';
$route['admin/calendar_json'] = 'admin/calendar_json';

$route['admin/blocked_dates_json'] = 'admin/blocked_dates_json';
$route['admin/create_blocked_event'] = 'admin/create_blocked_event';
$route['admin/move_blocked_event'] = 'admin/move_blocked_event';
$route['admin/delete_blocked_event/(:num)'] = 'admin/delete_blocked_event/$1';

$route['admin/create_blocked_event_ajax'] = 'admin/create_blocked_event_ajax';