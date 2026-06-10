<?php
return array(
	'_root_'  => 'tasks/index',    // The default route
	'_404_'   => 'welcome/404',    // The main 404 route

	'login' => 'auth/login',
	'register' => 'auth/register',
	'logout' => 'auth/logout',
	'tasks' => 'tasks/index',
	'tasks/date' => 'tasks/date',
	'tasks/create' => 'tasks/create',
	'tasks/update/(:num)' => 'tasks/update/$1',
	'tasks/toggle/(:num)' => 'tasks/toggle/$1',
	'tasks/delete/(:num)' => 'tasks/delete/$1',

	'hello(/:name)?' => array('welcome/hello', 'name' => 'hello'),
);
