<?php

/**
 * CapexProjectsController class
 */
class CapexProjectsController extends Controller
{
    public $layout = '//layouts/column2';

    /**
     * Filtering access to actions based on user roles
     *
     * @return array action filters
     */
    public function filters()
    {
        return array(
            'accessControl',
            'postOnly + delete',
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
                'allow', // allow authenticated user the following actions
                'actions' => [''],
                'users' => ['@'],
            ),
            array(
                'allow', // allow the role viewer to form
                'actions' => ['index', 'view', 'dynamicPlants', 'createMonthly', 'capexPlants', 'createFiveYears', 'fillMonthlyForm', 'approvalFilter', 'createYearly', 'cancel', 'finish'],
                'expression' => 'UserIdentity::hasRole("viewer")',
            ),
            array(
                'allow',
                'actions' => ['update', 'delete', 'approve', 'reject'],
                'expression' => 'UserIdentity::hasRole("plantmanager")',
            ),
            array(
                'deny', // deny all users
                'users' => ['*'],
            ),
        );
    }

    /**
     * Method used to load an instance of the model
     *
     * @param integer $id
     * 
     * @return object
     */
    public function loadModel(int $id): object
    {
        $model = CapexProjects::model()->findByPk($id);

        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }

        return $model;
    }

    /**
     * Method used to generate the main page for the
     * CAPEX reporting functionality
     *
     * @return void
     */
    public function actionIndex(): void
    {
        $capexProjectsService = new CapexProjectsService;
        $data = $capexProjectsService->groupProjectsByPlant();

        $this->render('index', array(
            'data' => $data,
        ));
    }

    /**
     * Method used to generate the view for a single item
     *
     * @param integer $id
     *
     * @return void
     */
    public function actionView(int $id): void
    {
        $model = $this->loadModel($id);

        if ($model->approval_status === CapexProjectsService::CAPEX_STATUS_DOCUMENTATION_REVISION ) {
            $this->addMessage('<b>Warning!</b> Documentation needed for this project.');
        }
     
        $this->render('view', array(
            'model' => $model,
        ));
    }

    /**
     * Method used to render the view for the plant status page
     *
     * @return void
     */
    public function actionCapexPlants($filter = "all"): void
    {
        $capexProjectsService = new CapexProjectsService;
        $plantStatusData = $capexProjectsService->getPlantStatusData($filter);

        $this->render('capexPlants', array(
            'plantStatusData' => $plantStatusData,
            'filter' => $filter,
        ));
    }

    /**
     * Method used to create the monthly entries for CAPEX projects
     *
     * @param integer $id
     * 
     * @return void
     */
    public function actionCreateMonthly(int $id): void
    {
        $model = $this->loadModel($id);
        $capexBudgetModel = new CapexBudgets;

        if (isset($_POST['CapexProjects']) && isset($_POST['CapexBudgets'])) {
            $model->attributes = $_POST['CapexProjects'];
            $capexBudgetModel->attributes = $_POST['CapexBudgets'];

            $isValid = $model->validate();
            $isValid = $capexBudgetModel->validate() && $isValid;

            if ($isValid) {
                $transaction = Yii::app()->db->beginTransaction();

                try {
                    if ($model->save()) {
                        $capexBudgetModel->project_id = $model->capex_project_id;
                        $capexBudgetModel->save();
                        $transaction->commit();
                        Yii::log('Created capex monthly project entry with id  ' . $model->capex_project_id, 'info', 'activity.CapexMonthlyProject');

                        $this->redirect(array('view', 'id' => $model->capex_project_id));
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                    Yii::log('Created capex monthly project entry failed with error: ' . $e->getMessage(), 'error', 'activity.CapexMonthlyProject');

                    $this->render('../site/error');

                    return;
                }
            }
        }

        $this->render('createMonthly', array(
            'model' => $model,
            'capexBudgetModel' => $capexBudgetModel,
        ));
    }

    /**
     * Method used to render the view for the yearly CAPEX projects
     *
     * @return void
     */
    public function actionCreateYearly(): void
    {
        $dataProvider = new CActiveDataProvider('CapexProjects');
        $filter = isset($_GET['filter']) ? $_GET['filter'] : "";

        $this->render('createYearly', array(
            'dataProvider' => $dataProvider,
            'filter' => $filter,
        ));
    }

    /**
     * Method used to create the five year entries for CAPEX projects
     *
     * @return void
     */
    public function actionCreateFiveYears(): void
    {
        $model = new CapexProjects;
        $capexBudgetModel = new CapexBudgets;

        if (isset($_POST['CapexProjects']) && isset($_POST['CapexBudgets'])) {
            $model->attributes = $_POST['CapexProjects'];

            if (!empty($_POST['CapexProjects']['documentation_url'][1])) {
                // saving documentation url data as an json encoded string
                $model->documentation_url = json_encode($_POST['CapexProjects']['documentation_url'], true);
            } else {
                $model->documentation_url = '';
            }

            $model->approval_status = 'pending';
            $isValid = $model->validate();

            // We check for both estimated and year value by looking at the key which we manually set in the view
            foreach ($_POST['CapexBudgets']['estimated'] as $key => $estimated) {
                // reinstantiatin the model to perform the save
                $capexBudgetModel = new CapexBudgets;
                $capexBudgetModel->estimated = $estimated;
                $capexBudgetModel->year = $_POST['CapexBudgets']['year'][$key];
                $isValid = $capexBudgetModel->validate() && $isValid;

                // if individual model is valid, we add it into an array to save it
                if ($isValid) {
                    $capexBudgets[] = $capexBudgetModel;
                }
            }

            // Checking for validation of both models
            if ($isValid) {
                $transaction = Yii::app()->db->beginTransaction();
                try {
                    if ($model->save()) {
                        foreach ($capexBudgets as $budget) {
                            $budget->project_id = $model->capex_project_id;
                            $budget->save();
                        }

                        $transaction->commit();
                        Yii::log('Created capex monthly project entry with id  ' . $model->capex_project_id, 'info', 'activity.CapexMonthlyProject');

                        $this->redirect(array('view', 'id' => $model->capex_project_id));
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                    Yii::log('reated capex monthly project entry failed with error: ' . $e->getMessage(), 'error', 'activity.CapexMonthlyProject');

                    $this->render('../site/error');

                    return;
                }
            }
        }

        $this->render('createFiveYears', array(
            'model' => $model,
            'capexBudgetModel' => $capexBudgetModel,
        ));
    }

    /**
     * Method used to delete a Capex Project entry and the
     * Capex Budgets associated to it
     *
     * @param integer $id
     *
     * @return void
     */
    public function actionDelete(int $id): void
    {
        $transaction = Yii::app()->db->beginTransaction();

        try {
            // If deleting all associated budget entries is successful
            if (CapexBudgets::model()->deleteAll('project_id = :project_id', array(':project_id' => $id))) {
                // delete the project entity
                $this->loadModel($id)->delete();
                $transaction->commit();
                Yii::log('Deleted capex project entry with id  ' . $id . ' and all associated budget entries', 'info', 'activity.BookedHours');
            }
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::log('Deleted capex project entry failed with error: ' . $e->getMessage(), 'error', 'activity.BookedHours');

            $this->render('../site/error');

            return;
        }

        // if AJAX request, we should not redirect the browser
        if (!isset($_GET['ajax'])) {
            $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : ['index']);
        }
    }

    /**
     * Method used to update CapexProjects entries
     *
     * @param integer $id
     *
     * @return void
     */
    public function actionUpdate(int $id): void
    {
        $model = $this->loadModel($id);
        $capexService = new CapexProjectsService;
        $budgetEntries = $capexService->processBudgetEntriesForFrontend($model->budgets);
        $documentationUrls = $capexService->processDocumentationUrlsForFrontend($model->documentation_url);
        $documentationChanged = false;

        // If the project is cancelled or finished, we don't allow users to edit it and show a warning message
        if ($model->approval_status === CapexProjectsService::CAPEX_STATUS_CANCELLED) {
            $this->addMessage('<b>Warning!</b> The project has been cancelled and it cannot be edited.');
        }

        if ($model->approval_status === CapexProjectsService::CAPEX_STATUS_FINISHED) {
            $this->addMessage('<b>Warning!</b> The project has been marked as finished and it cannot be edited.');
        }

        if (isset($_POST['CapexProjects']) && isset($_POST['CapexBudgets'])) {
            $model->attributes = $_POST['CapexProjects'];
            
            if (!empty($_POST['CapexProjects']['documentation_url'][1])) {
                $documentationChanged = true;
                // saving documentation url data as an json encoded string
                $model->documentation_url = json_encode($_POST['CapexProjects']['documentation_url'], true);
            } else {
                $model->documentation_url = '';
            }

            if ($model->approval_status === CapexProjectsService::CAPEX_STATUS_DOCUMENTATION_REVISION && $documentationChanged) {
                $model->approval_status = CapexProjectsService::CAPEX_STATUS_DOCUMENTATION_READY;
            }

            if ($model->approval_status === CapexProjectsService::CAPEX_STATUS_EAPPROVAL_READY && isset($_POST['CapexProjects']['eapproval_number'])) {
                $model->approval_status = CapexProjectsService::CAPEX_STATUS_ACTIVE;
            } 

            $isValid = $model->validate();

            foreach ($_POST['CapexBudgets'] as $budgetEntry) {
                foreach ($budgetEntry as $entry) {
                    $capexBudget = CapexBudgets::model()->findByPk($entry['capex_budget_id']);
                    $capexBudget->attributes = $entry;
                    $isValid = $capexBudget->validate() && $isValid;
                    $capexBudgets[] = $capexBudget;
                }
            }

            // Checking for validation of both models
            if ($isValid) {
                $transaction = Yii::app()->db->beginTransaction();
                try {
                    if ($model->save()) {
                        foreach ($capexBudgets as $capexBudget) {
                            $capexBudget->project_id = $model->capex_project_id;
                            $capexBudget->save();
                        }
                        $transaction->commit();
                        Yii::log('Updated capex project entry with id  ' . $model->capex_project_id, 'info', 'activity.CapexMonthlyProject');

                        $this->redirect(array('view', 'id' => $model->capex_project_id));
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                    Yii::log('Updated capex project entry failed with error: ' . $e->getMessage(), 'error', 'activity.CapexMonthlyProject');

                    $this->render('../site/error');

                    return;
                }
            }
        }

        $this->render('update', array(
            'model' => $model,
            'budgetEntries' => $budgetEntries,
            'documentationUrls' => $documentationUrls,
        ));
    }

    /**
     * Method used to filter projects based on approval_status
     * Used in createYearly page
     *
     * @return void
     */
    public function actionApprovalFilter($filter = ""): void
    {
        if ($filter === '') {
            $dataProvider = new CActiveDataProvider('CapexProjects');
        } else {
            $dataProvider = new CActiveDataProvider('CapexProjects', array(
                'criteria' => array(
                    'condition' => "approval_status LIKE '%" . $filter . "%'",
                )));
        }

        $this->render('createYearly', array(
            'dataProvider' => $dataProvider,
            'filter' => $filter,
        ));
    }

    /**
     * Method used for projects approval
     *
     * @param integer $id
     *
     * @return void
     */
    public function actionApprove(int $id): void
    {
        $project = $this->loadModel($id);
        $capexProjectsService = new CapexProjectsService;
        $project->approval_status = $capexProjectsService->approvalProcessChangeStatus($project);
        $transaction = Yii::app()->db->beginTransaction();

        try {
            $project->save();
            $transaction->commit();
            Yii::log('Updated capex project approval_status with id  ' . $id, 'info', 'activity.CapexMonthlyProject');

            $this->redirect(['createYearly']);
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::log('Updated capex project entry failed with error: ' . $e->getMessage(), 'error', 'activity.CapexMonthlyProject');

            $this->render('../site/error');

            return;
        }
    }

    /**
     * Method used by users who have the "conrtoller" setting
     * to reject projects which do not contain documentation
     *
     * @param integer $id
     *
     * @return void
     */
    public function actionReject(int $id): void
    {
        $project = $this->loadModel($id);
        $project->approval_status = CapexProjectsService::CAPEX_STATUS_DOCUMENTATION_REVISION;
        $transaction = Yii::app()->db->beginTransaction();

        try {
            $project->save();
            $transaction->commit();
            Yii::log('Updated capex project approval_status with id  ' . $id, 'info', 'activity.CapexMonthlyProject');

            $this->redirect(['createYearly']);
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::log('Updated capex project entry failed with error: ' . $e->getMessage(), 'error', 'activity.CapexMonthlyProject');

            $this->render('../site/error');

            return;
        }
    }

    /**
     * Method used to cancel projects
     *
     * @param integer $id
     *
     * @return void
     */
    public function actionCancel(int $id): void
    {
        $project = $this->loadModel($id);
        $project->approval_status = CapexProjectsService::CAPEX_STATUS_CANCELLED;
        $transaction = Yii::app()->db->beginTransaction();

        try {
            $project->save();
            $transaction->commit();
            Yii::log('Updated capex project approval_status with id  ' . $id, 'info', 'activity.CapexMonthlyProject');

            $this->redirect(array('view', 'id' => $id));
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::log('Updated capex project entry failed with error: ' . $e->getMessage(), 'error', 'activity.CapexMonthlyProject');

            $this->render('../site/error');

            return;
        }
    }

    /**
     * Method used to mark a project as finished
     *
     * @param integer $id
     *
     * @return void
     */
    public function actionFinish(int $id): void
    {
        $project = $this->loadModel($id);
        $transaction = Yii::app()->db->beginTransaction();

        try {
            if ($project->approval_status !== CapexProjectsService::CAPEX_STATUS_CANCELLED) {
                $project->approval_status = CapexProjectsService::CAPEX_STATUS_FINISHED;
                $project->save();
            }
            $transaction->commit();
            Yii::log('Updated capex project approval_status with id  ' . $id, 'info', 'activity.CapexMonthlyProject');

            $this->redirect(array('view', 'id' => $id));
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::log('Updated capex project entry failed with error: ' . $e->getMessage(), 'error', 'activity.CapexMonthlyProject');

            $this->render('../site/error');

            return;
        }
    }
}
