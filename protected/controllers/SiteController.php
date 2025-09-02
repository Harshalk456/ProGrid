<?php

/**
 * Class SiteController used for the login and authentication behaviors
 */
class SiteController extends Controller
{
    /**
     * Declares class-based actions.
     */
    public function actions()
    {
        return array(
            // captcha action renders the CAPTCHA image displayed on the contact page
            'captcha' => array(
                'class' => 'CCaptchaAction',
                'backColor' => 0xFFFFFF,
            ),
            // page action renders "static" pages stored under 'protected/views/site/pages'
            // They can be accessed via: index.php?r=site/page&view=FileName
            'page' => array(
                'class' => 'CViewAction',
            ),
            // xdev action renders "static" pages stored under 'protected/views/site/xdev'
            // They can be accessed via: index.php?r=site/xdev&view=FileName
            // the xdev view is similar to page but has a different access rule
            'xdev' => array(
                'class' => 'CViewAction',
                'basePath' => 'xdev',
            ),
            // a second static page rendering path: markdown files in views/site/cms can be direct 
            // accessed via: index.php?r=site/cms&view=FileName
            'cms' => array(
                'class' => 'CViewAction',
                'basePath' => 'cms',
            ),
        );
    }

    /**
     * Method used to set filters
     */
    public function filters()
    {
        return array(
            'accessControl',
        );
    }

    /**
     * Specifies the access control rules.
     * This method is used by the 'accessControl' filter.
     * 
     * @return array access control rules
     */
    public function accessRules()
    {
        return array(
            array(
                'allow',  // allow all users (geust) to perform 'error' and 'login' actions
                'actions' => ['error', 'login', 'loginWithMicrosoftAccount', 'callback'],
                'users' => ['*'],
            ),
            array(
                'allow', // allow all authenticated users to access index and logout
                'actions' => ['index', 'logout', 'renewrole'],
                'users' => ['@'],
            ),
            array(
                'allow', // allow the role *viewer* to get page
                'actions' => ['page', 'cms'],
                'expression' => 'UserIdentity::hasRole("viewer")',
            ),
            array(
                'allow', // allow admin user to perform 'admin' and 'delete' actions
                'actions' => ['storyboard'],
                'expression' => 'UserIdentity::hasRole("admin")',
            ),
            array(
                'allow', // allow admin user to perform 'admin' and 'delete' actions
                'actions' => ['trigger', 'xdev'],
                'expression' => 'UserIdentity::hasRole("superadmin")',
            ),
            array(
                'deny',  // deny all users
                'users' => ['*'],
            ),
        );
    }

    /**
     * This is the default 'index' action that is invoked
     * when an action is not explicitly requested by users.
     */
    public function actionIndex()
    {
        // renders the view file 'protected/views/site/index.php'
        // using the default layout 'protected/views/layouts/main.php'
        $this->render('index');
    }

    /**
     * This is the action to handle external exceptions.
     */
    public function actionError()
    {
        if ($error = Yii::app()->errorHandler->error) {
            if (Yii::app()->request->isAjaxRequest)
                echo $error['message'];
            else
                $this->render('error', $error);
        }
    }

    /**
     * Method used to render the storyboard(?) through the YTK plugin
     *
     * @return void
     */
    public function actionStoryboard()
    {
        ob_start();
        echo "<h1>Storyboard</h1>\n";
        $ysb = new YtkStoryboard;
        $ysb->eventHandler();
        $ysb->renderLinks();

        $ysb->renderEditWidget($this);
        // send the captured content to a text renderer
        $this->renderText(ob_get_clean());
    }

    /**
     * Displays the contact page
     */
    public function actionContact()
    {
        $model = new ContactForm;
        if (isset($_POST['ContactForm'])) {
            $model->attributes = $_POST['ContactForm'];
            if ($model->validate()) {
                $name = '=?UTF-8?B?' . base64_encode($model->name) . '?=';
                $subject = '=?UTF-8?B?' . base64_encode($model->subject) . '?=';
                $headers = "From: $name <{$model->email}>\r\n" .
                    "Reply-To: {$model->email}\r\n" .
                    "MIME-Version: 1.0\r\n" .
                    "Content-Type: text/plain; charset=UTF-8";

                mail(Yii::app()->params['adminEmail'], $subject, $model->body, $headers);
                Yii::app()->user->setFlash('contact', 'Thank you for contacting us. We will respond to you as soon as possible.');
                $this->refresh();
            }
        }
        $this->render('contact', array('model' => $model));
    }

