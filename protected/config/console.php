<?php
Yii::setPathOfAlias('ytk', dirname(__FILE__).'/../extensions/vendor/aspott/ytk');
require_once './protected/extensions/vendor/autoload.php';

// This is the configuration for yiic console application.
// Any writable CConsoleApplication properties can be configured here.
return array(
	'basePath' => dirname(__FILE__).DIRECTORY_SEPARATOR.'..',
	'name' => 'ProGrid Command Line Tools',

	// preloading 'log' component
	'preload' => array('log'),

	// autoloading model and component classes
	'import' => array(
		'application.models.*',
		'application.components.*',
		'application.components.Helpers.*',
		'application.services.*',
		'ytk.*',
		'application.extensions.az.*',
	),

	// application components
	'components' => array(
		'ytk' => array(
			'class' => 'ytk.ytk',
		),

		// database settings are configured in database.php
		'db' => require(dirname(__FILE__).'/database.php'),
		'dbgpr' => require(dirname(__FILE__).'/database_gpr.php'),

		'log' => array(
			'class' => 'CLogRouter',
			'routes' => array(
				array(
					'class' => 'CFileLogRoute',
					'levels' => 'error, warning, info',
					'logFile' => 'console.log',			// we use a separate log for console applications
				),
			),
		),
	),
	'params' => array(
		// this is used in contact page
		'adminEmail' => 'progrid@gea.com',
		'versionString' => '2.6.3.'.file_get_contents(dirname(__FILE__).'/build'),
		'azure' => require(dirname(__FILE__).'/cloud.php'),
	),
);
