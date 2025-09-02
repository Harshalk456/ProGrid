<?php

/**
 * UsecasesController class
 */
class UsecasesController extends Controller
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
			array('allow', // allow authenticated user to perform 'create' and 'update' actions
				'actions' => [''],
				'users' => ['@'],
			),
			array('allow', // by default only admin users are to perform actions
				'actions' => ['index', 'view', 'PlantMaturityRanking', 'UsecasesDashboard','UsecasesMatrix','ProjectMatrix','UsecasesDependency','UsecasesFilter','UsecasesFamilies','analysis'],
                'expression' => 'UserIdentity::hasRole("viewer")',
			),
			array('allow', // by default only admin users are to perform actions
				'actions' => array('index', 'view', 'create', 'update', 'admin', 'delete',
						// 'UsecasesDashboard','UsecasesDependency','UsecasesFilter','UsecasesFamilies','analysis'
					),
                'expression' => 'UserIdentity::hasRole("digicoordinator")',
			),
			array('deny',  // deny all users
				'users' => ['*'],
			),
		);
	}

	/**
	 * Generate the side menu items for this controller. The is a refactoring of the code generated
	 * by gii where all menu code is part of the view file. Have this code in the controller puts 
	 * RBAC access control (accessRules) and available menu options (this function) side-by-side.
	 * 
	 * @param $model: Optional parameter. Pass a model instance if the menu shall contain view, update, delete options 
	 */
	public function getMenu($model = null) {
		// get the name of the current action
		$thisview = $this->getAction()->id;
		// generate empty menu and append the standard options
		$this->menu = [];
		$this->menu[] = array('label' => 'List Usecases', 'visible' => ($thisview != 'index'), 'url' => ['index']);
		$this->menu[] = array('label' => 'Create Usecase', 'visible' => ($thisview != 'create' && UserIdentity::hasRole("digicoordinator")), 'url' => ['create']);
		// if a model instance is passed, we offer view, update, delete
		if ($model) {
			$this->menu[] = array('label' => 'View Usecase', 'visible' => ($thisview != 'view'), 'url' => array('view', 'id' => $model->usecases_id));
			$this->menu[] = array('label' => 'Update Usecase', 'visible' => ($thisview != 'update' && UserIdentity::hasRole("digicoordinator")), 'url' => array('update', 'id' => $model->usecases_id));
			$this->menu[] = array('label' => 'Delete Usecase', 'visible' => (UserIdentity::hasRole("admin")), 'url' => '#', 'linkOptions' => array('submit' => array('delete', 'id' => $model->usecases_id), 'confirm' => 'Are you sure you want to delete this item?'));
			$this->menu[] = array('label' => 'Implementation Roadmap', 'url' => array('implementations/byUsecases','id' => $model->usecases_id));		
		}
		$this->menu[] = array('label' => 'Manage Usecases', 'visible' => ($thisview != 'admin' && UserIdentity::hasRole("digicoordinator")), 'url' => ['admin']);
		// custom actions 
		// $this->menu[] = ['label' => 'Inspect'];
		$this->menu[] = array('label' => 'Maturity Ranking', 'visible' => ($thisview != 'PlantMaturityRanking' && UserIdentity::hasRole("digicoordinator")), 'url' => ['PlantMaturityRanking']);
		$this->menu[] = array('label' => 'Analyze Usecases', 'visible' => ($thisview != 'analysis'), 'url' => ['analysis']);
		$this->menu[] = array('label' => 'Dependencies', 'visible' => ($thisview != 'usecasesDependency' && UserIdentity::hasRole("digicoordinator")), 'url' => ['usecasesDependency']);
		$this->menu[] = array('label' => 'Filter by Type', 'visible' => ($thisview != 'usecasesFilter'), 'url' => ['usecasesFilter']);
		$this->menu[] = array('label' => 'Filter by Family', 'visible' => ($thisview != 'usecasesFamilies'), 'url' => ['usecasesFamilies']);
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
		$model = new Usecases;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if (isset($_POST['Usecases'])) {
			$model->attributes = $_POST['Usecases'];
			if ($model->save())
				$this->redirect(array('view', 'id' => $model->usecases_id));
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

		if (isset($_POST['Usecases'])) {
			$model->attributes = $_POST['Usecases'];
			if ($model->save())
				$this->redirect(array('view', 'id' => $model->usecases_id));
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
		// this controls the search function. If the optional POST parameter usecases is given, we use the content to search
		// in name and description rather than providing all items
		if (isset($_POST["usecases"])) {
			$dataProvider = new CActiveDataProvider('Usecases', [
				'criteria' => array(
					'condition' => 'name LIKE "%'.$_POST["usecases"].'%"'.
						' OR description LIKE "%'.$_POST["usecases"].'%"',
				),
				'pagination' => ['pagesize' => 100],
			]);
		}
		else
			$dataProvider = new CActiveDataProvider('Usecases');

		$this->render('index', array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Show dependency graph
	 */
	public function actionUsecasesDependency()
	{
		$this->layout = '//layouts/column1';

		$dataProvider = new CActiveDataProvider('Usecases');
		$this->render('UsecasesDependency', array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Lists all usecases filtered by different properties
	 */
	public function actionUsecasesFilter()
	{
		$this->layout = '//layouts/column1';

		$dataProvider = new CActiveDataProvider('Usecases');
		$this->render('UsecasesFilter', array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Lists all usecases filtered by different properties
	 */
	public function actionUsecasesFamilies()
	{
		$this->layout = '//layouts/column1';

		$dataProvider = new CActiveDataProvider('Usecases');
		$this->render('UsecasesFamilies', array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Show evaluation of usecases database structure
	 */
	public function actionAnalysis($filter="")
	{
		$this->layout = '//layouts/column1';

		// filter for specific tags
		if (in_array($filter, Usecases::getScopes())) {
			$dataProvider = new CActiveDataProvider('Usecases', [
				'criteria' => array(
					'condition' => 'scope LIKE "%'.$filter.'%"',
				),
			]);
		}
		// filter for relation conditions
		if ($filter == 'root') {
			$dataProvider = new CActiveDataProvider('Usecases', [
				'criteria' => array(
					'with' => ['source'],
					'together' => true,
					// filter for existance of related source usecases (the criterium for being a "root" usecase)
					'condition' => 'not exists (select 1 from usecases_usecases uu where uu.src_usecases_id=t.usecases_id)'.
						' AND not scope LIKE "%Automation%"'.
						' AND not scope LIKE "%Collaboration%"', 
				),
			]);
		}
		if ($filter == 'standalone') {
			$dataProvider = new CActiveDataProvider('Usecases', [
				'criteria' => array(
					'with' => ['source'],
					'together' => true,
					'condition' => 'not exists (select 1 from usecases_usecases uu where uu.src_usecases_id=t.usecases_id)'.
						' AND not exists (select 1 from usecases_usecases uu where uu.dest_usecases_id=t.usecases_id)'.
						' AND not scope LIKE "%Automation%"'.
						' AND not scope LIKE "%Collaboration%"', 
				),
			]);
		}
		// use default filter if no dataProvider was created above
		if (!isset($dataProvider)) {
			$dataProvider = new CActiveDataProvider('Usecases');
		} 

		$this->render('analysis', array(
			'dataProvider' => $dataProvider,
			'filter' => $filter,
		));
	}

	/**
	 * Lists all models.
	 */
	public function actionUsecasesDashboard()
	{
		$this->layout = '//layouts/column1';
		
		$dataProvider = new CActiveDataProvider('Usecases');
		$this->render('UsecasesDashboard', array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Lists all models.
	 */
	public function actionPlantMaturityRanking()
	{
		$this->layout = '//layouts/column1';

		$this->render('PlantMaturityRanking');
	}

	/**
	 * Lists all models.
	 */
	public function actionUsecasesMatrix()
	{
		$this->layout = '//layouts/column1';
		
		$dataProvider = new CActiveDataProvider('Usecases');
		$this->render('UsecasesMatrix', array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Lists all models.
	 */
	public function actionProjectMatrix()
	{
		$this->layout = '//layouts/column1';
		
		$dataProvider = new CActiveDataProvider('Usecases');
		$this->render('ProjectMatrix', array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model = new Usecases('search');
		$model->unsetAttributes();  // clear any default values
		if (isset($_GET['Usecases']))
			$model->attributes = $_GET['Usecases'];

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
		$model = Usecases::model()->findByPk($id);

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
		if (isset($_POST['ajax']) && $_POST['ajax'] === 'usecases-form') {
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