    /**
     * Displays the login page
     */
    public function actionLogin()
    {
        $this->layout = '//layout/fullscreen';
        $model = new LoginForm;

        // if it is ajax validation request
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'login-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }

        // collect user input data
        if (isset($_POST['LoginForm'])) {
            $model->attributes = $_POST['LoginForm'];
            // validate user input and redirect to the previous page if valid
            if ($model->validate() && $model->login())
                $this->redirect(Yii::app()->user->returnUrl);
        }

        // display the login form
        $this->render('login', array('model' => $model));
    }

    /**
     * Logs out the current user and redirect to homepage.
     */
    public function actionLogout()
    {
        Yii::app()->user->logout();
        Yii::app()->request->cookies->clear();

        $this->redirect(['site/login']);
    }

    public function actionRenewrole() {
		UserIdentity::renewRole();
        $this->redirect(Yii::app()->homeUrl);
	}

    /* this is a support function for developing purpose. Similar to the sandbox
	 * we use it as hub to start development and one-time procedures.
	 */
    public function actionTrigger($trigger = 0)
    {
        echo "Called the trigger";
        if ($trigger != 0)
            echo " placeholder for doing something";
        else
            echo " but you need to set trigger to non 0 in the get parameters (for security)";
    }

    /**
     * Method used for the single sign-on action with Microsoft accounts
     *
     * @return void
     */
    public function actionLoginWithMicrosoftAccount()
    {
        $credentials = Yii::app()->params->oauth;
        $oauthClient  = new \League\OAuth2\Client\Provider\GenericProvider($credentials);

        // Obtain the auth code
        $authUrl = $oauthClient->getAuthorizationUrl();
        Yii::app()->session['oauth2state'] = $oauthClient->getState();
        // store the returnUrl in session before redirecting to Microsoft oauth2
        Yii::app()->session['targeturl'] = Yii::app()->user->returnUrl;

        return $this->redirect($authUrl);
    }

    /**
     * Method used by Microsoft authentication to do the callback to the 
     * initiating application
     *
     * @return void
     */
    public function actionCallback()
    {
        $credentials = Yii::app()->params->oauth;
        $oauthClient  = new \League\OAuth2\Client\Provider\GenericProvider($credentials);

        // If we have the token we sent from Login already in the session, and if it is the same as the one
        // we received in the response, we know the request comes from our app
        if (isset($_SESSION['oauth2state']) && $_GET['state'] !== $_SESSION['oauth2state']) {
            exit('Invalid state');
        }

        // If we receive the code in the $_GET variable in the response from the Microsoft App
        if (isset($_GET['code'])) {
            try {
                // Try to get an access token using the authorization code grant.
                $accessToken = $oauthClient->getAccessToken('authorization_code', [
                    'code' => $_GET['code']
                ]);
                // Get user data from the Microsoft App based on the access token we received
                $resourceOwner = $oauthClient->getResourceOwner($accessToken);
                $resourceOwnerData = $resourceOwner->toArray();
                // search for the user email in the database
                $databaseUser = User::model()->findByAttributes(['email' => strtolower($resourceOwnerData['mail'])]);

                // If the user does not exist in the database
                if (!$databaseUser) {
                    // we create the new user with a default role of viewer
                    $databaseUser = new User;
                    $salt = sprintf("thisgeasalt%d", time());
                    $password = substr(crypt(sha1($salt),"salt"), 2, 8);
                    $userAttributes = [
                        'role' => '["viewer"]',
                        'password' => $password,
                        'email' => strtolower($resourceOwnerData['mail']),
                        'username' => substr($resourceOwnerData['mail'], 0, strpos(strtolower($resourceOwnerData['mail']), '@gea.com')),
                    ];
                    $databaseUser->attributes = $userAttributes;
                    if ($databaseUser->save())
                        Yii::log('Create user account for ' .$resourceOwnerData['mail'], 'info', 'activity.User');
                }

                // We proceed to login the user
                $loginModel = new LoginForm;
                $loginModel->attributes = $databaseUser->attributes;

                if ($loginModel->login()) {
                    Yii::log("authenticate: Login attempt from " . $_SERVER['REMOTE_ADDR'] . " successful for user $databaseUser->username", 'login', 'MicrosoftAccount');
                }

            // if we have a stored url to return to, do it
            if (isset($_SESSION['targeturl'])) {
                $this->redirect($_SESSION['targeturl']);
            }
                
                $this->redirect('index.php');
            } catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {
                // Failed to get the access token or user details.
                exit($e->getMessage());
            }
        }
    }
}
