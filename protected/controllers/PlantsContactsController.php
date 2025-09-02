<?php
use yii\helpers\VarDumper;

class PlantsContactsController extends Controller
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
				'actions' => [''], 
				'users' => ['*'],
			),
			array('allow', // allow authenticated user to perform 'index'
				'actions' => ['index', 'overview'],
                'expression' => 'UserIdentity::hasRole("viewer")',
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions' => ['index', 'view', 'create', 'update', 'admin', 'delete'],
				'expression' => 'UserIdentity::hasRole(["leancoordinator","digicoordinator"])',
			),			
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions' => [''],
                'expression' => 'UserIdentity::hasRole("admin")',
			),
			array('deny',  // deny all users
				'users' => ['*'],
			),
		);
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
		$model = new PlantsContacts;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if (isset($_POST['PlantsContacts']))
		{
			$model->attributes = $_POST['PlantsContacts'];
			if ($model->save())
				$this->redirect(array('view', 'id' => $model->plants_contacts_id));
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
		$model->role = json_decode($model->role, true);

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if (isset($_POST['PlantsContacts']))
		{
			$model->attributes = $_POST['PlantsContacts'];
			if ($model->save())
				$this->redirect(array('view', 'id' => $model->plants_contacts_id));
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
		if (Yii::app()->request->isPostRequest)
		{
			// we only allow deletion via POST request
			$this->loadModel($id)->delete();

			// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : ['admin']);
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

	/**
	 * Lists all models.
	 */
	public function actionIndex()
    {
        $plantFilter = $_GET['plantFilter'] ?? '';
        $roleFilter = $_GET['roleFilter'] ?? '';

		$criteria = new CDbCriteria();
		$criteria->alias = 'pc';
		$criteria->join = 'JOIN plants ON pc.plants_id = plants.id';
		$criteria->addCondition("plants.active = 1");
			
		if (!empty($plantFilter) && empty($roleFilter)) {
			$criteria->addCondition("pc.plants_id = '" . $plantFilter . "'");
		}

		if (empty($plantFilter) && !empty($roleFilter)) {
			$criteria->addCondition("pc.role LIKE '%" . $roleFilter . "%'");
		}

		if (!empty($plantFilter) && !empty($roleFilter)) {
			$criteria->addCondition("pc.plants_id = '" . $plantFilter . "' AND pc.role LIKE '%" . $roleFilter. "%'");
		}

		$criteria->order = 'plants.name ASC';

		$dataProvider = new CActiveDataProvider(PlantsContacts::model(), array(
			'criteria' => $criteria,
			'pagination' => array(
				'pageSize' => 15,
			),
		));
        
        $this->render('index', array(
            'dataProvider' => $dataProvider,
        ));
    }

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model = new PlantsContacts('search');
		$model->unsetAttributes();  // clear any default values

		if (isset($_GET['PlantsContacts'])) {
			$model->attributes = $_GET['PlantsContacts'];
		}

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
		$model = PlantsContacts::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param CModel the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if (isset($_POST['ajax']) && $_POST['ajax'] === 'plants-contacts-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}

	public function actionOverview($division = null, $plants_id = null, $selector = null)
	{
		// Define the roles to be displayed
		$roles = ['site LISO', 'division RISO', 'division BISO', 'site production manager'];

		// Set up criteria for retrieving plant contacts
		$condition = "1";
		$condition .= ' AND plants.active = 1';
		if ($division && $division != "all") {
			$condition .= ' AND plants.id IN (' .
				implode(",", Plants::filterColumn($division, 'id', Plants::plant)) .
				")";
		}
		if ($plants_id && $plants_id > 0) {
			$condition .= ' AND plants.id=' . $plants_id;
		}
		if ($selector && count(Plants::filterColumn($selector, 'id', Plants::plant)) > 0) {
			$condition .= ' AND plants.id IN (' .
				implode(",", Plants::filterColumn($selector, 'id', Plants::plant)) .
				")";
		}

		$criteria = new CDbCriteria([
			'with' => ['plants'],
			'together' => true,
			'condition' => $condition,
		]);

		$contacts = PlantsContacts::model()->findAll($criteria);

		// Group contacts by plant and role
		$plantsData = [];
		foreach ($contacts as $contact) {
			$plantId = $contact->plants_id;
			$rolesArray = json_decode($contact->role, true);

			// Initialize plant entry if not already set
			if (!isset($plantsData[$plantId])) {
				$plantsData[$plantId] = [
					'plant' => $contact->plants->name,
					'emails' => [],
				];
			}

			// Collect emails for each role
			foreach ($rolesArray as $role) {
				if (!isset($plantsData[$plantId]['emails'][$role])) {
					$plantsData[$plantId]['emails'][$role] = [];
				}
				$plantsData[$plantId]['emails'][$role][] = CHtml::link(CHtml::encode($contact->email), 'mailto:' . $contact->email);
			}
		}

		$dataProvider = new CArrayDataProvider(array_values($plantsData), [
			'pagination' => [
				'pageSize' => 10,
			],
			'keyField' => 'plant',
		]);

		$this->render('overview', [
			'dataProvider' => $dataProvider,
			'roles' => $roles,
			'division' => $division,
		]);
	}


   	
}