<?php

/**
 * MachinesIiotController class
 */
class MachinesIiotController extends Controller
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
				'actions' => array('index', 'view', 'create', 'update', 'admin', 'delete', 'download'),
                'expression' => 'UserIdentity::hasRole(["digimanager", "digicoordinator"])',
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
		$this->menu[] = array('label' => 'List Machines IIoT', 'visible' => ($thisview != 'index'), 'url' => array('index'));
		$this->menu[] = array('label' => 'Create Machine IIoT', 'visible' => ($thisview != 'create' && UserIdentity::hasRole(["digimanager", "digicoordinator"])), 'url' => array('create'));
		// if a model instance is passed, we offer view, update, delete
		if ($model) {
			$this->menu[] = array('label' => 'View Machine IIoT', 'visible' => ($thisview != 'view'), 'url' => array('view', 'id' => $model->machines_iiot_id));
			$this->menu[] = array('label' => 'Update Machine IIoT', 'visible' => ($thisview != 'update' && UserIdentity::hasRole(["digimanager", "digicoordinator"])), 'url' => array('update', 'id' => $model->machines_iiot_id));
			$this->menu[] = array('label' => 'Delete Machine IIoT', 'visible' => (UserIdentity::hasRole("digicoordinator")), 'url' => '#', 'linkOptions' => array('submit' => array('delete', 'id' => $model->machines_iiot_id), 'confirm' => 'Are you sure you want to delete this item?'));
		}
		$this->menu[] = array('label' => 'Download', 'visible' => ($thisview != 'download' && UserIdentity::hasRole(["digimanager", "digicoordinator"])), 'url' => array('download'));
		$this->menu[] = array('label' => 'Manage Machines IIoT', 'visible' => ($thisview != 'admin' && UserIdentity::hasRole(["digimanager", "digicoordinator"])), 'url' => array('admin'));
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
	public function actionCreate($machine_id = null)
	{
		$model = new MachinesIiot;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if (isset($_POST['MachinesIiot'])) {
			$model->attributes = $_POST['MachinesIiot'];
			
			if ($model->save()) {
				Yii::log('Create MachinesIIoT with id ' . $model->machines_iiot_id, 'info', 'activity.MachinesIIoT');
				$this->redirect(array('view', 'id' => $model->machines_iiot_id));
			}
		}

		// for new machines set the id that is potentially passed as parameter
		$model->machines_id = $machine_id;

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

		if (isset($_POST['MachinesIiot'])) {
			$model->attributes = $_POST['MachinesIiot'];
			Yii::log('Update MachinesIIoT with id ' . $model->machines_iiot_id, 'info', 'activity.MachinesIIoT');

			if ($model->save())
				$this->redirect(array('view', 'id' => $model->machines_iiot_id));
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
			Yii::log('Delete MachinesIIoT with id ' . $id, 'info', 'activity.MachinesIIoT');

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
		$dataProvider = new CActiveDataProvider('MachinesIiot');
		$this->render('index', array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model = new MachinesIiot('search');
		$model->unsetAttributes();  // clear any default values
		if (isset($_GET['MachinesIiot']))
			$model->attributes = $_GET['MachinesIiot'];

		$this->render('admin', array(
			'model' => $model,
		));
	}

	public function actionDownload()
    {
		$this->layout = '//layouts/column1';

        $this->render('download');
    }

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer the ID of the model to be loaded
	 */
	public function loadModel($id)
	{
		$model = MachinesIiot::model()->findByPk($id);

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
		if (isset($_POST['ajax']) && $_POST['ajax'] === 'machines-iiot-form') {
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
