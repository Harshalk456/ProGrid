<?php

/**
 * KnowledgebaseController class
 */
class KnowledgebaseController extends Controller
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
				'actions' => array('index', 'view', 'create', 'update', 'admin', 'delete', 'maintain'),
                'expression' => 'UserIdentity::hasRole("superadmin")',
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
		$this->menu[] = array('label' => 'List Knowledgebase', 'visible' => ($thisview != 'index'), 'url' => array('index'));
		$this->menu[] = array('label' => 'Create Knowledgebase', 'visible' => ($thisview != 'create' && UserIdentity::hasRole("admin")), 'url' => array('create'));
		// if a model instance is passed, we offer view, update, delete
		if ($model) {
			$this->menu[] = array('label' => 'View Knowledgebase', 'visible' => ($thisview != 'view'), 'url' => array('view', 'id' => $model->knowledgebase_id));
			$this->menu[] = array('label' => 'Update Knowledgebase', 'visible' => ($thisview != 'update' && UserIdentity::hasRole("admin")), 'url' => array('update', 'id' => $model->knowledgebase_id));
			$this->menu[] = array('label' => 'Delete Knowledgebase', 'visible' => (UserIdentity::hasRole("admin")), 'url' => '#', 'linkOptions' => array('submit' => array('delete', 'id' => $model->knowledgebase_id), 'confirm' => 'Are you sure you want to delete this item?'));
		}
		$this->menu[] = array('label' => 'Maintain Knowledgebase', 'visible' => ($thisview != 'maintain' && UserIdentity::hasRole("admin")), 'url' => array('maintain'));
		$this->menu[] = array('label' => 'Manage Knowledgebase', 'visible' => ($thisview != 'admin' && UserIdentity::hasRole("admin")), 'url' => array('admin'));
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
		$model = new Knowledgebase;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if (isset($_POST['Knowledgebase'])) {
			$model->attributes = $_POST['Knowledgebase'];
			if ($model->save())
				$this->redirect(array('view', 'id' => $model->knowledgebase_id));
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

		if (isset($_POST['Knowledgebase'])) {
			$model->attributes = $_POST['Knowledgebase'];
			if ($model->save())
				$this->redirect(array('view', 'id' => $model->knowledgebase_id));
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
	public function actionIndex($mode=null)
	{
		$criteria = new CDbCriteria;
		$ai = new AiService;
		if ($mode == 'orphant') {
			$criteria = $ai->getKbOrphantCriteria('projects');
			$this->addMessage("Orphants", "info");
		}
		$dataProvider = new CActiveDataProvider('Knowledgebase', ['criteria' => $criteria]);
		$this->render('index', array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Lists all models.
	 */
	public function actionMaintain($cmd = null, $details = null)
	{
		// get the three categories in the analysis using the 
		$ai = new AiService;
		$renewal_criteria = $ai->getKbRenewalCriteria('projects', 'change_date');
		$missing_criteria = $ai->getKbMissingCriteria('projects');
		$orphant_criteria = $ai->getKbOrphantCriteria('projects');

		$detailsProvider = null;
		if ($details == 'missing_projects') {
			$detailsProvider = new CActiveDataProvider('Projects', ['criteria' => $missing_criteria]);
		}
		if ($details == 'renewal_projects') {
			$detailsProvider = new CActiveDataProvider('Projects', ['criteria' => $renewal_criteria]);
		}

		// this is a basic cmd handler
		if ($cmd) {
			$ai->verbose = false;

			// delete orphaneted entries
			if ($cmd == 'clean') {
				$items = KnowledgeBase::model()->findAll($orphant_criteria);
				foreach ($items as $model) {
					if ($model) {
						echo "Deleting $model->knowledgebase_id for project $model->src_id of type $model->model\n";
						$model->delete();
					}
				}
			}
			// generte missing entries
			if ($cmd == 'update') {
				$ai->createKbGeneric();
			}
			
			// renew old entries
			if ($cmd == 'renew') {
				$ai->createKbGeneric(50, 'projects', null, $renewal_criteria);
			}
		}

		// compute widgets numbers after processing the commands such as update or renewal
		$orphant_count = KnowledgeBase::model()->count($orphant_criteria);
		$missing_count = Projects::model()->count($missing_criteria);
		$renewal_count = Projects::model()->count($renewal_criteria);

		$this->render('maintain', [
			'orphant_count' => $orphant_count,
			'missing_count' => $missing_count,
			'renewal_count' => $renewal_count,
			'detailsProvider' => $detailsProvider,
		]);
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model = new Knowledgebase('search');
		$model->unsetAttributes();  // clear any default values
		if (isset($_GET['Knowledgebase']))
			$model->attributes = $_GET['Knowledgebase'];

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
		$model = Knowledgebase::model()->findByPk($id);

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
		if (isset($_POST['ajax']) && $_POST['ajax'] === 'knowledgebase-form') {
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
