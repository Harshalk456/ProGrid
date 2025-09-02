# ProGrid aks PMP

ProGrid is a web project powered by PHP, used internally to add and manage master data for processes and information related to production.

Current project stack (update in August/2023 for the migration to PHP 8)
* PHP 8.2.12
* Yii 1.1.28
* MariaDB 10.4.28
* Apache 2.4.56
* PHP extensions: mysqli curl mbstring
* composer

## Installation
----------------
The project can be installed in two ways:

The project is configured to run with a simple Xampp environment and can be installed in two ways.

### Installation using XAMPP
----------------------------
Currently, XAMPP is the prefered stack for both development and production.
Download and configure XAMPP locally. It is recommendable to have the same stack as the production stack.
Add the project's files in `xampp/htdocs`. Create a "root" folder where you will host the project's files.


## Project Configuration
-------------------------------------
After downloading and installing the Virtualization environment, download the project files via git clone. 

It is recommended to create in your XAMPP installation a folder called "root" which will hold the project's files. The yii framework is downloaded and maintained together with all other packages with `composer`.

The python38 or python39 library is needed to run the current implementation of the unit tests which are written in Python.

Check if XAMPP has enabled all mentioned PHP extensions from the list above (like curl). This must be done 
in the php.ini file.

### Extensions
As of version 1.3.1, extension libraries are managed using `composer`. The composer config file is located in `/protected/extensions/` and installs
the packages under `/protected/extensions/vendor/*`. Run composer in the extensions directory to install the dependencies. To do so, either install
composer properly on your computer using the composer installer or the helper script `xdev/get_composer.bat` downloads and places composer.phar file 
in `/protected/extensions/`. The get_composer script includes settings for the GEA firewall but may require adjustments after network changes. 
As of version 2.3.1, the yii framework itself is also managed by composer. Thereby changing its base path to protected/extensions/vendor/yiisoft/

Once composer is available, run

    php composer.phar install

to download all packages required by ProGrid and to generate the autoloader script.

### Management of credentials (refactored in March/2025)
A number of separated files for storing credentials were harmonized into one `file protected/config/cloud.php`. 
It contains now the credentials for all Azure Storage Accounts, email service with flowmailer, access 
to SharePoint lists, and BetterBot API keys:

    <?php return [
        // key (storage account) => value (SAS token) pairs to access upload
        // format of the token as generated in Azure (as URL parameters). Example structure
        // "sp=racwl&st=2023-10-23T06:26:30Z&se=2025-10-22T14:26:30Z&spr=https&sv=2022-11-02&sr=c&sig=V4Kgjg8Kxxxxxxxxxxxxxxxxxxxxxxxxxxx"
        'storage_account' => [
            'gpdatastorage' => '<SAS-TOKEN>', 
        ],
        // configuration for flowmailer
        'flowmailer' => [
            'client_id' => '0123456789abcdef0123456789abcdef',          // 40 digit hex code, lowercase letters in the existing string
            'client_secret' => '0123456789abcdef0123456789abcdef',      // 40 digit hex code, lowercase letters in the existing string
            'account_id' => '3875',
            'submitUrl' => "https://api.flowmailer.net/3875/messages/submit",       // put the account_id here, a bit redundant
            'tokenUrl' => 'https://login.flowmailer.net/oauth/token',
            'proxy' => 'http://proxy-emea002.corp.geaag.com:8080',
        ],
        'sharepoint' => [
            // the array is design to have multiple entries, if more than one sharepoint shall be connected
            // this sharepoint page stores the raw data from GPR report; the credentials 
            // are provided by Anne-Sofie Bregnvig
            // current seetings are valid until 05-02-2026. in April/2026 the system will be changed and the current way of getting access will no longer work
            'gpr' => [
                "id" => "xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxxx",     // lower case hex string with "-" to separate blocks
                "secret" => "xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",   // 40 digit secret potentially with special characeters
                "url" => "https://geacloud.sharepoint.com/sites/03_02052/", // base url of the sharepoint site
            ],
        ],
        // access to API of better bot as provided by Derek Kane
        // the original settings from summer 2024
        // structure of items (original outdates settings)
        // apiUrl => "https://oa-betterbotaidev.openai.azure.com/openai/deployments/chatplus2/chat/completions?api-version=2024-02-15-preview"
        // GPT4V_KEY => "8f5b7ed43f3540bd9f185dfcbc8de373";
        // new url and key as of 25.11.2024 are configured below; latest (record) check of availability: 12.03.2025
        'betterbot' => [
            'apiUrl' => "<url>",
            'GPT4V_KEY' => '<GPT4-KEY>',
        ],
        'progridai' => [    // currently we have a service named <progridai> resource from 1.7.25 in subscription "production" with deployments which names match the model name
            'apiUrl_embedding' => "https://<AzureOpenAIServiceName>.openai.azure.com/openai/deployments/<text-embedding-ada-002 deployment_name>/embeddings?api-version=2023-05-15",
            'apiUrl_gpt4o' => "https://<AzureOpenAIServiceName>.openai.azure.com/openai/deployments/<gpt-4.1 deployment name>/chat/completions?api-version=2025-01-01-preview",
            'proxy' => 'http://proxy-emea002.corp.geaag.com:8080',
            'GPT4V_KEY' => '<API-KEY>',
        ],

    ];

