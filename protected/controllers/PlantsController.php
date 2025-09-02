<?php

/**
 * PlantController Class
 */
class PlantsController extends Controller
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
            array('allow', // allow all users the following actions
                'actions' => [''],
                'users' => ['*'],
            ),
            array('allow', // allow authenticated user the following actions
                'actions' => [''],
                'users' => ['@'],
            ),
            array('allow', // allow the role viewer to perform
                'actions' => array('index', 'view', 'savings', 'savingsL1',
                    'savingsL2', 'savingsL2tag', 'savingsL2divtag', 'savingsL3', 'savingsL3Details',
                    'savingsCost', 'savingsDevelopment', 'siteCharter', 'siteCharter2', 'siteAssessment', 
                    'Kpitable', 'Kpimultitable', 'KpiTmotable', 'kpibars', 'lean', 'digi', 'StaffKpitable', 
                    'machineParkOverview', 'productsOverview', 'SavingsLx', 'scSavings', 'usecasesDashboard', 
                    'automationDashboard', 'keyProductsOverview'),
                'expression' => 'UserIdentity::hasRole("viewer")',
            ),
            array('allow',
                'actions' => ['savingsComparison'],
                'expression' => 'UserIdentity::hasRole(["leancoordinator","productionhead","globalcontroller"])',
            ),
            array('allow',
                'actions' => ['savingsByType', 'tmoPrep', 'tmo', 'tmoPrepAnalysis'],
                'expression' => 'UserIdentity::hasRole(["leancoordinator"])',
            ),
            array('allow',
                'actions' => ['updateSavingTargets', 'updateSavingAchievement', 'updateFofTargets'],
                'expression' => 'UserIdentity::hasRole(["performancemanager"])',
            ),
            array('allow', // allow admin user to perform 'admin' and 'delete' actions
                'actions' => array('create', 'update', 'admin', 'delete', 'updateSavingTargets', 'updateSavingAchievement', 
                    'UpdateCostTargets', 'savingsByType', 'buildLR', 'UpdateTmoSavingActual'),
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
		$this->menu[] = ['label' => 'List Plants', 'visible' => ($thisview != 'index'), 'url' => ['index']];
		$this->menu[] = ['label' => 'Create Plant', 'visible' => ($thisview != 'create' && UserIdentity::hasRole("admin")), 'url' => ['create']];
		// if a model instance is passed, we offer view, update, delete
		if ($model) {
			$this->menu[] = ['label' => 'View Plant', 'visible' => ($thisview != 'view'), 'url' => ['view', 'id' => $model->id]];

			$this->menu[] = ['label' => 'Update Plant', 'visible' => ($thisview != 'update' && UserIdentity::hasRole("admin")), 'url' => ['update', 'id' => $model->id]];
			$this->menu[] = ['label' => 'Delete Plant', 'visible' => (UserIdentity::hasRole("admin")), 'url' => '#', 
                'linkOptions' => ['submit' => ['delete', 'id' => $model->id], 'confirm' => 'Are you sure you want to delete this item?']];
        }
        $this->menu[] = ['label' => 'Build LR Tree', 'visible' => ($thisview != 'buildLR' && UserIdentity::hasRole("admin")), 'url' => ['buildLR']];
		$this->menu[] = ['label' => 'Manage Plants', 'visible' => ($thisview != 'admin' && UserIdentity::hasRole("admin")), 'url' => ['admin']];
		if ($model) {
            $this->menu[] = ['label' => 'Dashboards', 'itemOptions' => ['class' => 'nav-header']];
            $this->menu[] = ['label' => 'Site Savings', 'visible' => ($thisview != 'savingsLx'), 'url' => ['savingsLx', 'scope' => $model->id, 'group' => 'plant']];
            $this->menu[] = ['label' => 'Lean Audit', 'visible' => ($thisview != 'lean'), 'url' => ['lean', 'id' => $model->id]];
            $this->menu[] = ['label' => 'Digi Assessment', 'visible' => ($thisview != 'digi'), 'url' => ['digi', 'id' => $model->id]];
            $this->menu[] = ['label' => 'Digitalization Dashboard', 'visible' => ($thisview != 'usecasesDashboard'), 'url' => ['usecasesDashboard', 'id' => $model->id]];
            $this->menu[] = ['label' => 'Automation Dashboard', 'visible' => ($thisview != 'automationDashboard'), 'url' => ['automationDashboard', 'id' => $model->id]];
            $this->menu[] = ['label' => 'Site Charter', 'visible' => ($thisview != 'sitecharter'), 'url' => ['sitecharter', 'id' => $model->id]];
            $this->menu[] = ['label' => 'Machine Park Overview', 'visible' => ($thisview != 'machineParkOverview'), 'url' => ['machineParkOverview', 'id' => $model->id, 'year' => 2020]];
            $this->menu[] = ['label' => 'Tech-Matrix Overview', 'visible' => ($thisview != 'productsOverview'), 'url' => ['productsOverview', 'id' => $model->id]];
        }

        $this->menu[] = ['label' => 'Savings', 'itemOptions' => ['class' => 'nav-header']];
        $this->menu[] = ['label' => 'Global Savings', 'visible' => ($thisview != 'savingsLx'), 'url' => ['savingsLx']];
        $this->menu[] = ['label' => 'Saving Projects', 'visible' => ($thisview != 'savings'), 'url' => ['savings']];
        $this->menu[] = ['label' => 'Cost Savings', 'visible' => ($thisview != 'savingscost'), 'url' => ['savingscost']];
    }

    /**
     * Displays a particular model.
     *
     * @param integer $id the ID of the model to be displayed
     *
     * @return void
     */
    public function actionView(int $id)
    {
        $this->render('view', array(
            'model' => $this->loadModel($id),
        ));
    }

    /**
     * Displays the site charter
     *
     * @param integer $id the ID of the model to be displayed
     *
     * @return void
     */
    public function actionSiteCharter(int $id)
    {
        $this->layout = '//layouts/column1';

        $this->render('siteCharter', array(
            'model' => $this->loadModel($id),
        ));
    }

    /**
     * Displays a site charter
     *
     * @param int $id
     *
     * @return void
     */
    public function actionSiteCharter2(int $id)
    {
        $this->layout = '//layouts/column1';

        $this->render('siteCharter2', array(
            'model' => $this->loadModel($id),
        ));
    }

    public function actionSiteAssessment(int $id)
    {
        $this->layout = '//layouts/column1';

        $this->render('siteAssessment', array(
            'model' => $this->loadModel($id),
        ));
    }

    public function actionUsecasesDashboard(int $id=8)
    {
        $this->layout = '//layouts/column1';

        $this->render('usecasesDashboard', array(
            'model' => $this->loadModel($id),
        ));
    }

    public function actionautomationDashboard(int $id=8)
    {
        $this->layout = '//layouts/column1';

        $this->render('automationDashboard', array(
            'model' => $this->loadModel($id),
        ));
    }

    public function actionSavings($filter = 'all')
    {
        $this->layout = '//layouts/column1';
        $dataProvider = Plants::filterDataProvider($filter, Plants::plant);

        $this->render('savings', array(
            'dataProvider' => $dataProvider,
            'filter' => $filter,
        ));
    }

    public function actionSavingsComparison($filter="all", $year=null)
    {
        $year = $year ?? Pmp::currentYear;
        $this->layout = '//layouts/column1';

        $plants = Plants::model()->findAll(Plants::filter($filter, Plants::plant));
            
        $this->render('savingsComparison', array(
            'plants' => $plants,
            'year' => $year,
            'filter' => $filter,
        ));
    }

    /**
     * Render a table view showing the savings by Division split into the project types
     */
    public function actionSavingsByType() {
        $this->layout = '//layouts/column1';
        $this->render('savingsByType');
    }

    public function actionScSavings()
    {
        $this->layout = '//layouts/column1';
        $dataProvider = new CActiveDataProvider('Plants', [
            'criteria' => [ 'condition' => 'orga_level_id = '.Plants::scregion]
        ]);
        
        $this->render('scsavings', array(
            'dataProvider' => $dataProvider,
        ));
    }


    /** Render an extrapolation of saving development over the next months
     *  @param $filter is string to be used with Plants::filter function 
     *  @param $project_types is an json array with the project types to be considered 
     *         (defaults to null meaning all project types)
     */ 
    public function actionSavingsDevelopment($filter = "all", $project_types = '[1,2,3,4]')
    {
        $this->layout = '//layouts/column1';

        // configure the $plant selection based on $filter and project types
        $criteria = Plants::filterJoin($filter, Plants::plant);
        if ($project_types) {
            $project_types = json_decode($project_types);
            $criteria->addInCondition('projects_types_id', $project_types);
        }

        $dataProvider = new CActiveDataProvider('Projects', [
            'criteria' => $criteria,
            'sort' => [ 'defaultOrder' => 'end_date ASC' ],
        ]);

        $this->render('savings_development', [
            'dataProvider' => $dataProvider,
            'filter' => $filter,
            'project_types' => $project_types,
        ]);
    }

    /**
     * The new approach to render savings in a "one view drilling"
     * @param $scope can be the plants id of any super unit according to Plants model
     * @param $group can be any allowed orga_level to group data for OR if it is a string "tag"
     * @param $project_types is a JSON-string that gives a list of project_types (aka programs)
     * @param $showmps if set to 0, the MPS plants are removed from the current scope
     */
    public function actionSavingsLx($scope=null, $group='division', $project_types = '', $showempty='0', $showmps='1')
    {
        $this->layout = '//layouts/column1';
        if ($project_types == '')
            $project_types = '[1,2,3,4,9]';         // this is the default setting, assumped either when omitting the parameter or passing an empty parameter
        if ($project_types)
            $project_types = json_decode($project_types);
        if ($scope && ctype_digit($scope)) {
            $plant = Plants::model()->findByPk($scope);
            $sql = "";
            if ($showmps == 0)
                $sql = ' AND purpose NOT LIKE "MPS"';
            $dataProvider = new CActiveDataProvider('Plants', [
                'criteria' => [
                    'condition' => 'active=1 AND lft>=:lft AND rgt<=:rgt AND orga_level_id=:orga_level'.$sql,
                    'params' => ['lft' => $plant->lft, 'rgt' => $plant->rgt, 'orga_level' => Plants::plant],
                ],
                ]);
            }
        else
        {
            $options['criteria'] = Plants::filter("all", Plants::plant);
            if ($showmps == 0)
                $options['criteria']->addCondition('purpose NOT LIKE "MPS"');
            $dataProvider = new CActiveDataProvider('Plants', $options);
        }

        $this->render('savingsLx', array(
            'dataProvider' => $dataProvider,
            'scope' => $scope,
            'group' => $group,
            'project_types' => $project_types,
            'showempty' => $showempty,
            'showmps' => $showmps,
        ));
    }

    public function actionSavingsL1($unit = "division", $project_types = null)
    {
        if ($project_types)
            $project_types = json_decode($project_types);
        $this->layout = '//layouts/column1';
        $dataProvider = Plants::filterDataProvider("all", Plants::plant);

        $this->render('savingsL1', array(
            'dataProvider' => $dataProvider,
            'unit' => $unit,
            'project_types' => $project_types,
        ));
    }

    /** We expect filters to be the string representing a division
     */
    public function actionSavingsL2($filter = "", $unit = "division")
    {
        $this->layout = '//layouts/column1';

        // filter for a specific division or BU
        if ($unit === 'division' || $unit === 'BU') {
            $dataProvider = Plants::filterDataProvider($filter, Plants::plant);
        } else {
            throw new CHttpException(404, 'The requested page does not exist.');
        }

        $this->render('savingsL2', array(
            'dataProvider' => $dataProvider,
            'unit' => $unit,
            'filter' => $filter,
        ));
    }

    /** We expect filters to be the string representing a BU by its name
     */
    public function actionSavingsL2tag($filter = "")
    {
        $this->layout = '//layouts/column1';
        // filter for a specific BU
        $dataProvider = Plants::filterDataProvider($filter, Plants::plant);

        $this->render('savingsL2tag', array(
            'dataProvider' => $dataProvider,
            'filter' => $filter,
        ));
    }

    /** We expect filters to be the string representing a BU by its name
     */
    public function actionSavingsL2divtag($filter = "")
    {
        $this->layout = '//layouts/column1';
        // filter for a specific division
        $dataProvider = Plants::filterDataProvider($filter, Plants::plant);

        $this->render('savingsL2divtag', array(
            'dataProvider' => $dataProvider,
            'filter' => $filter,
        ));
    }

    /** We expect filters to be the ID of a specific plant
     */
    public function actionSavingsL3($filter = "")
    {
        $this->layout = '//layouts/column1';

        // filter for a specific division
        $dataProvider = new CActiveDataProvider(Plants::model()->active(), array(
            'criteria' => array(
                'condition' => "id='" . $filter . "'",
            ),
        ));
        $model = $this->loadModel($filter);

        $this->render('savingsL3', array(
            'dataProvider' => $dataProvider,
            'model' => $model,
        ));
    }

    /** We expect filters to be the ID of a specific plant
     */
    public function actionSavingsL3Details($filter = "")
    {
        // emulate settings for compatibility with YtkMiniPager
        $filter = $_GET['id'] ?? $filter;

        $this->layout = '//layouts/column1';

        $model = $this->loadModel((int)$filter);
        // load all plants with the same company name (as they are belong to the same campus)
        $dataProvider = new CActiveDataProvider(Plants::model()->active(), array(
            'criteria' => array(
                'condition' => "longname='" . $model->longname . "'",
            ),
        ));

        $this->render('savingsL3Details', array(
            'dataProvider' => $dataProvider,
            'model' => $model,
        ));
    }

    public function actionSavingsCost($filter = "all", $project_types = "[1,2,3,4]")
    {
        $this->layout = '//layouts/column1';
        $dataProvider = Plants::filterDataProvider($filter, Plants::plant);
        if ($project_types) {
            $project_types = json_decode($project_types);
        }
        else
            $project_types = [];
        $this->render('savings_cost', array(
            'dataProvider' => $dataProvider,
            'filter' => $filter,
            'project_types' => $project_types,
        ));
    }

    public function actionKpitable($filter = "all")
    {
        $this->layout = '//layouts/column1';

        // show an analyzed filtered by divisions, if the filter is empty or matches no division we show all data
        $dataProvider = Plants::filterDataProvider($filter, Plants::plant, ['pagination' => ['pageSize' => 100]]);

        $this->render('kpitable', array(
            'dataProvider' => $dataProvider,
            'filter' => $filter,
        ));
    }

    public function actionKpimultitable($filter = "all")
    {
        $this->layout = '//layouts/column1';

        $dataProvider = Plants::filterDataProvider($filter, Plants::plant, ['pagination' => ['pageSize' => 100]]);

        $this->render('kpimultitable', array(
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionKpiTmotable()
    {
        $this->layout = '//layouts/column1';
        $filter = $_GET['filter'] ?? "";

        // show an analyzed filtered by divisions, if the filter is empty or matches no division we show all data
        $dataProvider = Plants::filterDataProvider($filter, Plants::plant, 
            ['pagination' => ['pageSize' => 100]]
        );

        $this->render('kpimonthtable', array(
            'dataProvider' => $dataProvider,
            'kpi_ids' => [Kpi::tmo_savings_actual, Kpi::tmo_savings_forecast],
        ));
    }

    public function actionTmoPrep($cmd='', $year=null, $month=null) {
        $this->layout = '//layouts/column1';

        // filter for a specific division
        $year = Pmp::currentYear;
        $dataProvider = new CActiveDataProvider(Plants::model(), [
            'criteria' => [
                'condition' => "active=1 AND orga_level_id=".Plants::plant,
                'order' => 'name ASC',
            ],
            'pagination' => [
                'pageSize' => 100,
            ],
        ]);

        // execute a data freeze if requested
        if ($cmd == 'compute_actual' && $year!=null && $month!=null && UserIdentity::hasRole(['admin'])) {
            // compute engine. This function performs a "data freeze for the savings (actual DoI5) 
            // and forecase (DoI1-4) from projects into two reserved KPIs namely Kpi::tmo_savings_actual and Kpi::tmo_savings_forecast
            $year = $year ?? date("Y");
            $month = $month ?? date("m");
            Yii::log("Create TMO KPIs for $month/$year", 'info', 'activity.PlantKpi');
            // loop through the plants
            foreach ($dataProvider->getData() as $data) {
                // get the monthly actual savings
                $value = $data->getTargetDoi5()/12;
                PlantKpi::setValue(Kpi::tmo_savings_actual, $data->id, $year, $month, $value);
                // get the monthly forecast
                $value = ($data->getTargetDoi1()+$data->getTargetDoi2()+$data->getTargetDoi3()+$data->getTargetDoi4())/12;
                PlantKpi::setValue(Kpi::tmo_savings_forecast, $data->id, $year, $month, $value);
            }
        }

        if ($cmd == 'monthly')
            $this->render('tmoPrepMonthly', array(
                // 'dataProvider' => $dataProvider,
                'year' => $year, 
            ));
        else
            $this->render('tmoPrep', array(
                'dataProvider' => $dataProvider,
                'year' => $year, 
            ));
    }

    public function actionTmoPrepAnalysis() {
        $this->layout = '//layouts/column1';
        $this->render('tmoProjectAnalysis', array(
        ));
    }

    public function actionStaffKpitable($filter = 'all')
    {
        $this->layout = '//layouts/column1';

        $dataProvider = Plants::filterDataProvider($filter, Plants::plant, ['pagination' => ['pageSize' => 100]]);

        $this->render('staffkpitable', array(
            'dataProvider' => $dataProvider,
            'filter' => $filter,
        ));
    }

    public function actionUpdateSavingTargets($filter = "", $year = null) {
        $this->updateTargets($filter, $year ?? Pmp::currentYear, Kpi::saving_target, 'Set Productivity Target', 'plants/updateSavingTargets');
    }

    public function actionUpdateSavingAchievement($filter = "", $year = null) {
        $this->updateTargets($filter, $year ?? Pmp::currentYear, Kpi::savings_achievement, 'Set Productivity Achievement', 'plants/updateSavingAchievement');
    }

    public function actionUpdateFofTargets($filter = "", $year = null) {
        $this->updateTargets($filter, $year ?? Pmp::currentYear, Kpi::fof_target, 'Set Factory of the Future Target', 'plants/updateFofTargets');
    }

    public function actionUpdateCostTargets($filter = "", $year = null) {
        $this->updateTargets($filter, $year ?? Pmp::currentYear, Kpi::cost_center_cost_target, 'Set Cost Target', 'plants/updateCostTargets');
    }

    public function actionUpdateTmoSavingActual($filter = "", $year = null) {
        $this->updateTargets($filter, $year ?? Pmp::lastYear, Kpi::tmo_savings_actual, 'TMO Savings Actual (Full Year)', 'plants/updateTmoSavingActual');
    }

    /**
     * As we can edit different targets, we have a parametric core handler function and multiple event handler driver functions
     * Target values for yearly savings are not a model in its own, we need to provide this
     * editor without a formal model.
     * @param $filter a proper value to filter with Plants::filter() method
     * @param $year the year for which to load/save target values
     * @param $kpi_id the id of the kpi that we want to edit, e.g. Kpi::saving_target (128), 129, or Kpi::fof_target (210)
     * @param $title the text to be displayed as headline of the page (h1 header)
     * @param $url the controller path in format 'controller/view' used for the filter buttons to configure search
     */
    protected function updateTargets($filter, $year, $kpi_id, $title, $url) {
        $this->layout = '//layouts/column1';
        $kpi = Kpi::model()->findByPk($kpi_id);
        if ($kpi === null)
            throw new CHttpException(404, "The requested KPI with id=$kpi_id is not in the database.");

        // create a low-level SQL statement to extract three columns for the batch update
        $sql =
            "SELECT plants.id, name as plant, kpi1.value as value, kpi1.id as plant_kpi_id from plants " .
            "LEFT JOIN `plant_kpi` kpi1 ON plants.id=kpi1.plants_id " .
            "WHERE plants.active=1 AND kpi1.month=0 AND kpi1.year=" . $year .
            " AND kpi_id=" . $kpi_id ;
        // append list of plants if applicable
        $plant_ids = Plants::filterColumn($filter, 'id', Plants::plant);
        if (count($plant_ids) > 0)
            $sql .=" AND plants.id IN (".implode(",", $plant_ids).")";
        $sql.= " ORDER BY plant ASC";

        $dataProvider = new CSqlDataProvider($sql, array(
            'totalItemCount' => 70,
            'sort' => array('attributes' => ['name']),
            'pagination' => false, //array('pageSize' => 100),  // switch off pagination rather than setting a large page
        ));

        // find out what has be been submitted by the grid editor
        if (isset($_POST['targets'])) {
            foreach ($_POST['targets']['plantkpi'] as $plant_kpi_id => $targets) {
                // save the updates of the kpi to the database
                $item = PlantKpi::model()->findByPk($plant_kpi_id);
                if (isset($item)) {
                    // if the respecitve kpi does not exist, we create one that matches the search pattern with the provided data value
                    if ($item->value != $targets) {
                        $item->value = $targets;
                        if (!$item->save())
                            $this->addMessage("Error while savings entry = '$targets' for plant $item->plants_id. Skipped.");
                    }
                }
            }
        }

        // Displays the view and records entries in a table
        $this->render('/plantkpi/batchSingleKpiByYear', array(
            'dataProvider' => $dataProvider, 
            'url' => $url, 'plants/updateSavingTargets',
            'title' => $title,
            'filter' => $filter,
            'kpi' => "$kpi->name" . (($kpi->shortname!="") ? " ($kpi->shortname)" : ""),
            'kpi_id' => $kpi_id, 
            'year' => $year, 
            'years' => range(2020, 2026))
        );            
    }


    public function actionKpibars()
    {
        $this->layout = '//layouts/column1';
        $kpi = isset($_GET['kpi']) ? $_GET['kpi'] : "1";

        $this->render('kpibars', array('kpi' => $kpi));
    }

    public function actionLean()
    {
        $this->layout = '//layouts/column1';
        $year = $_GET['year'] ?? 2023;
        $id = $_GET['id'] ?? 1;
        $filter = $_GET['filter'] ?? 'all';
        $model = $this->loadModel($id);

        $this->render('lean', array('model' => $model, 'year' => $year, 'filter' => $filter));
    }

    public function actionDigi()
    {
        $this->layout = '//layouts/column1';
        $year = $_GET['year'] ?? Pmp::currentYear;
        $id = $_GET['id'] ?? 1;
        $filter = $_GET['filter'] ?? 'all';
        $model = $this->loadModel($id);

        $this->render('digi', array('model' => $model, 'year' => $year, 'filter' => $filter));
    }

    /**
     * Creates a new model.
     * 
     * If creation is successful, the browser will be redirected to the 'view' page.
     */
    public function actionCreate()
    {
        $model = new Plants;

        if (isset($_POST['Plants'])) {
            $model->attributes = $_POST['Plants'];

            try {
                if ($model->save()) {
                    Yii::log('Created plant with id  ' . $model->id, 'info', 'activity.Plants');

                    // Functionality used for the temporary user to be redirected in the same page
                    if (isset($_POST['workflow']) && $_POST['workflow'] === 'create') {
                        $this->redirect(['create']);
                    }

                    $this->redirect(array('view', 'id' => $model->id));
                }
            } catch (Exception $e) {
                Yii::log('Create plant failed with error: ' . $e->getMessage(), 'error', 'activity.Plants');
                $this->render('../site/error');

                return;
            }
        }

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

        if (isset($_POST['Plants'])) {
            $model->attributes = $_POST['Plants'];

            try {
                if ($model->save()) {
                    Yii::log('Update plant with id  ' . $id, 'info', 'activity.Plants');
                    $this->redirect(array('view', 'id' => $model->id));
                }
            } catch (Exception $e) {
                Yii::log('Update plant failed with error: ' . $e->getMessage(), 'error', 'activity.Plants');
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
        $transaction = Yii::app()->db->beginTransaction();

        try {
            if (!Plants::model()->plantHasChildren($id)) {
                $this->loadModel($id)->delete();
                $transaction->commit();
                Yii::log('Delete plant with id: ' . $id, 'info', 'activity.Plants');
            } else {
                throw new CHttpException(401, 'Parent plants can only be deleted from the database.');
            }
        } catch (Exception $e) {
            $transaction->rollback();
            Yii::log('Delete plant failed with error: ' . $e->getMessage(), 'error', 'activity.Plants');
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
        // CAREFUL: this structure is properly parameterized but not used on the render engine for grouping by division, BU, region, or categorization!
        $dataProvider = new CActiveDataProvider(Plants::model()->active(), [
            'criteria' => [
                'order' => 'name ASC',
            ]
        ]);

        $this->render('index', array(
            'dataProvider' => $dataProvider,
        ));
    }

    /**
     * Rebuild LR Index
     */
    public function actionBuildLR()
    {
        Plants::buildLR($this);

        $this->redirect(['index']);
    }

    /**
     * Manages all models.
     */
    public function actionAdmin()
    {
        $model = new Plants('search');
        $model->unsetAttributes(); // clear any default values

        if (isset($_GET['Plants'])) {
            $model->attributes = $_GET['Plants'];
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
     * @return Plants the loaded model
     * 
     * @throws CHttpException
     */
    public function loadModel(int $id)
    {
        $model = Plants::model()->findByPk($id);
        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }

        return $model;
    }

    /**
     * Performs the AJAX validation.
     * 
     * @param Plants $model the model to be validated
     */
    protected function performAjaxValidation($model)
    {
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'plants-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }
    }

    /**
     * Method used to render the "Machines Park Overview" view
     *
     * @param string $id
     * @param string $technologyId
     *
     * @return void
     */
    public function actionMachineParkOverview(string $id = "", string $technologyId = "")
    {
        $this->layout = '//layouts/column1';
        $yearFilter = $_GET['year'] ?? '';
        $model = $this->loadModel($id);
        $machinesModel = new Machines;
        $machinesService = new MachinesService;
        $machines = $machinesModel->getAllMachinesForPlants($id, $technologyId, $yearFilter);
        $machinesUtilizedHours = $machinesService->getUtilizedHoursForChart($machines);
        $machinesAge = $machinesService->getAgeForChart($machines);
        $machinesDepreciation = $machinesService->getDepreciationForChart($machines);
        $machinesCapexValue = $machinesService->getCapexValueForChart($machines);
        $machinesMaintenanceValue = $machinesService->getMaintenanceForChart($machines);

        $this->render('machineParkOverview', array(
            'model' => $model,
            'machinesUtilizedHours' => $machinesUtilizedHours,
            'machinesAge' => $machinesAge,
            'machinesDepreciation' => $machinesDepreciation,
            'machinesCapexValue' => $machinesCapexValue,
            'machinesMaintenanceValue' => $machinesMaintenanceValue,
            'technologyId' => $technologyId,
            'yearFilter' => $yearFilter,
        )); 
    }

    /**
     * Method used to render Products Overview" view"
     *
     * @param string $id
     * @param string $technologyId
     *
     * @return void
     */
    public function actionProductsOverview(string $id = "", string $technologyId = "")
    {
        $this->layout = '//layouts/column1';
        
        $model = $this->loadModel($id);
        $productsService = new ProductsService;
        $productsModel = new Products;

        $products = $productsModel->getProductsForPlant($id);
        $productYearlyHours = $productsService->getProductYearlyHoursForChart($products);
        $productQuantities = $productsService->getProductQuantitiesForChart($products);
        
        // Due to the way the charts are rendered, it is best to send a dataset per case
        if (empty($technologyId)) {
            $productsForTechnologies = $productsModel->getProductsTechnologiesForPlant($id);
            $productTechnologies = $productsService->getProductTechnologiesForChart($productsForTechnologies);
        } else {
            $productsForTechnologies = $productsModel->getProductsTechnologiesForPlant($id, $technologyId);
            $productTechnologies = $productsService->getProductionTechnologiesForSimpleChart($productsForTechnologies);
        }

        $this->render('productsOverview', array(
            'model' => $model,
            'productTechnologies' => $productTechnologies,
            'productYearlyHours' => $productYearlyHours,
            'productQuantities' => $productQuantities,
            'technologyId' => $technologyId,
        ));
    }

    public function actionKeyProductsOverview() {
        $this->layout = '//layouts/column1';
        $this->render('keyProductsOverview', [
        ]);
    }
}
