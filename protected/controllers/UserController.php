<?php

class UserController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout='//layouts/column2';

	/**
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
			array('allow',  // allow all users to perform 'index' and 'view' actions
				'actions' => [''],
				'users' => ['*'],
			),
			array('allow', // allow authenticated user to perform 'create' and 'update' actions
				'actions' => [''],
				'users' => ['@'],
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions' => ['view', 'admin'],
				'expression' => 'UserIdentity::hasRole("digicoordinator")',
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions' => ['index','view','create','update','admin','delete','createex','roleHierarchy', 'mailing', 'accessRights'],
				'expression' => 'UserIdentity::hasRole("superadmin")',
			),
			array('allow', // allow admin and obfuscated user to execute the obfuscate command
				'actions' => ['obfuscate'],
				'expression' => 'UserIdentity::hasRole(["superadmin","obfuscate"])',
			),
			array('deny',  // deny all users
				'users' => ['*'],
			),
		);
	}

	/**
	 * Generate the side menu items for this controller. The is a refactoring of the code generated
	 * by gii where all menu code is part of the view file. Having this code in the controller puts 
	 * RBAC access control (accessRules) and available menu options (this function) side-by-side.
	 * 
	 * @param $model: Optional parameter. Pass a model instance if the menu shall contain view, update, delete options 
	 */
	public function getMenu($model = null) {
		// get the name of the current action
		$thisview = $this->getAction()->id;

		// generate empty menu and append the standard options
		$this->menu = [];
		$this->menu[] = ['label' => 'List User', 'visible' => ($thisview != 'index'), 'url' => ['index']];
		$this->menu[] = ['label' => 'Role Hierarchy', 'visible' => ($thisview != 'roleHierarchy'), 'url' => ['roleHierarchy']];
		$this->menu[] = ['label' => 'Policies', 'url' => ['/userpolicies/admin']];
		$this->menu[] = ['label' => 'Mailing', 'visible' => ($thisview != 'mailing'), 'url' => ['mailing']];
		$this->menu[] = ['label' => 'Access Rights Overview', 'visible' => ($thisview != 'accessRights'), 'url' => ['accessRights']];
		$this->menu[] = ['label' => 'Create User', 'visible' => ($thisview != 'create'), 'url' => ['create']];
    
		// if a model instance is passed, we offer view, update, delete
		if ($model) {
			$this->menu[] = ['label' => 'View User', 'visible' => ($thisview != 'view'), 'url' => ['view', 'id' => $model->id]];
			$this->menu[] = ['label' => 'Update User', 'visible' => ($thisview != 'update'), 'url' => ['update', 'id' => $model->id]];
			$this->menu[] = ['label' => 'Delete User', 'url' => '#', 
                'linkOptions' => ['submit' => ['delete', 'id' => $model->id], 'confirm' => 'Are you sure you want to delete this item?']];
        }
        $this->menu[] = ['label' => 'Manage User', 'url' => ['admin'], 'visible' => UserIdentity::hasRole(["superadmin"])];
    }	

	/**
	 * Displays a particular model.
	 * @param integer $id the ID of the model to be displayed
	 */
	public function actionView($id)
	{
		$this->render('view',array(
			'model' => $this->loadModel($id),
		));
	}

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
		$model = new User;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if (isset($_POST['User']))
		{
			$model->attributes=$_POST['User'];
			if ($model->save())
				$this->redirect(array('view', 'id' => $model->id));
		}

		// assign useful default values including a random default password
		$salt = sprintf("thisgeasalt%d", time());
		$model->password = substr(crypt(sha1($salt),"salt"), 2, 8);
		$model->role = ["viewer"];

		$this->render('create', array(
			'model' => $model,
		));
	}

	public function actionObfuscate($role=null)
	{
		UserIdentity::obfuscateRole($role);
		$this->redirect(Yii::app()->request->urlReferrer);
	}

	public function actionRoleHierarchy()
	{
		$this->render('roleHierarchy');
	}

	/**
	 * Creates a user entry without dialog
	 * As this direct access to generation of users can be a problem we restrict the roles 
	 * to viewer, manager, and sitecontroller. We explicitly whitelist these roles in the code
	 * 
	 * The User is redirected to the url where the request is comming from (if provided).
	 */
	public function actionCreateex($role, $email)
	{
		if ($email === "")
			$this->redirect(isset($_GET['returnUrl']) ? $_GET['returnUrl'] : ['User']);

		if (!in_array($role, ['viewer', 'manager', 'sitecontroller']))
			$this->redirect(isset($_GET['returnUrl']) ? $_GET['returnUrl'] : ['User']);

		$model = new User;

		$model->email = $email;
		$username = explode("@", $email);
		if (count($username)<2)
			$this->redirect(isset($_GET['returnUrl']) ? $_GET['returnUrl'] : ['User']);

		$model->username = strtolower($username[0]);
		
		$salt = sprintf("thisgeasalt%d", time());
		$model->password = substr(crypt(sha1($salt),"salt"), 2, 8);
		$model->role = ["$role"];
		
		$model->save();

		$this->redirect(isset($_GET['returnUrl']) ? $_GET['returnUrl'] : ['User']);
	}	

	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
		$model=$this->loadModel($id);

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['User']))
		{
			$model->attributes=$_POST['User'];
			if($model->save())
				$this->redirect(array('view','id' => $model->id));
		}

		$this->render('update',array(
			'model' => $model,
		));
	}

	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'admin' page.
	 * @param integer $id the ID of the model to be deleted
	 */
	public function actionDelete($id)
	{
		$this->loadModel($id)->delete();

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : ['admin']);
	}

	/**
	 * Lists all models.
	 */
	public function actionIndex()
	{
		$dataProvider=new CActiveDataProvider('User');
		$this->render('index',array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Lists all models.
	 */
	public function actionAccessRights($controller='projects')
	{
		$this->render('accessRights', [
			'controller' => $controller,
		]);
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model=new User('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['User']))
			$model->attributes=$_GET['User'];

		$this->render('admin',array(
			'model' => $model,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionMailing()
	{
		$this->render('mailing');
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return User the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=User::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param User $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='user-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
