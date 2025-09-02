<?php

/**
 * class TemporaryUsersController
 */
class TemporaryUsersController extends Controller
{
    /**
     * Filtering access to actions based on user roles
     *
     * @return array action filters
     */
    public function filters()
    {
        return array(
            'accessControl', // perform access control for CRUD operations
            'postOnly + delete', // we only allow deletion via POST request
        );
    }

    /**
     * Specifies the access control rules.
     * This method is used by the 'accessControl' filter.
     * @return array access control rules
     */
    public function accessRules()
    {
        return array(
            array(
                'allow', // allow all users the following actions
                'actions' => [''],
                'users' => ['*'],
            ),
            array(
                'allow', // allow all users the following actions
                'actions' => ['access'],
                'verbs' => ['GET'],
                'users' => ['*'],
            ),
            array(
                'allow', // allow authenticated user the following actions
                'actions' => [''],
                'users' => ['@'],
            ),
            array(
                'allow', // allow the role viewer to form
                'actions' => ['view'],
                'expression' => 'UserIdentity::hasRole("viewer")',
            ),
            array(
                'allow',
                'actions' => ['create'],
				'expression' => 'UserIdentity::hasRole("plantmanager")',
            ),
            array(
                'allow', // allow admin user to perform 'admin' and 'delete' actions
                'actions' => [''], // 'update', 'admin', 'delete' actions do not exist
                'expression' => 'UserIdentity::hasRole("admin")',
            ),
            array(
                'deny', // deny all users
                'users' => ['*'],
            ),
        );
    }

    /**
     * Create a new TemporaryUsers entry
     */
    public function actionCreate()
    {
        $model = new TemporaryUsers;

        if (isset($_POST['TemporaryUsers'])) {
            $temporaryUsersService = new TemporaryUsersService;
            $model->attributes = $temporaryUsersService->fillTemporaryUserData($model, $_POST['TemporaryUsers']['settings']);
            
            try {
                if ($model->save()) {
                    Yii::log('Temporary uer with id  ' . $model->temporary_user_id . ' created by user:' . Yii::app()->user->id, 'info', 'activity.TemporaryUser');
                    $this->redirect(array('view', 'id' => $model->temporary_user_id));
                }
            } catch (Exception $e) {
                Yii::log('Create temporary user failed with error: ' . $e->getMessage(), 'error', 'activity.TemporaryUser');
                $this->render('../site/error');

                return;
            }
        }

       $this->render('create', array(
           'model' => $model,
       ));
    }

    /**
     * Displays a particular model.
     *
     * @param integer $id the ID of the model to be displayed
     */
    public function actionView($id)
    {
        $temporaryUsersService = new TemporaryUsersService;
        $accessLink = $temporaryUsersService->getAccessLink($id);

        $this->render('view', array(
            'model' => $this->loadModel($id),
            'accessLink' => $accessLink,
        ));
    }

    /**
     * A method which renders access to temporary users to a specific 
     * functionality to which they were assigned
     *
     * @param string $page - The page which the user is allowed to access
     * @param string $token - The serialized hashed token associated with the user account
     * 
     * @return void
     */
    public function actionAccess(string $page, string $token)
    { 
        // if the user is logged in
        if (!Yii::app()->user->isGuest) {
            Yii::app()->session['temporaryUser'] = 'This functionality is available only to users with no accounts.';
            $this->redirect(Yii::app()->homeUrl);
        }
        
        $temporaryUserEntry = TemporaryUsers::model()->find('token=:token', array(':token' => urldecode($token)));
        
        if (!isset($temporaryUserEntry)) {
            // If the user does not exist in the database based on the token
            Yii::app()->session['temporaryUser'] = 'The user does not exist.';
            $this->redirect(Yii::app()->homeUrl);
        } else if ((int)$temporaryUserEntry->accessed === 0) {
            // if the url was already accessed 5 times
            Yii::app()->session['temporaryUser'] = 'The link has been used already.';
            $this->redirect(Yii::app()->homeUrl);
        }
                
        // if the url has expired
         if (date('Y-m-d') > $temporaryUserEntry->expiration_date) {
            Yii::app()->session['temporaryUser'] = 'The link has expired.';
            $this->redirect(Yii::app()->homeUrl);
        } else {
            // @todo maria delete this condition
            if ($temporaryUserEntry->username !== 'erwin') {
                // marking the url as accessed
                $temporaryUserEntry->accessed = ((int)$temporaryUserEntry->accessed - 1);
                $temporaryUserEntry->save();
            }

            // set user permissions and role    
            $roles = [TemporaryUsersService::TEMPORARY_USER_ROLE];
            $settings = json_decode($temporaryUserEntry->settings, true);

            Yii::app()->user->setState('role', $roles);
            Yii::app()->user->setState('id', $temporaryUserEntry->temporary_user_id);
            Yii::app()->user->setState('settings', $temporaryUserEntry->settings);

            Yii::log("authenticate: Login attempt from " . $_SERVER['REMOTE_ADDR'] . " successful for user $temporaryUserEntry->username", 'login', 'TemporaryUsersController');

            // @todo maria delete this condition
            if ($temporaryUserEntry->username === 'erwin') {
                $redirectRoute = 'projects/download';
            } else {
                // redirect to the correct page functionality
                $redirectRoute = $settings['page'] . '/create';
            }

            $this->redirect(array($redirectRoute), false);
        }
    }

    /**
     * Returns the data model based on the primary key given in the GET variable.
     * If the data model is not found, an HTTP exception will be raised.
     *
     * @param integer $id the ID of the model to be loaded
     * 
     * @return TemporaryUsers the loaded model
     * 
     * @throws CHttpException
     */
    public function loadModel(int $id): TemporaryUsers
    {
        $model = TemporaryUsers::model()->findByPk($id);

        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }

        return $model;
    }
}
