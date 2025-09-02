<?php

/**
 * class MachinesController
 */
class MachinesController extends Controller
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
                'actions' => ['index', 'view', 'technicalCharts', 'operationalCharts'],
                'expression' => 'UserIdentity::hasRole("viewer")',
            ),
            array(
                'allow',
                'actions' => ['create', 'update', 'admin'],
                'expression' => 'UserIdentity::hasRole(["plantmanager", "digicoordinator", "industrialengineer"])',
            ),
            array(
                'allow',
                'actions' => ['create', 'update', 'admin'],
                'expression' => 'UserIdentity::MachineOwnerAccessRule("plantmanager")',
            ),
            array(
                'allow',
                'actions' => ['download', 'iiot'],
				'expression' => 'UserIdentity::hasRole(["digimanager","digicoordinator"])',
            ),
            array(
                'allow', // allow the "temporary" role access to the create function
                'actions' => ['create'],
                'expression' => ['TemporaryUsersAccessRules', 'validateAccess'],
            ),
            array(
                'allow', // allow admin user to perform 'admin' and 'delete' actions
                'actions' => ['delete'],
                'expression' => 'UserIdentity::hasRole("admin")',
            ),
            array(
                'deny', // deny all users
                'users' => ['*'],
            ),
        );
    }

    /**
     * Lists default machines page
     */
    public function actionIndex()
    {
        $divisionFilter = $_GET['divisionFilter'] ?? 'all';
        if ($divisionFilter == '') $divisionFilter = 'all';
        $activityFilter = $_GET['activityFilter'] ?? '';

        // If there is no division filter or activity filter set, or the division filter is set to All, we return all plants
        if (!$activityFilter) { 
            // we exclude hygiene plants from overview 
            $dataProvider = new CActiveDataProvider('Plants', ['criteria' => Plants::filter($divisionFilter, Plants::plant)->addCondition('parent_plants_id!=98')]);
        } elseif (isset($activityFilter)) {
            // Searching for the production technologies that belong to the production activity filter set
            // It is more performance efficient to make smaller queries, rather than one bigger join
            $productionTechnologiesIds = Yii::app()->db->createCommand()
                ->select('production_technology_id')
                ->from('production_technologies')
                ->where(['like', 'production_activity', '%' . $activityFilter . '%'])
                ->queryColumn();

            $plantsForProdTecnologies = Yii::app()->db->createCommand()
                ->selectDistinct('plant_id')
                ->from('machines')
                ->where(['in', 'production_technology_id', $productionTechnologiesIds])
                ->queryColumn();

            $criteria = Plants::filter($divisionFilter);
            $criteria->addInCondition('id', $plantsForProdTecnologies);

            $criteria->order = 'name ASC';

            $dataProvider = new CActiveDataProvider(Plants::model()->active(), array(
                'criteria' => $criteria,
                'pagination' => array(
                    'pageSize' => 10,
                ),
            ));
        }

        $this->render('index', array(
            'dataProvider' => $dataProvider,
        ));
    }

    /**
     * Displays a particular model.
     *
     * @param integer $id the ID of the model to be displayed
     */
    public function actionView($id)
    {
        $this->render('view', array(
            'model' => $this->loadModel($id),
        ));
    }

    /**
     * Give access to the download page for machine Tags
     */
    public function actionDownload()
    {
        $dataProvider = new CActiveDataProvider('Machines', [
            'pagination' => ['pageSize' => 1000],
        ]);
        // upload the file if requested
        if (isset($_GET["upload"])) {
            $json = Machines::getMachineTags($dataProvider);
            if (AzureService::uploadStorageAccount("gpdatastorage", "zuehlke/iiot/config/machines.dev.json", json_encode($json)))
                $this->addMessage('Upload Successul');
            else
                $this->addMessage('Upload Failed');
        }
        $this->render('download', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Give access to the download page for machine Tags
     */
    public function actionIiot()
    {
        $this->render('iiot');
    }

    /**
     * Creates a new model.
     * If creation is successful, the browser will
     * be redirected to the 'view' page.
     */
    public function actionCreate()
    {
        $model = new Machines;
        $machineDetailsModel = new MachineDetails;

        if (isset($_POST['Machines'])) {
            $model->attributes = $_POST['Machines'];
            $machineDetailsModel->attributes = $_POST['MachineDetails'];

            // Validating both models here to show errors(if any) in form page
            $isValid = $model->validate();
            $isValid = $machineDetailsModel->validate() && $isValid;

            if ($isValid) {
                try {
                    if ($model->save(false)) {
                        $machineDetailsModel->machines_id = $model->machine_id;
                        $machineDetailsModel->save(false);
                        Yii::log('Created machine with id  ' . $model->machine_id, 'info', 'activity.Machines');

                        // Functionality used for the temporary user to be redirected in the same page
                        if (isset($_POST['workflow']) && $_POST['workflow'] === 'create') {
                            $this->redirect(['create']);
                        } else {
                            $this->redirect(array('view', 'id' => $model->machine_id));
                        }
                    }
                } catch (Exception $e) {
                    Yii::log('Create machine failed with error: ' . $e->getMessage(), 'error', 'activity.Machines');
                    $this->render('../site/error');

                    return;
                }
            }
        }

        $this->render('create', array(
            'model' => $model,
            'machineDetailsModel' => $machineDetailsModel,
        ));
    }

    /**
     * Updates a particular model.
     * If update is successful, the browser will
     * be redirected to the 'view' page.
     *
     * @param integer $id the ID of the model to be updated
     */
    public function actionUpdate($id)
    {
        $model = $this->loadModel($id);

        if (isset($_POST['Machines'])) {
            $_POST['Machines']['updated_at'] = date("Y-m-d H:i:s", time());

            try {
                $model->attributes = $_POST['Machines'];

                if ($model->save()) {
                    Yii::log('Updated machine with id  ' . $id, 'info', 'activity.Machines');
                    $this->redirect(array('view', 'id' => $id));
                }
            } catch (Exception $e) {
                Yii::log('Update machine failed with error: ' . $e->getMessage(), 'error', 'activity.Machines');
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
     * If deletion is successful, the browser will
     * be redirected to the 'admin' page.
     *
     * @param integer $id the ID of the model to be deleted
     */
    public function actionDelete($id)
    {
        $transaction = Yii::app()->db->beginTransaction();
        try {
            $this->loadModel($id)->delete();
            $transaction->commit();
            Yii::log('Delete machine with id  ' . $id, 'info', 'activity.Machines');
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::log('Delete machine failed with error: ' . $e->getMessage(), 'error', 'activity.Machines');
            $this->render('../site/error');

            return;
        }

        // if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
        if (!isset($_GET['ajax'])) {
            $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : ['admin']);
        }
    }

    /**
     * Returns the data model based on the primary key given in the GET variable.
     * If the data model is not found, an HTTP exception will be raised.
     *
     * @param integer $id the ID of the model to be loaded
     * @return Machines the loaded model
     * @throws CHttpException
     */
    public function loadModel($id)
    {
        $model = Machines::model()->findByPk($id);

        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }

        return $model;
    }

    /**
     * Manages all models.
     */
    public function actionAdmin()
    {
        $model = new Machines('search');
        $model->unsetAttributes();

        if (isset($_GET['Machines'])) {
            $model->attributes = $_GET['Machines'];
        }

        $this->render('admin', array(
            'model' => $model,
        ));
    }

    /**
     * Method used to display the technical chart in "Machines Chart" page
     *
     * @return void
     */
    public function actionTechnicalCharts()
    {
        $this->layout = '//layouts/column1';
        $machinesService = new MachinesService;

        // columns from plants table
        $divisionFilter = $_GET['division'] ?? '';
        $businessUnitFilter = $_GET['businessUnit'] ?? '';
        $regionFilter = $_GET['region'] ?? '';
        $plantIdFilter = $_GET['plantId'] ?? '';

        // columns from machines table
        $controlTypeFilter = $_GET['controlType'] ?? '';
        $camSystemFilter = $_GET['camSystem'] ?? '';
        $windowsVersionFilter = $_GET['windowsVer'] ?? '';
        $dncConnectedFilter = $_GET['dncConnected'] ?? '';

        // columns from machine_details table
        $yearFilter = $_GET['year'] ?? '';

        $machinesWithPlantData = Yii::app()->db->createCommand()
            ->select('m.machine_name, md.avg_yearly_maintenance_cost, m.fabrication_year')
            ->from('machines m')
            ->join('plants pl', 'pl.id = m.plant_id')
            ->join('machine_details md', 'md.machines_id = m.machine_id');

        if ($divisionFilter) {
            // get the list of applicable plants_ids
            $plants = Plants::filterColumn($divisionFilter, 'id', Plants::plant);
            if (count($plants)>0)
                $machinesWithPlantData->andWhere(['in', 'm.plant_id', $plants]);
        }

        if ($businessUnitFilter) {
            // get the list of applicable plants_ids
            $plants = Plants::filterColumn($businessUnitFilter, 'id', Plants::plant);
            if (count($plants)>0)
                $machinesWithPlantData->andWhere(['in', 'm.plant_id', $plants]);
        }

        if ($regionFilter) {
            $machinesWithPlantData->andWhere("pl.region = '" . $regionFilter . "'");
        }

        if ($plantIdFilter) {
            $machinesWithPlantData->andWhere("pl.id = '" . $plantIdFilter . "'");
        }

        // Querying the machine table
        if ($controlTypeFilter) {
            $machinesWithPlantData->andWhere("m.control_type LIKE '%" . $controlTypeFilter . "%'");
        }

        if ($camSystemFilter) {
            $machinesWithPlantData->andWhere("m.cam_system LIKE '%" . $camSystemFilter . "%'");
        }

        if ($windowsVersionFilter) {
            $machinesWithPlantData->andWhere("m.windows_version LIKE '%" . $windowsVersionFilter . "%'");
        }

        if ($dncConnectedFilter) {
            $machinesWithPlantData->andWhere("m.is_dnc_connected = '" . $dncConnectedFilter . "'");
        }

        // Querying the machine details table
        if ($yearFilter) {
            $machinesWithPlantData->andWhere("md.year = '" . $yearFilter . "'");
        }

        $queryResult = $machinesWithPlantData->queryAll();
        $machinesForChart = $machinesService->processDataForIndexPageChart($queryResult);

        $this->render('technicalCharts', [
            'machinesService' => $machinesService,
            'machinesForChart' => $machinesForChart,
        ]);
    }

    /**
     * Method used to display the operation chart in "Machines Chart" page
     *
     * @return void
     */
    public function actionOperationalCharts()
    {
        $this->layout = '//layouts/column1';
        $machinesService = new MachinesService;
        $machineDetailsService = new MachineDetailsService;

        // columns from plants table
        $divisionFilter = $_GET['division'] ?? '';
        $businessUnitFilter = $_GET['businessUnit'] ?? '';
        $regionFilter = $_GET['region'] ?? '';
        $plantIdFilter = $_GET['plantId'] ?? '';

        // columns from machines table
        $depreciationTimeFilter = $_GET['deprecTime'] ?? '';
        $bookedValueFilter = $_GET['bookedValue'] ?? '';
        $originalCapexFilter = $_GET['original_capex'] ?? '';
        $avgMaintenanceCostFilter = $_GET['avg_maintenance_cost'] ?? '';

        // columns from machine_details table
        $yearFilter = $_GET['year'] ?? '';

        $machinesWithPlantData = Yii::app()->db->createCommand()
            ->select('m.machine_name, md.avg_yearly_maintenance_cost, m.fabrication_year')
            ->from('machines m')
            ->join('machine_details md', 'md.machines_id = m.machine_id')
            ->join('plants pl', 'pl.id = m.plant_id');

        if ($divisionFilter) {
            // get the list of applicable plants_ids
            $plants = Plants::filterColumn($divisionFilter, 'id', Plants::plant);
            if (count($plants)>0)
                $machinesWithPlantData->andWhere(['in', 'm.plant_id', $plants]);
        }

        if ($businessUnitFilter) {
            // get the list of applicable plants_ids
            $plants = Plants::filterColumn($businessUnitFilter, 'id', Plants::plant);
            if (count($plants)>0)
                $machinesWithPlantData->andWhere(['in', 'm.plant_id', $plants]);
        }

        if ($regionFilter) {
            $machinesWithPlantData->andWhere("pl.region = '" . $regionFilter . "'");
        }

        if ($plantIdFilter) {
            $machinesWithPlantData->andWhere("pl.id = '" . $plantIdFilter . "'");
        }

        // Querying the machine table
        if ($depreciationTimeFilter) {
            $machinesWithPlantData->andWhere($machineDetailsService->returnDepreciationTimeQuery($depreciationTimeFilter));
        }

        if ($bookedValueFilter) {
            $machinesWithPlantData->andWhere($machineDetailsService->returnBookedValueQuery($bookedValueFilter));
        }

        if ($originalCapexFilter) {
            $machinesWithPlantData->andWhere($machinesService->returnOriginalCapexQuery($originalCapexFilter));
        }

        if ($avgMaintenanceCostFilter) {
            $machinesWithPlantData->andWhere($machineDetailsService->returnAvgMaintenanceCostQuery($avgMaintenanceCostFilter));
        }

        // Querying the machine details table
        if ($yearFilter) {
            $machinesWithPlantData->andWhere("md.year = '" . $yearFilter . "'");
        }

        $queryResult = $machinesWithPlantData->queryAll();
        $machinesForChart = $machinesService->processDataForIndexPageChart($queryResult);

        $this->render('operationalCharts', [
            'machinesService' => $machinesService,
            'machinesForChart' => $machinesForChart,
        ]);
    }
}
