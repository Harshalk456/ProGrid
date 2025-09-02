<?php

/**
 * ProductsController Class
 */
class ProductsController extends Controller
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
     * 
     * @return array access control rules
     */
    public function accessRules()
    {
        return array(
            array(
                'allow', // allow all users to perform 'index' and 'view' actions
                'actions' => [''],
                'users' => ['*'],
            ),
            array(
                'allow', // allow authenticated user
                'actions' => [''],
                'users' => ['@'],
            ),
            array(
                'allow', // allow the "temporary" role access to the create function
                'actions' => ['create'],
                'expression' => ['TemporaryUsersAccessRules', 'validateAccess'],
            ),
            array(
                'allow', // allow the role viewer to form
                'actions' => ['index', 'view', 'charts', 'prodTechnologies'],
                'expression' => 'UserIdentity::hasRole("viewer")',
            ),
            array(
                'allow', // allow the role viewer to form
                'actions' => ['report'],
                'expression' => 'UserIdentity::canSeeTechMatrixReport()',
            ),
            array(
                'allow', // allow the role plantmanager and industrial engineer to create/update/admin
                'actions' => ['create', 'update', 'admin'],
				'expression' => 'UserIdentity::hasRole(["plantmanager","industrialengineer"])',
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
     * Returns the data model based on the primary key given in the GET variable.
     * If the data model is not found, an HTTP exception will be raised.
     *
     * @param integer $id the ID of the model to be loaded
     *
     * @return Products the loaded model
     *
     * @throws CHttpException
     */
    public function loadModel(int $id)
    {
        $model = Products::model()->findByPk($id);

        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }

        return $model;
    }

    /**
     * Lists default products page
     */
    public function actionIndex()
    {
        $divisionFilter = $_GET['divisionFilter'] ?? 'all';
        if ($divisionFilter == '') $divisionFilter = 'all';
        $activityFilter = $_GET['activityFilter'] ?? '';

        // If there is no division filter or activity filter set, or the division filter is set to All, we return all plants
        if (!$activityFilter) { 
            $dataProvider = Plants::filterDataProvider($divisionFilter, Plants::plant);
        } elseif (isset($activityFilter)) {
            // Searching for the production technologies that belong to the production activity filter set
            // It is more performance efficient to make smaller queries, rather than one bigger join
            $productionTechnologiesIds = Yii::app()->db->createCommand()
                ->select('production_technology_id')
                ->from('production_technologies')
                ->where(['like', 'production_activity', '%' . $activityFilter . '%'])
                ->queryColumn();

            $plantsForProdTecnologies = Yii::app()->db->createCommand()
                ->selectDistinct('plants_id')
                ->from('booked_hours')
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
    public function actionView(int $id)
    {
        $plantService = new PlantService;

        $this->render('view', array(
            'data' => [
                'model' => $this->loadModel($id),
                'plantData' => $plantService->getPlantData($id),
            ],
        ));
    }

    /**
     * Creates a new model.
     * If creation is successful, the browser will
     * be redirected to the 'view' page.
     */
    public function actionCreate()
    {
        $model = new Products;
        $productPlantsModel = new ProductPlants;

        if (isset($_POST['Products'])) {
            $plantData = Plants::model()->findByPk($_POST['ProductPlants']['plant_id']);
            $model->attributes = $_POST['Products'];

            // Plant id field needs to be explicitly filled in
            $productPlantsModel->plant_id = $_POST['ProductPlants']['plant_id'];
            $productPlantsModel->attributes = $_POST['ProductPlants'];

            // Validating both models here to show errors(if any) in form page
            $isValid = $model->validate();
            $isValid = $productPlantsModel->validate() && $isValid;

            if ($isValid) {
                try {
                    // Don't run validation because it is already run once before
                    if ($model->save(false)) {
                        // Populate missing fields on model
                        $productPlantsModel->product_id = $model->id;
                        $productPlantsModel->save(false);

                        // Initializing model only if save was successful
                        $productHelper = new ProductHelper;
                        $technologyValues = $productHelper->getTechnologyValuesFromPost($_POST);

                        if (!empty($technologyValues)) {
                            $technologyValues = $productHelper->prepareTechnologyKeysToSanitize($technologyValues);
                            $technologyValues = $productHelper->sanitizeTechnologyKeys($technologyValues);

                            $additionalData = array(
                                'plant_id' => $_POST['ProductPlants']['plant_id'],
                                'product_id' => $model->id,
                                'is_computed' => 0,
                            );

                            if (!BookedHours::model()->createMultipleEntriesForProduct($additionalData, $technologyValues)) {
                                throw new CHttpException(404, 'The booked hour entry could not be created.');
                            }
                        };

                        Yii::log('Created product with id ' . $model->id, 'info', 'activity.Product');

                        // Functionality used for the temporary user to be redirected in the same page
                        if (isset($_POST['workflow']) && $_POST['workflow'] === 'create') {
                            $this->redirect(['create']);
                        }

                        $this->redirect(array('view', 'id' => $model->id));
                    }
                } catch (Exception $e) {
                    Yii::log('Created product failed with error: ' . $e->getMessage(), 'error', 'activity.Product');
                    $this->render('../site/error');

                    return;
                }
            }
        }

        $this->render('create', array(
            'model' => $model,
            'productPlantModel' => $productPlantsModel,
        ));
    }

    /**
     * Updates a particular model.
     * If update is successful, the browser will
     * be redirected to the 'view' page.
     *
     * @param integer $id the ID of the model to be updated
     */
    public function actionUpdate(int $id)
    {
        $productsModel = $this->loadModel($id);
        $productPlants = ProductPlants::model()->find('product_id=' . $id);
        $bookedHoursService = new BookedHoursService;

        if (isset($_POST['Products']) && isset($_POST['ProductPlants'])) {
            $productsModel->attributes = $_POST['Products'];
            $productPlants->attributes = $_POST['ProductPlants'];

            // Validating both models here to show errors(if any) in form page
            $isValid = $productsModel->validate();
            $isValid = $productPlants->validate() && $isValid;

            if ($isValid) {
                try {
                    // Don't run validation because it is already run once before
                    $productsModel->save(false);
                    $productPlants->save(false);

                    $bookedHoursExtraData = array(
                        'products_id' => $id,
                        'plants_id' => $_POST['ProductPlants']['plant_id'],
                        'is_computed' => 0,
                    );

                    $productHelper = new ProductHelper;
                    $technologyValues = $productHelper->getTechnologyValuesFromPost($_POST);

                    if (!empty($technologyValues)) {
                        $technologyValues = $productHelper->prepareTechnologyKeysToSanitize($technologyValues);
                        $technologyValues = $productHelper->sanitizeTechnologyKeys($technologyValues);

                        foreach ($technologyValues as $key => $technologyValue) {
                            $technologyValues[$key] = array_merge($bookedHoursExtraData, $technologyValue);
                        }

                        $technologyValues = $bookedHoursService->compareBookedHoursRecords($technologyValues);

                        if (BookedHours::model()->updateMultipleEntries($technologyValues) === false) {
                            throw new CHttpException(404, 'The booked hour entry could not be created.');
                        }
                    }

                    Yii::log('Updated product with id ' . $id, 'info', 'activity.Product');
                    $this->redirect(array('view', 'id' => $productsModel->id));
                } catch (Exception $e) {
                    Yii::log('Updated product failed with error: ' . $e->getMessage(), 'error', 'activity.Product');
                    $this->render('../site/error');

                    return;
                }
            }
        }

        $this->render('update', array(
            'model' => $productsModel,
            'productPlants' => $productPlants,
        ));
    }

    /**
     * Deletes a particular model.
     * If deletion is successful, the browser will
     * be redirected to the 'admin' page.
     *
     * @param integer $id the ID of the model to be deleted
     */
    public function actionDelete(int $id)
    {
        $transaction = Yii::app()->db->beginTransaction();
        try {
            // when inserting or updating, we also create product_plants entries, and booked_hours entries
            // we must delete these first
            if (BookedHours::model()->find('products_id=' . $id)) {
                BookedHours::model()->deleteAll('products_id = :products_id', array(':products_id' => $id));
            }

            if (ProductPlants::model()->deleteAll('product_id = :product_id', array(':product_id' => $id))) {
                $this->loadModel($id)->delete();
            }

            $transaction->commit();
            Yii::log('Deleted booked hours, product plants entry and product for product id ' . $id, 'info', 'activity.Product');
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::log('Deleted product failed with error: ' . $e->getMessage(), 'error', 'activity.Product');
            $this->render('../site/error');

            return;
        }

        // if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
        if (!isset($_GET['ajax'])) {
            $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : ['admin']);
        }
    }

    /**
     * Manages all models.
     */
    public function actionAdmin()
    {
        $model = new Products('search');
        $model->unsetAttributes();

        if (isset($_GET['Products'])) {
            $model->attributes = $_GET['Products'];
        }

        $this->render('admin', array(
            'model' => $model,
        ));
    }

    /**
     * Method used to display the report page
     *
     * @return void
     */
    public function actionReport($filter = 'all')
    {
        $dataProvider = Plants::filterDataProvider($filter, Plants::plant);
        
        $this->render('report', [
            'dataProvider' => $dataProvider,
            'filter' => $filter,
        ]);
    }

    /**
     * Method used to render the "Technology Matrix Charts" page
     *
     * @return void
     */
    public function actionCharts()
    {
        $this->layout = '//layouts/column1';
        $productsService = new ProductsService;

        // products table
        $businessUnitFilter = $_GET['businessUnitId'] ?? '';
        $productGroupFilter = $_GET['productGroupId'] ?? '';
        $costConfiguredFilter = $_GET['costConfigured'] ?? '';

        // product_plants table
        $plantFilter = $_GET['plantId'] ?? '';
        $leadingPlantFilter = $_GET['leadingPlant'] ?? '';

        // plants table
        $regionFilter = $_GET['region'] ?? '';
        $divisionFilter = $_GET['division'] ?? '';

        $plantsForProdTechnologies = Yii::app()->db->createCommand()
            ->select('pr.name, pr.quantity, pr.yearly_booked_hours, pr.id')
            ->from('products pr')
            ->join('product_plants prod_p', 'pr.id = prod_p.product_id')
            ->join('plants pl', 'pl.id = prod_p.plant_id');

        // Products table query

        if ($productGroupFilter) {
            $plantsForProdTechnologies->andWhere("pr.product_group_id = '" . $productGroupFilter . "'");
        }

        if ($costConfiguredFilter) {
            $plantsForProdTechnologies->andWhere("pr.is_cost_configured = '" . $costConfiguredFilter . "'");
        }

        // Product plants table
        if ($plantFilter) {
            $plantsForProdTechnologies->andWhere("prod_p.plant_id = '" . $plantFilter . "'");
        }

        if ($leadingPlantFilter) {
            $plantsForProdTechnologies->andWhere("prod_p.leading_plant_code = '" . $leadingPlantFilter . "'");
        }

        // Plants table
        if ($regionFilter) {
            $plantsForProdTechnologies->andWhere("pl.region = '" . $regionFilter . "'");
        }

        if ($divisionFilter) {
            // get the list of applicable plants_ids
            $divisionFilter = Plants::model()->findByPk($divisionFilter)->name;
            $plants = Plants::filterColumn($divisionFilter, 'id', Plants::plant);
            if (count($plants)>0)
                $plantsForProdTechnologies->andWhere(['in', 'prod_p.plant_id', $plants]);
        }

        if ($businessUnitFilter) {
            // get the list of applicable plants_ids
            $businessUnitFilter = Plants::model()->findByPk($businessUnitFilter)->name;
            $plants = Plants::filterColumn($businessUnitFilter, 'id', Plants::plant);
            if (count($plants)>0)
                $plantsForProdTechnologies->andWhere(['in', 'prod_p.plant_id', $plants]);
        }

        $queryResult = $plantsForProdTechnologies->queryAll();

        $this->render('charts', [
            'productsService' => $productsService,
            'productsForChart' => $productsService->processDataForGeneralChart($queryResult),
            'productionTechnologies' => $productsService->getProductionTechnologiesForProducts(array_column($queryResult, 'id')),
        ]);
    }

    /**
     * Method used to display the data in the production technology split chart page
     *
     * @param string $technologyId
     * 
     * @return void
     */
    public function actionProdTechnologies() 
    {
        $labels = [];
        $data = [];
        $plantIds = [];
        $activityFilter = $_GET['activityFilter'] ?? '';
        $divisionFilter = $_GET['divisionFilter'] ?? '';

        if (!empty($divisionFilter)) {
            $divisionFilter = Plants::model()->findByPk($divisionFilter)->name;
            $plantIds = Plants::filterColumn($divisionFilter, 'id', Plants::plant);
        }

        $data = BookedHours::model()->getBookedHoursSumByProductionTechnologyPlantFilter($activityFilter, $plantIds);
        $labels = array_column($data, 'name');
        $datasets[] =  [
            ProductsService::KEY_CHART_LABEL => 'Booked Hours for Technology',
            ProductsService::KEY_CHART_BACKGROUNDCOLOR => "rgba(0,150,220,1.0)",
            ProductsService::KEY_CHART_BORDERWIDTH => 0,
            ProductsService::KEY_CHART_DATA => array_column($data, 'value'),
        ];

        $this->render('prodTechnologies', [
            'activityFilter' => $activityFilter,
            'labels' => $labels,
            'datasets' => $datasets,
        ]);
    }
}
