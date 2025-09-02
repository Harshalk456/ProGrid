<?php

/**
 * ItToolsController class
 */
class ItToolsController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout = '//layouts/column2';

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
				'actions' => array(''),
				'users' => array('*'),
			),
			array('allow', // allow authenticated user to perform 'create' and 'update' actions
				'actions' => array(''),
				'users' => array('@'),
			),
			array('allow', // by default only admin users are allowed to perform actions
				'actions' => array('index', 'view', 'create', 'update', 'admin', 'delete'),
                'expression' => 'UserIdentity::hasRole("digicoordinator")',
			),
			array('deny',  // deny all users
				'users' => array('*'),
			),
		);
	}

	/**
	 * Generate the side menu items for this controller. Have this code in the controller puts 
	 * RBAC access control (accessRules) and available menu options (this function) side-by-side.
     * Add more menu items at the end of this function if required and costomize access control.
	 * 
	 * @param $model: Optional parameter. Pass a model instance if the menu shall contain 
	 *                view, update, delete options 
	 */
	public function getMenu($model = null) {
		// get the name of the current action
		$thisview = $this->getAction()->id;
		// generate an empty menu and append the standard options
		$this->menu = [];
		$this->menu[] = array('label' => 'List IT Tools', 'visible' => ($thisview != 'index'), 'url' => array('index'));
		$this->menu[] = array('label' => 'Create IT Tool', 'visible' => ($thisview != 'create' && UserIdentity::hasRole("admin")), 'url' => array('create'));
		// if a model instance is passed, we offer view, update, delete
		if ($model) {
			$this->menu[] = array('label' => 'View IT Tool', 'visible' => ($thisview != 'view'), 'url' => array('view', 'id' => $model->id));
			$this->menu[] = array('label' => 'Update IT Tool', 'visible' => ($thisview != 'update' && UserIdentity::hasRole("admin")), 'url' => array('update', 'id' => $model->id));
			$this->menu[] = array('label' => 'Delete IT Tool', 'visible' => (UserIdentity::hasRole("admin")), 'url' => '#', 'linkOptions' => array('submit' => array('delete', 'id' => $model->id), 'confirm' => 'Are you sure you want to delete this item?'));
		}
		$this->menu[] = array('label' => 'Manage IT Tools', 'visible' => ($thisview != 'admin' && UserIdentity::hasRole("admin")), 'url' => array('admin'));
		// add custom actions as required
	}

	/**
	 * Displays a particular model.
	 * @param integer $id the ID of the model to be displayed
	 */
	public function actionView($id)
	{
		$this->render('view', array(
			'model' => $this->loadModel($id),
		));
	}

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
		$model = new ItTools;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if (isset($_POST['ItTools'])) {
			$model->attributes = $_POST['ItTools'];
			$model->updated = time();
			if ($model->save())
				$this->redirect(array('view', 'id' => $model->id));
		}

		$this->render('create', array(
			'model' => $model,
		));
	}

	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if (isset($_POST['ItTools'])) {
			$model->attributes = $_POST['ItTools'];
			$model->updated = time();
			if ($model->save())
				$this->redirect(array('view', 'id' => $model->id));
		}

		$this->render('update', array(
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
		if (Yii::app()->request->isPostRequest)	{
			// we only allow deletion via POST request
			$this->loadModel($id)->delete();

			// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

	/**
	 * Lists all models.
	 */
	public function actionIndex()
	{
		$dataProvider = new CActiveDataProvider('ItTools');
		$this->render('index', array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model = new ItTools('search');
		$model->unsetAttributes();  // clear any default values
		if (isset($_GET['ItTools']))
			$model->attributes = $_GET['ItTools'];

		$this->render('admin', array(
			'model' => $model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer the ID of the model to be loaded
	 */
	public function loadModel($id)
	{
		$model = ItTools::model()->findByPk($id);

		if ($model === null) {
			throw new CHttpException(404, 'The requested page does not exist.');
		}

		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param CModel the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if (isset($_POST['ajax']) && $_POST['ajax'] === 'it-tools-form') {
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
