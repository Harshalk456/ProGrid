<?php
// uncomment the following to define a path alias
Yii::setPathOfAlias('bootstrap', dirname(__FILE__).'/../extensions/bootstrap');
Yii::setPathOfAlias('ytk', dirname(__FILE__).'/../extensions/vendor/aspott/ytk');

require_once './protected/extensions/vendor/autoload.php';

// Slightly alter behavior of development and production system. Configure YII_ENG in the topmost file index.php
// Defining the OAUTH Credentials file for Microsoft Azure AD Login in accordance to the environment variable defined in index.php
$oauth = YII_ENV === 'dev' ? require(dirname(__FILE__) . '/oauth_dev.php') : require(dirname(__FILE__) . '/oauth_prod.php');
$loginUrl = YII_ENV === 'dev' ? ['/site/login'] : ['/site/loginWithMicrosoftAccount'];

// This is the main Web application configuration. Any writable
// CWebApplication properties can be configured here.
return array(
	'basePath' => dirname(__FILE__).DIRECTORY_SEPARATOR.'..',
	'name' => 'ProGrid',
	// we need this entry to enable the bootstrap extension
	'theme' => 'bootstrap',
	// preloading 'log' component
	'preload' => array('log'),
	// autoloading model and component classes
	'import' => array(
		'application.models.*',
		'application.components.*',
		'application.components.Helpers.*',
		'application.services.*',
		'ytk.*',
	),
	'modules' => array(
		// uncomment the following to enable the Gii tool
		'gii' => array(
			'class' => 'system.gii.GiiModule',
			'password' => 'gea',
			// If removed, Gii defaults to localhost only. Edit carefully to taste.
			'ipFilters' => array('127.0.0.1','::1'),
            'generatorPaths' => array(
                'bootstrap.gii',
			),
		),
	),
	// application components
	'components' => array(
		'user' => array(
			// enable cookie-based authentication
			'allowAutoLogin' => true,
			// send tries for login to the automatic login by default
			'loginUrl' => $loginUrl,
		),
		// the following entry is needed to use bootstrap (a yii extension)
		'bootstrap' => array(
            'class' => 'bootstrap.components.Bootstrap',
		),
		'ytk' => array(
			'class' => 'ytk.ytk',
		),
		// database settings are configured in database.php
		'db' => require(dirname(__FILE__).'/database.php'),
		'dbgpr' => require(dirname(__FILE__).'/database_gpr.php'),
		'errorHandler' => array(
			'errorAction' => 'site/error',
		),
		// additional renderer to display markdown files without specific actions in SiteController
		'viewRenderer' => array(
            'class' => 'YtkMdViewRenderer',
		),
		// load our extended custom formatter as default for all GridViews and DetailViews
		'format' => array(
			'class' => 'application.components.PmpFormatter',
		),
		'log' => array(
			'class' => 'CLogRouter',
			'routes' => array(
				array(
					'class' => 'CFileLogRoute',
					'levels' => 'error, warning',
				),
				array(
					'class' => 'CFileLogRoute',
					'levels' => 'login',
					'logFile' => 'login.log',
				),
				array(
					'class' => 'CFileLogRoute',
					'levels' => 'info',
					'categories' => 'activity.*',
					'logFile' => 'activity.log',
					'filter' => array(
						'class' => 'CLogFilter',
						'prefixUser' => true,
						'prefixSession' => false,
						'logUser' => false,
						'logVars' => [],
					),
				),				
			),
		),
	),

	// application-level parameters that can be accessed
	'params' => array(
        'oauth' => $oauth,
		// this is used in contact page
		'adminEmail' => 'progrid@gea.com',
		'versionString' => '2.6.3.'.file_get_contents(dirname(__FILE__).'/build'),
		'azure' => require(dirname(__FILE__).'/cloud.php'),
	),
	// call the function onBegin in class Pmp (i.e. Pmp::onBegin() when application starts
	'onBeginRequest' => array(
		'Pmp','onBegin'
	),
);
