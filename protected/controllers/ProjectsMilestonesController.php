<?php

/**
 * ProjectsMilestonesController Class
 */
class ProjectsMilestonesController extends Controller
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
            array('allow', // allow all users (guest)
                'actions' => [''],
                'users' => ['*'],
            ),
            array('allow', // allow authenticated user to perform
                'actions' => ['index'],
                'users' => ['@'],
            ),
            array('allow', // allow the role *viewer*
                'actions' => ['index', 'view'],
                'expression' => 'UserIdentity::hasRole("viewer")',
            ),
            array('allow', // unconditional access for lean manager , to be changed to homeplant restrictions
                'actions' => ['delete', 'create', 'update'],
                'expression' => 'UserIdentity::hasRole(["leanmanager","projectmanager","digicoordinator","leancoordinator"])',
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
        $model = new ProjectsMilestones;

        // Uncomment the following line if AJAX validation is needed
        // $this->performAjaxValidation($model);

        if (isset($_POST['ProjectsMilestones'])) {

            if (empty($_POST['ProjectsMilestones']['expected'])) {
                $_POST['ProjectsMilestones']['expected'] = $_POST['ProjectsMilestones']['target'];
            }

            $model->attributes = $_POST['ProjectsMilestones'];

            try {
                if ($model->save()) {
                    // update change date in related project after saving the milestone
                    $project = Projects::model()->findByPk($model->project_id);
                    $project->change_date = date("Y-m-d");

                    if (!$project->save()) {
                        Yii::log('Failed to update Projects::change_date as its model is invalid');
                    }

                    Yii::log('Create projectMilestone with id ' . $model->id, 'info', 'activity.ProjectsMilestones');

                    if (isset($_POST['workflow']) && $_POST['workflow'] == 'create') {
                        $this->redirect(array('create', 'project_id' => $model->project_id, 'milestone_no' => $model->milestone_no + 1));
                    } else {
                        $this->redirect(isset($_GET['returnUrl']) ? $_GET['returnUrl'] : array('Projects/view', 'id' => $model->project_id));
                    }
                }
            } catch (Exception $e) {
                Yii::log('Create projectMilestone failed with error: ' . $e->getMessage(), 'error', 'activity.ProjectsMilestones');
                $this->render('../site/error');

                return;
            }
        }

        // copy data from possible passed values as default values
        if (isset($_GET['project_id'])) {
            $model->project_id = $_GET['project_id'];
        }

        if (isset($_GET['milestone_no'])) {
            $model->milestone_no = $_GET['milestone_no'];
        }

        $model->changed = date("Y-m-d");

        $this->render('create', array(
            'model' => $model,
        ));
    }

    /**
     * Updates a particular model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id the ID of the model to be updated
     */
    public function actionUpdate(int $id)
    {
        $model = $this->loadModel($id);

        if (isset($_POST['ProjectsMilestones'])) {
            $model->attributes = $_POST['ProjectsMilestones'];

            try {
                if ($model->save()) {
                    // update change date in related project after saving the milestone
                    $project = Projects::model()->findByPk($model->project_id);
                    $project->change_date = date("Y-m-d");

                    if (!$project->save()) {
                        Yii::log('Failed to update the projects change_date');
                    }

                    Yii::log('Update projectMilestone with id ' . $id, 'info', 'activity.ProjectsMilestones');

                    $this->redirect(isset($_GET['returnUrl']) ? $_GET['returnUrl'] : array('Projects/view', 'id' => $model->project_id));
                }
            } catch (Exception $e) {
                Yii::log('Update projectMilestone failed with error: ' . $e->getMessage(), 'error', 'activity.ProjectsMilestones');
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
     * @param integer $id the ID of the model to be deleted
     */
    public function actionDelete(int $id)
    {
        $transaction = Yii::app()->db->beginTransaction();

        try {
            $this->loadModel($id)->delete();
            Yii::log('Deleted projectMilestone with id ' . $id, 'info', 'activity.ProjectsMilestones');
            // If transaction is successful, commit it
            $transaction->commit();
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::log('Delete project failed with error: ' . $e->getMessage(), 'error', 'activity.ProjectsMilestones');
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
        $dataProvider = new CActiveDataProvider('ProjectsMilestones');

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

        $model = new ProjectsMilestones('search');
        $model->unsetAttributes(); // clear any default values

        if (isset($_GET['ProjectsMilestones'])) {
            $model->attributes = $_GET['ProjectsMilestones'];
        }

        $this->render('admin', array(
            'model' => $model,
        ));
    }

    /**
     * Returns the data model based on the primary key given in the GET variable.
     * If the data model is not found, an HTTP exception will be raised.
     * @param integer $id the ID of the model to be loaded
     * @return ProjectsMilestones the loaded model
     * @throws CHttpException
     */
    public function loadModel(int $id)
    {
        $model = ProjectsMilestones::model()->findByPk($id);

        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }

        return $model;
    }

    /**
     * Performs the AJAX validation.
     *
     * @param ProjectsMilestones $model the model to be validated
     */
    protected function performAjaxValidation(ProjectsMilestones $model)
    {
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'projects-milestones-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }
    }
}
