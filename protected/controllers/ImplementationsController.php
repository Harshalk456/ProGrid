<?php

/**
 * ImplementationsController class
 */
class ImplementationsController extends Controller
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
			array('allow',  // allow all users 
				'actions' => [''],
				'users' => ['*'],
			),
			array('allow', // allow authenticated users
				'actions' => [''],
				'users' => ['@'],
			),
			array('allow', // user with role viewer can only read informations
				'actions' => array('index', 'byPlants', 'byUsecases', 'view',),
                'expression' => 'UserIdentity::hasRole("viewer")',
			),
			array('allow', // by default only admin users are to perform actions
				'actions' => array('create', 'clone', 'update', 'admin', 'delete',
					'createImplementation', 'CreateUsecaseByName', 'DeleteImplementation'),
                'expression' => 'UserIdentity::hasRole(["digicoordinator", "industrialengineer"])',
			),
			array('deny',  // deny all users
				'users' => ['*'],
			),
		);
	}
	
	/**
	 * This is transfered from UsecasesController to refactor the menu
	 * 
	 * @param $model: Optional parameter. Pass a model instance if the menu shall contain view, update, delete options 
	 */
	public function getMenu($model = null) {
		// get the name of the current action
		$thisview = $this->getAction()->id;
		// generate empty menu and append the standard options
		$this->menu = [];
		$this->menu[] = array('label' => 'List Implementations', 'visible' => ($thisview != 'index'), 'url' => ['index']);
		$this->menu[] = array('label' => 'Create Implementation', 'visible' => ($thisview != 'create' && UserIdentity::hasRole(["digicoordinator", "industrialengineer"])), 'url' => ['create']);
		// if a model instance is passed, we offer view, update, delete
		if ($model) {
			$this->menu[] = array('label' => 'Clone implementation', 'visible' => (UserIdentity::hasRole(["digicoordinator", "industrialengineer"])), 'url' => '#', 'linkOptions' => array('submit' => array('clone', 'id' => $model->implementations_id), 'confirm' => 'Are you sure you want to clone this item?'));
			$this->menu[] = array('label' => 'View Implementation', 'visible' => ($thisview != 'view'), 'url' => array('view', 'id' => $model->implementations_id));
			$this->menu[] = array('label' => 'Update Implementation', 'visible' => ($thisview != 'update' && UserIdentity::hasRole(["digicoordinator", "industrialengineer"])), 'url' => array('update', 'id' => $model->implementations_id));
			$this->menu[] = array('label' => 'Delete Implementation', 'visible' => (UserIdentity::hasRole(["digicoordinator", "industrialengineer"])), 'url' => '#', 'linkOptions' => array('submit' => array('delete', 'id' => $model->implementations_id), 'confirm' => 'Are you sure you want to delete this item?'));
		}
		$this->menu[] = array('label' => 'Manage Implementations', 'visible' => ($thisview != 'admin' && UserIdentity::hasRole(["digicoordinator", "industrialengineer"])), 'url' => ['admin']);
		// custom actions 
		$this->menu[] = array('label' => 'by Plant', 'visible' => ($thisview != 'byPlants'), 'url' => array('byPlants', 'id' => 1));
		$this->menu[] = array('label' => 'by Usecase', 'visible' => ($thisview != 'byUsecases'), 'url' => array('byUsecases', 'id' => 1));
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
		$model = new Implementations;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if (isset($_POST['Implementations'])) {
			$model->attributes = $_POST['Implementations'];
			if ($model->save()) {
				$url = $_GET['returnUrl'] ?? ['view', 'id' => $model->implementations_id];
				$this->redirect($url);
			}
		}

		$this->render('create', array(
			'model' => $model,
		));
	}

	/**
	 * Clone an existing model by creating a copy of all data and all usecases related to the source
	 * Afterwards, open the cloned instance in update editor
	 */
	public function actionClone($id)
	{
		// load the source
		$source_model = $this->loadModel($id);

		// clone the actual model
		$model = new Implementations;
		$model->attributes = $source_model->attributes;
		if (!$model->save())
			throw new CHttpException(400, "Invalid request. Item $id cannot be cloned.");

		// copy all related usecases
		foreach ($source_model->usecases as $uc) {
			$nuc = new UsecasesImplementations;
			$nuc->attributes = $uc->attributes;
			$nuc->implementations_id = $model->implementations_id;
			if (!$nuc->save())
				$this->addMessage('A connected usecases was not successfully cloned with the implemenation.', 'error');
		}

		// open the cloned model in update model
		$this->addMessage('Choose a new plant for this cloned object!');
		$this->redirect(array('update', 'id' => $model->implementations_id));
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

		if (isset($_POST['Implementations'])) {
			$model->attributes = $_POST['Implementations'];
			if ($model->save())
				$this->redirect(array('view', 'id' => $model->implementations_id));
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
		try {
            if (Implementations::model()->safeDelete($id)) {
                // Begin transaction
                $transaction = Yii::app()->db->beginTransaction();

                $this->loadModel($id)->delete();
                Yii::log('Deleted implementation with id ' . $id, 'info', 'activity.Implementation');
                // If transaction is successful, commit it
                $transaction->commit();

				if (!isset($_GET['ajax'])) {
					$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : ['admin']);
				}
            }
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::log('Delete implementation failed with error: ' . $e->getMessage(), 'error', 'activity.Implementation');
            $this->render('../site/error');

            return;
        }
	}

	/**
	 * Lists all models.
	 */
	public function actionIndex()
	{
		$dataProvider = new CActiveDataProvider('Implementations');
		$this->render('index', array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Lists implementations by plant.
	 */
	public function actionByPlants($id)
	{
		$model = Plants::model()->findByPk($id);
		if (!$model)
			throw new CHttpException(404, 'The requested plant cannot be found.');

		// $dataProvider = new CActiveDataProvider('Implementations');
		$this->render('byPlants', array(
			'model' => $model,
		));
	}

	/**
	 * Lists implementations by usecase.
	 */
	public function actionByUsecases($id)
	{
		$model = Usecases::model()->findByPk($id);
		if (!$model)
			throw new CHttpException(404, 'The requested plant cannot be found.');

		// $dataProvider = new CActiveDataProvider('Implementations');
		$this->render('byUsecases', array(
			'model' => $model,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model = new Implementations('search');
		$model->unsetAttributes();  // clear any default values
		if (isset($_GET['Implementations']))
			$model->attributes = $_GET['Implementations'];

		$this->render('admin', array(
			'model' => $model,
		));
	}

    /**
     * Controller method to create a new tag
     *
     * @param integer $id
     *
     * @return void
     */
    public function actionCreateImplementation(int $id)
    {
        if (isset($_POST['UsecasesImplementations'])) {
            // prevent duplicates
            $item = new UsecasesImplementations();
            $item->implementations_id = $id;
            $item->attributes = $_POST['UsecasesImplementations'];

            try {
                if ($item->save()) {
                    Yii::log('Create usecase implementation with id ' . $id, 'info', 'activity.Implementations');
				}
				else
				{
					$this->addMessage("Cannot save new Usecases in Implemenation $id");
				}
				$this->redirect(array('view', 'id' => $id));

            } catch (Exception $e) {
				Yii::log('Create usecase implementation failed with error: ' . $e->getMessage(), 'error', 'activity.Implementations');
				$this->addMessage("Cannot add usecase $id");
				$this->redirect(array('view', 'id' => $id));

                return;
            }
        }
	}

	/**
     * Controller method to create a usecase entry to given Implemenation by usecase name
     *
     * @param integer $id
     *
     * @return void
     */
    public function actionCreateUsecaseByName(int $id)
    {
		// did we receive the usecase name we need to search for
        if (isset($_POST['usecases'])) {
			// try to find the requested usecases in database to get its ID
			$usecase = Usecases::model()->findByAttributes(['name' => $_POST['usecases']]);
			if ($usecase == null) {
				Yii::log("Usecase not found", "warning");
				$this->addMessage("Usecase not found");
				$this->redirect(array('view', 'id' => $id));

			}
			Yii::log("Usecase found $usecase->usecases_id!", "warning");
            // prevent duplicates
            $item = new UsecasesImplementations();
            $item->implementations_id = $id;
            $item->usecases_id = $usecase->usecases_id;

            try {
                if ($item->save()) {
					Yii::log('Create usecase implementation with id ' . $id, 'info', 'activity.Implementations');
				}
                $this->redirect(array('view', 'id' => $id));
                
            } catch (Exception $e) {
                Yii::log('Create usecase implementation failed with error: ' . $e->getMessage(), 'error', 'activity.Implementations');
				$this->addMessage("Cannot add usecase $id");
				$this->redirect(array('view', 'id' => $id));

                return;
            }
        }
	}
		
	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer the ID of the model to be loaded
	 */
	public function loadModel($id)
	{
		$model = Implementations::model()->findByPk($id);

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
		if (isset($_POST['ajax']) && $_POST['ajax'] === 'implementations-form') {
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