### SharePoint Interface
Using package `php-spo`, sharepoint data is received from a GEA data source. The respective configuration is now also in `cloud.php`.  The credentials file has the following structure (but encoded in PHP)

    {
        "id": "c12345c6-9e87-a123-1234-c22a33a447bb",
        "secret": "Gu12341234123412341234123412341234123412341234M=",
        "url": "https://geacloud-my.sharepoint.com/personal/somesharepointsite/"
    }

For reading from the internal sharepoint, the access token e.g. for GPR was issued by
Anne-Sofie Bregnvig. She provided a read-only token consisting of `id` and `secret` for a given 
SharePoint site specified by `url`. 

### Configuring the database(s)
-------------------------------
The database credentials are kept apart from the cloud credentials. You must create a `database.php` file 
in `root/protected/config` folder with the following structure. The file needs to contain the following
information:

    <?php return array(
        'connectionString' => 'mysql:host=localhost;dbname=DATA_BASE_NAME',
        'emulatePrepare' => true,
        'username' => 'USERNAME',
        'password' => 'PASSWORD',
        'charset' => 'utf8',
    );

where `DATA_BASE_NAME`, `USERNAME`, and `PASSWORD` are the credentials of the database to be used.
Since version 1.3.1, two distinct database are used. The framework supports multiple database and 
the naming convention for additional database config files is `database_NAME.php`. The config file 
for the any non-primary database is structure as follows

    <?php return array(
        'class' => 'CDbConnection',	// for additional database we must explicitly provide the component class to use by the yii framework
        'connectionString' => 'mysql:host=localhost;dbname=DATA_BASE_NAME',
        'emulatePrepare' => true,
        'username' => 'USERNAME',
        'password' => 'PASSWORD',
        'charset' => 'utf8',
    );

Do not forget the `class` statement in all secondary database configuration file.

### Configuring the index.php file
-------------------------------------
You need to add the path to the yii framework and config file in the index.php file, so that the application knows from where to include them.

```
<?php

// change the following paths if necessary
$yii = dirname(__FILE__) . {path to yii.php file};
$config = dirname(__FILE__) . '/protected/config/main.php';

// remove the following lines when in production mode
defined('YII_DEBUG') or define('YII_DEBUG', true);
// specify how many levels of call stack should be shown in each log message
defined('YII_TRACE_LEVEL') or define('YII_TRACE_LEVEL', 3);

require_once($yii);
Yii::createWebApplication($config)->run();
```

where `{path to yii.php file}` is `/protected/extensions/vendor/yiisoft/yii/framework/yii.php` as of ProGRid version 2.3.1. 

## Configuring Xdebugger
-------------------------

By default, Xdebugger works best with XAMPP rather than with USBwebserver.

You need to add the following in your php.ini file:
```
[XDebug]
zend_extension = "c:\xampp\php\ext\php_xdebug.dll"
xdebug.remote_autostart = 1
xdebug.profiler_append = 0
xdebug.profiler_enable = 0
xdebug.profiler_enable_trigger = 0
xdebug.profiler_output_dir = "c:\xampp\tmp"
xdebug.remote_enable = 1
xdebug.remote_handler = "dbgp"
xdebug.remote_host = "127.0.0.1"
xdebug.remote_log = "c:\xampp\tmp\xdebug.txt"
xdebug.remote_port = 9001
xdebug.trace_output_dir = "c:\xampp\tmp"
xdebug.remote_cookie_expire_time = 36000
```

You need to install the Xdebugger Helper extension in Chrome. 
You also need to download and install the Xdebugger extension in Visual Studio. After adding the extension, click on "add new configuration file" and paste the following code:

```
{
    // Use IntelliSense to learn about possible attributes.
    // Hover to view descriptions of existing attributes.
    // For more information, visit: https://go.microsoft.com/fwlink/?linkid=830387
    "version": "0.2.0",
    "configurations": [
        {
            "name": "Xdebugger Browser",
            "type": "php",
            "request": "launch",
            "port": 9001
        },
        {
            "name": "Xdebugger Current script",
            "type": "php",
            "request": "launch",
            "program": "${file}",
            "cwd": "${fileDirname}",
            "port": 9001
        }
    ]
}
```
After creating the configuration file, if you want to debug a file from your browser, you need to click the Xdebugger extension and wait for it to turn green. Afterward, click the "Debugger" tab in visual studio code and select "Xdebugger Browser". Add breakpoints in your script and check if it works.

A more comprehensive guide for installing Xdebug in Visual Studio Code can be found in the project's Wiki page.