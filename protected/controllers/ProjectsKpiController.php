<?php

/**
 * ProjectsKpiController Class
 */
class ProjectsKpiController extends Controller
{
    /**
     * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
     * using two-column layout. we use a one column default value as we want to hide menus by default for this model
     */
    public $layout = '//layouts/column1';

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
            array('allow', // allow any users to perform
                'actions' => [''],
                'users' => ['*'],
            ),
            array('allow', // allow authenticated user to perform 'index' and 'view' actions
                'actions' => ['index', 'view'],
                'expression' => 'UserIdentity::hasRole("viewer")',
            ),
            array('allow', // unconditional access for lean manager , to be changed to homeplant restrictions
                'actions' => ['delete', 'create', 'update'],
                'expression' => 'UserIdentity::hasRole(["leanmanager","sustainabilitymanager","projectmanager","programmanager"])',
            ),
            array('allow', // allow admin user to perform 'admin' and 'delete' actions
                'actions' => ['admin'],
                'expression' => 'UserIdentity::hasRole("admin")',
            ),
            array('deny', // deny all users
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
		$this->menu[] = ['label' => 'List KPIs', 'visible' => ($thisview != 'index'), 'url' => ['index']];
		$this->menu[] = ['label' => 'Create Project KPI', 'visible' => ($thisview != 'create' && UserIdentity::hasRole(["leanmanager","programmanager","projectmanager"])), 'url' => ['create']];
    
		// if a model instance is passed, we offer view, update, delete
		if ($model) {
			$this->menu[] = ['label' => 'View Project KPI', 'visible' => ($thisview != 'view'), 'url' => ['view', 'id' => $model->id]];

			$this->menu[] = ['label' => 'Update Project KPI', 'visible' => ($thisview != 'update' && UserIdentity::hasRole(["leanmanager","programmanager","projectmanager"])), 'url' => ['update', 'id' => $model->id]];
			$this->menu[] = ['label' => 'Delete Project KPI', 'visible' => (UserIdentity::hasRole(["leanmanager","programmanager","projectmanager"])), 'url' => '#', 
                'linkOptions' => ['submit' => ['delete', 'id' => $model->id], 'confirm' => 'Are you sure you want to delete this item?']];

        }
        $this->menu[] = ['label' => 'Manage Project KPI', 'visible' => ($thisview != 'admin'), 'url' => ['admin'], 'visible' => UserIdentity::hasRole(["admin"])];
    }

    /**
     * Displays a particular model.
     *
     * @param integer $id the ID of the model to be displayed
     */
    public function actionView(int $id)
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
        $model = new ProjectsKpi;

        if (isset($_POST['ProjectsKpi'])) {
            $model->attributes = $_POST['ProjectsKpi'];

            try {
                if ($model->save()) {
                    // update change date in related project after saving the milestone
                    $project = Projects::model()->findByPk($model->projects_id);
                    $project->change_date = date("Y-m-d");

                    if (!$project->save()) {
                        Yii::log('Failed to update Projects::change_date as its model is invalid');
                    }

                    Yii::log('Create projectKpi with id ' . $model->id, 'info', 'activity.ProjectKpi');

                    if (isset($_POST['workflow']) && $_POST['workflow'] == 'create') {
                        $this->redirect(array('create', 'projects_id' => $model->projects_id));
                    } else {
                        $this->redirect(isset($_GET['returnUrl']) ? $_GET['returnUrl'] : array('Projects/view', 'id' => $model->projects_id));
                    }
                }
            } catch (Exception $e) {
                Yii::log('Create projectKpi failed with error: ' . $e->getMessage(), 'error', 'activity.ProjectKpi');
                $this->render('../site/error');

                return;
            }
        }

        // copy data from possible passed values as default values
        if (isset($_GET['projects_id'])) {
            $model->projects_id = $_GET['projects_id'];
        }

        $model->updated = date('Y-m-d');

        $this->render('create', array(
            'model' => $model,
        ));
    }

    /**
     * Updates a particular model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id the ID of the model to be updated
     */
    public function actionUpdate(int $id)
    {
        $model = $this->loadModel($id);

        // Uncomment the following line if AJAX validation is needed
        // $this->performAjaxValidation($model);

        if (isset($_POST['ProjectsKpi'])) {
            $model->attributes = $_POST['ProjectsKpi'];

            try {
                if ($model->save()) {
                    // update change date in related project after saving the milestone
                    $project = Projects::model()->findByPk($model->projects_id);
                    $project->change_date = date("Y-m-d");

                    if (!$project->save()) {
                        Yii::log('Failed to update the projects change_date');
                    }

                    Yii::log('Update projectKpi with id ' . $id, 'info', 'activity.ProjectKpi');

                    $this->redirect(isset($_GET['returnUrl']) ? $_GET['returnUrl'] : array('Projects/view', 'id' => $model->projects_id));
                }
            } catch (Exception $e) {
                Yii::log('Update projectKpi failed with error: ' . $e->getMessage(), 'error', 'activity.ProjectKpi');
                $this->render('../site/error');

                return;
            }
        }

        $this->render('update', array(
            'model' => $model,
        ));
    }

    /**
     * Deletes a particular model.
     * If deletion is successful, the browser will be redirected to the 'admin' page.
     *
     * @param integer $id the ID of the model to be deleted
     */
    public function actionDelete(int $id)
    {
        try {
            // Begin transaction
            $transaction = Yii::app()->db->beginTransaction();

            $this->loadModel($id)->delete();
            Yii::log('Deleted project kpi with id ' . $id, 'info', 'activity.ProjectKpi');
            // If transaction is successful, commit it
            $transaction->commit();
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::log('Delete project failed with error: ' . $e->getMessage(), 'error', 'activity.ProjectKpi');
            $this->render('../site/error');

            return;
        }

        // if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
        if (!isset($_GET['ajax'])) {
            $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : ['admin']);
        }
    }

    /**
     * Lists all models.
     */
    public function actionIndex()
    {
        $dataProvider = new CActiveDataProvider('ProjectsKpi');

        $this->render('index', array(
            'dataProvider' => $dataProvider,
        ));
    }

    /**
     * Manages all models.
     */
    public function actionAdmin()
    {
        $this->layout = '//layouts/column2';

        $model = new ProjectsKpi('search');
        $model->unsetAttributes(); // clear any default values

        if (isset($_GET['ProjectsKpi'])) {
            $model->attributes = $_GET['ProjectsKpi'];
        }

        $this->render('admin', array(
            'model' => $model,
        ));
    }

    /**
     * Returns the data model based on the primary key given in the GET variable.
     * If the data model is not found, an HTTP exception will be raised.
     *
     * @param integer $id the ID of the model to be loaded
     *
     * @return ProjectsKpi the loaded model
     *
     * @throws CHttpException
     */
    public function loadModel(int $id)
    {
        $model = ProjectsKpi::model()->findByPk($id);

        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }

        return $model;
    }

    /**
     * Performs the AJAX validation.
     *
     * @param ProjectsKpi $model the model to be validated
     */
    protected function performAjaxValidation(ProjectsKpi $model)
    {
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'projects-kpi-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }
    }
}
