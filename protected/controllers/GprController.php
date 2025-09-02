<?php

/**
 * Class GprController
 */
class GprController extends Controller
{
	// public $layout = '//layouts/column2';


	/**
	 * Filtering access to actions based on user roles
	 * 
	 * @return array action filters
	 */
	public function filters(): array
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
	public function accessRules(): array
	{
		return array(
			array(
				'allow',  // allow all users to perform 'index' and 'view' actions
				'actions' => [''],
				'users' => ['*'],
			),
			array(
				'allow', // allow authenticated user 
				'actions' => [''],
				'users' => ['@'],
			),
			array(
				'allow', // allow the role viewer to form
				'actions' => [''],
				'expression' => 'UserIdentity::hasRole("viewer")',
			),
			array(
				'allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions' => ['index','view','rates','Lists','Fields', 'gprL1view', 'gprL3view', 'layer', 'gprcockpit', 'dbstatus'],
				'expression' => 'UserIdentity::hasRole("superadmin")',
			),
			array(
				'deny',  // deny all users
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
	public function getButtons() {
		// generate empty menu and append the standard options
		$buttons = array(
			array('label' => 'index', 'url' => ['gpr/index']),
			array('label' => 'Status', 'url' => ['gpr/dbStatus']),
			array('label' => 'view', 'url' => ['gpr/view']),
			array('label' => 'rates', 'url' => ['gpr/rates']),
			array('label' => 'Lists', 'url' => ['gpr/lists']),
			array('label' => 'Fields', 'url' => ['gpr/fields', 'list' => 'PPR']),
			array('label' => 'GPRL1View', 'url' => ['gpr/gprl1view']),
			array('label' => 'GPRL3View', 'url' => ['gpr/gprl3view']),
			array('label' => 'Layer', 'url' => ['gpr/layer']),
			array('label' => 'Cockpit', 'url' => ['gpr/gprcockpit']),
		);
		return $buttons;
	}	

    /**
     * Show Menu as navigation page
     */
    public function actionIndex()
    {
        $gprService = new GprService;
	    $data = $gprService->getL1Modules();

        $this->render('index', ['data' => $data]);
    }

    /**
     * Lists all models.
     */
    public function actionView()
    {
        $gprService = new GprService;
	    $data = $gprService->getL1Modules();

        $this->render('view', ['data' => $data]);
    }

	/**
     * Lists all exrates
     */
    public function actionRates()
    {
        $gprService = new GprService;
        $data = $gprService->getExrates();

        $this->render('view', ['data' => $data]);
    }

	public function actionLists() 
	{
        $gprService = new GprService;
        $lists = $gprService->getLists();
		$data = array_column($lists, "Title");

		$adp = new CArrayDataProvider($lists, ['keyField' => 'Id', 'pagination' => [ 'pageSize' => 100 ]]);
		
		$res = $this->widget('bootstrap.widgets.TbGridView', ['dataProvider' => $adp, 'columns' => ['Id', 'Title', 'ItemCount', 'Created', 'LastItemModifiedDate', ]], true); 
		// inline renderer to rawdump the result
        $this->renderText(
			$res.
			// CHtml::tag('pre', [], print_r($lists, true)).
			// CHtml::tag('pre', [], print_r($data, true)).
			implode("\n", array_map(function($item) {
				return "Data Fields: ".CHtml::link($item, ['gpr/fields', 'list' => $item])."<br>";
			}, $data))
			);		
	}

	// http://localhost:8080/index.php?r=gpr/fields&list=PPR
	/** 
	 * Look-up all field names for ta
	 */
	public function actionFields($list) 
	{
        $gprService = new GprService;
        $data = $gprService->queryFields($list);

		// inline renderer to rawdump the result
        $this->renderText(CHtml::tag('pre', [], print_r($data, true)));		
	}

	public function actionGprL3view()
	{
		$this->render('gprL3view');
	}

	public function actionGprL1view()
	{
		$this->render('gprL1view');
	}

	public function actionLayer()
	{
		$this->render('layer');
	}

	public function actionDbStatus()
	{
		$this->render('dbStatus');
	}

	public function actionGprcockpit()
	{
		$this->render('gprcockpit');
	}

}
