<?php

class PlantKpiController extends Controller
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
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions' => ['ChartRanking', 'chartVersus', 'chartTimeseries', 'chartValuechain'],
				'expression' => 'UserIdentity::hasRole("viewer")',
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions' => ['leanEdit', 'leanAuditStatus', 'readLeanAudit', 'UploadLean'],
				'expression' => 'UserIdentity::hasRole("leancoordinator")',
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions' => ['masterdataaudit','siteMDU', 'digiEdit'],
				'expression' => 'UserIdentity::hasRole(["leancoordinator","digicoordinator"])',
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions' => ['siteSfEdit'],
				'expression' => 'UserIdentity::hasRole("preview")',
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions' => [''],
				'expression' => 'UserIdentity::hasRole("performancemanager")',
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions' => ['index','view','create','update','admin','delete','leanEdit',
					'siteEdit', 'siteEdit2', 'siteSfEdit', 'plantsKpi', 'UploadLean', 
					'ProductivityTargets', 'kpiGenerator', 'matrixEdit', 'kpiMatrix'],
				'expression' => 'UserIdentity::hasRole("admin")',
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions' => ['CogsTargets', 'ajaxCreate'],
				'expression' => 'UserIdentity::hasRole("superadmin")',
			),
			array('deny',  // deny all users
				'users' => ['*'],
			),
		);
	}

	/**
	 * Displays a particular model.
	 * @param integer $id the ID of the model to be displayed
	 */
	public function actionView($id)
	{
		$this->render('view',array(
			'model' => $this->loadModel($id),
		));
	}

	/**
	 * Use a generic editing screen to edit all KPI that belongs to the lean group
	 * @param plants_id the id of the plant which KPI shall be changed
	 * @param year filter on selecting the year for the KPI
	 * @param month filter on selecting the month for the KPI
	 */
	public function actionLeanEdit($plants_id, $year=2019, $month=0)
	{
	    $this->layout = '//layouts/column1';
		if ($year < 2022)
			$KPIs = array_merge(
				range(53, 63),		// hard coded: the ids of the 11 lean status values	
				range(144, 150),	// hard coded: the ids of the 7 lean culture kpi
			);
		else
			$KPIs = array_merge(
				[53, 54, 55, 57, 58, 59, 60, 61, 62, 63, 214, 215],			// since 2022, we dropped HSE score (56) and added lean_planning, and lean_warehouse (214,215)
				range(144, 150),	// hard coded: the ids of the 7 lean culture kpi
			);

		// handle the data of the $_POST variable if received
		$this->processBatchEdit();

		$plant = Plants::model()->findByPk($plants_id);

        if (!isset($plant)) {
            throw new CHttpException(404, 'The requested page does not exist.');
		}
		
		$this->render('batchEdit', array('year' => $year, 'plant' => $plant, 'month' => $month, 'KPIs' => $KPIs, 
			'msg' => "", 'url' => $this->createUrl('PlantKpi/leanEdit')));
	}

	/**
	 * Call this functions when using the matrixEditor. If the editor submits entries by $_POST
	 * use this function to process the data and update records.
	 */
	private function processMatrixData() {
		// did we receive a submitted table form with data
		if (isset($_POST['matrix'])) {
			$verbose = false;                   // verbosity for outputting (mostly for debug purpose)
			// @TODO: We need to add some journaling and parameter checking here to prevent misuse and crash in case of improper data

			// loop the each received entry
			foreach ($_POST['matrix'] as $id => $value) {
				$model = PlantKpi::model()->findByPk($id);
				if (!$model) {
					if ($verbose) echo CHtml::tag('li', [], "Error while loading PlantKpi record $id. Skipping.");
					continue;
				}
				if ($model->value == $value) {
					if ($verbose) echo CHtml::tag('li', [], "Current and new value identical for record $id ($model->plants_id, $model->kpi_id, $model->year, $model->month. Skipping");
					continue;
				}
				$model->value = $value;
				if (!$model->validate()) {
					if ($verbose) echo CHtml::tag('li', [], "New value $value not successfully validated for record $id. Skipping");
					continue;
				}
				if ($verbose) echo CHtml::tag('li', [], "Would save $value in record $id ($model->plants_id, $model->kpi_id, $model->year, $model->month");
				if (!$model->save()) {
					if ($verbose) echo CHtml::tag('li', [], "Save $value in record $id ($model->plants_id, $model->kpi_id, $model->year, $model->month failed");
				}

			}
		}
	}

	/* a generic matrix editor allowing to test the versatile nature of the view and
	 */
	public function actionMatrixEdit() {
	    $this->layout = '//layouts/column1';
		
		// helper input data: usually we setup these data in the controller class to configure which matrixview is rendering
		$filter = $_GET['filter'] ?? "all";
		$someKpi = [Kpi::lean_score, Kpi::saving_target, Kpi::savings_achievement];
		$somePlants = Plants::filterColumn($filter, 'id', Plants::plant);
		$someYears = [2021,2022,2023,2024];
		$someMonth = range(1,12);
	
		$this->processMatrixData();

		// default setting for parameter
		$year = $_GET['year'] ?? 2024;	// require to collect year from filter widget
		$this->render('batchMatrix', [
			'filter' => $filter,
			'rows_ids' => $somePlants,
			'cols_ids' => $someKpi,
			'row_type' => 'p',
			'col_type' => 'k',
			'plants_id' => 1,
			'kpi_id' => Kpi::tmo_savings_actual,
			'year' => $year,
			'years' => $someYears,
			'month' => 0,
			'title' => "Matrix Edit: $year",
 		]);
	}

	/* a generic matrix editor allowing to test the versatile nature of the view and
	 */
	public function actionKpiMatrix() {
	    $this->layout = '//layouts/column1';
		
		// helper input data: usually we setup these data in the controller class to configure which matrixview is rendering
		$filter = $_GET['filter'] ?? "all";
		$someKpi = [Kpi::lean_score, Kpi::saving_target, Kpi::savings_achievement];
		$somePlants = Plants::filterColumn($filter, 'id', Plants::plant);
		$someYears = [2021,2022,2023,2024];
		$someMonth = range(1,12);
	
		// default setting for parameter
		$year = $_GET['year'] ?? 2024;	// require to collect year from filter widget
		$this->render('kpiMatrix', [
			'filter' => $filter,
			'rows_ids' => $somePlants,
			'cols_ids' => $someKpi,
			'row_type' => 'p',
			'col_type' => 'k',
			'plants_id' => 1,
			'kpi_id' => Kpi::tmo_savings_actual,
			'year' => $year,
			'years' => $someYears,
			'month' => 0,
			'title' => "Matrix View: $year",
 		]);
	}

	public function actionCogsTargets() {
	    $this->layout = '//layouts/column1';
		
		// helper input data: usually we setup these data in the controller class to configure which matrixview is rendering
		$filter = $_GET['filter'] ?? "all";
		$plants = Plants::filterColumn($filter, 'id', Plants::plant);
		$years = range(2026, 2030);
	
		// did we receive a POST request with data submitted from the form in the table
		$this->processMatrixData();

		// default setting for parameter
		$year = $_GET['year'] ?? Pmp::currentYear;	// require to collect year from filter widget
		$this->render('batchMatrix', [
			'filter' => $filter,
			'rows_ids' => $plants,
			'cols_ids' => $years,
			'row_type' => 'p',
			'col_type' => 'y',
			'kpi_id' => Kpi::cogs_target,
			'year' => $year,
			'years' => $years,
			'month' => 0,
			'title' => "COGS Target Editor: ".min($years). " - ".max($years),
			'topSummary' => $this->renderPartial('_divisionSummary', ['year' => $year, 'kpi_id' => Kpi::cogs_target], true),
 		]);
	}

	public function actionProductivityTargets() {
	    $this->layout = '//layouts/column1';
		
		// helper input data: usually we setup these data in the controller class to configure which matrixview is rendering
		$filter = $_GET['filter'] ?? "all";
		$plants = Plants::filterColumn($filter, 'id', Plants::plant);
		$years = range(2020, 2026);
	
		// did we receive a submitted table form with data
		$this->processMatrixData();

		// default setting for parameter
		$year = $_GET['year'] ?? Pmp::currentYear;	// require to collect year from filter widget
		$this->render('batchMatrix', [
			'filter' => $filter,
			'rows_ids' => $plants,
			'cols_ids' => $years,
			'row_type' => 'p',
			'col_type' => 'y',
			'kpi_id' => Kpi::saving_target,
			'year' => $year,
			'years' => $years,
			'month' => 0,
			'title' => "Saving Target Editor: ".min($years). " - ".max($years),
 		]);
	}

	public function actionKpiGenerator() {
		if (isset($_POST['execute']) && $_POST['execute'] == 1) {
			$plants = Plants::filterColumn($_POST['filter'], 'name', Plants::plant);
            foreach ($plants as $plants_id => $plant) {
                $pkpi = new PlantKpi;
                $pkpi->year = $_POST['year'];
                $pkpi->month = 0;
                $pkpi->kpi_id = $_POST['kpi_id'];
                $pkpi->plants_id = $plants_id;
                $pkpi->value = $_POST['defaultValue'];
                if (!$pkpi->save()) {
					$this->addMessage("ERROR: Failed to save kpi with values plant: $plant ($pkpi->plants_id), $pkpi->year\n");
                }
            }
        }

		$this->render('kpiGenerator', [
		]);
	}

	public function actionAjaxCreate() {
		Yii::log("PlantKpi::actionAjaxCreate called", "warning");
		$model = new PlantKpi;
		$model->plants_id = $_POST['plants_id'];
		$model->kpi_id = $_POST['kpi_id'];
		$model->year = $_POST['year'];
		$model->month = $_POST['month'];
		$model->value = $_POST['value'] ?? 0;
		if (!$model->save()) {
			echo "Saving failed";
			echo json_encode($model->getErrors());
		}
		else
			echo json_encode(['id'=>$model->id]);
	}

	/**
	 * Use a generic editing screen to edit all KPI that belongs to the digi group
	 * @param plants_id the id of the plant which KPI shall be changed
	 * @param year filter on selecting the year for the KPI
	 * @param month filter on selecting the month for the KPI
	 * Remark: This code is a plain copy of leanedit with different KPI
	 */
	public function actionDigiEdit($plants_id, $year=2024, $month=0)
	{
	    $this->layout = '//layouts/column1';
		$KPIs = array_merge(
			range(216, 221),	// the six existing values from quick assessment
			[237,238,239],			// three kpis determining the number of staff trained on digi (expert, manager, leader)
		);

		// handle the data of the $_POST variable if received
		$this->processBatchEdit();

		$plant = Plants::model()->findByPk($plants_id);

        if (!isset($plant)) {
            throw new CHttpException(404, 'The requested page does not exist.');
		}
		
		$this->render('batchEdit', array('year' => $year, 'plant' => $plant, 'month' => $month, 'KPIs' => $KPIs, 
			'msg' => "", 'url' => $this->createUrl('PlantKpi/digiEdit')));
	}

	/**
	 * Use a generic editing screen to edit all KPI that belongs to the lean group
	 * @param plants_id the id of the plant which KPI shall be changed
	 * @param year filter on selecting the year for the KPI
	 * @param month filter on selecting the month for the KPI
	 */
	public function actionMasterDataAudit($plants_id, $year=2019)
	{
	    $this->layout = '//layouts/column1';
		$KPIs = array_merge(
			range(193, 201),		// hard coded: the share of the value chain shares in the existing categories
			range(0,0),				// todo: add FTE on site: blue, white, all collar
			range(0,0),				// todo: add lean education
			range(0,0),				// todo: add digi education
			range(0,0),				// todo: staff (FTE) in lean, digi, industrial engineering, welding supervisor
			range(0,0),				// todo: add: Other/new KPIs we want to capture

		);

		// handle the data of the $_POST variable if received
		$this->processBatchEdit();

		$plant = Plants::model()->findByPk($plants_id);

        if (!isset($plant)) {
            throw new CHttpException(404, 'The requested page does not exist.');
		}
		
		$this->render('batchEdit', array('year' => $year, 'plant' => $plant, 'month' => 0, 'KPIs' => $KPIs, 
			'msg' => "", 'url' => $this->createUrl('PlantKpi/masterdataaudit')));
	}

	/**
	 * Adapter function to actionUploadLean to be called from e.g. LeanAuditStatus with a $filename
	 * rather than a plants_id
	 * @remark This function shall be refactored to be identical code basis 
	 *         as the function actionUploadLean below.
	 * 		   This can be achieved by separating the part of determining 
	 * 		   the filename (either the temp file or the one in the fileshare)
	 * 		   and then parse the content in the same way. 
	 */
	public function actionReadLeanAudit($filename, $year) {
		$this->layout = '//layouts/column1';
		$model = new LeanAuditForm;
		$model->plants_id = 0;	// 0 = autodetect
		$model->year = $year ?? Pmp::currentYear;

		// try to find a suitable audit file on local share
		$plant = LeanAuditService::matchPlantsName(basename($filename));
		if ($model->plants_id==0 && $plant) {
			$this->addMessage("Automatically found plants name $plant->name with $plant->id. Overwritten from settings");
			$model->plants_id = $plant->id;
		}

		// parse the excel sheet and generate an array of PlantKpi objects
		$res = LeanAuditService::parseAuditFile(LeanAuditService::getAuditDir($year).$filename, $model->plants_id, $model->year);
		if ($res == false)
			$this->addMessage('Parsing failed', 'danger');
		else
			extract($res);

		// render view
		$this->render('uploadLean', [
			'model' => $model,
			'kpis' => $kpis ?? null,
			'cover' => $cover ?? null,
		]);
	}

	public function actionUploadLean($plants_id=0, $year=null) {
	    $this->layout = '//layouts/column1';
		$model = new LeanAuditForm;
		$model->plants_id = $plants_id;	// 0 = autodetect
		$model->year = $year ?? Pmp::currentYear;
		// did we receive data from the upload form?
		if (isset($_POST['LeanAuditForm']))
		{
			$model->attributes = $_POST['LeanAuditForm'];

			$model->excelfile = CUploadedFile::getInstance($model, 'excelfile');
			$phpFileUploadErrors = array(
				0 => 'There is no error, the file uploaded with success',
				1 => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
				2 => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form',
				3 => 'The uploaded file was only partially uploaded',
				4 => 'No file was uploaded',
				6 => 'Missing a temporary folder',
				7 => 'Failed to write file to disk.',
				8 => 'A PHP extension stopped the file upload.',
			);
			// we want to clean and process the name before using it on the server side (to prevent errors and insertion attacks)
			if (!isset($model->excelfile))
				$this->addMessage("Upload failed, no file received.");
			else if ($model->excelfile->getError() > 0) 
				$this->addMessage($phpFileUploadErrors[$model->excelfile->getError()]);
			else if (!$model->excelfile->getTempName() || $model->excelfile->getTempName() == "")
				$this->addMessage("No temp file created or temp filename empty.");
			else	// we create a one-time do-while loop here to let us continue with a break statement at any position in between
			{
				// if plants_id was set to 0 (autodection) we try to guess the plants_id from filename
				$plant = LeanAuditService::matchPlantsName($model->excelfile->name);
				if ($model->plants_id==0 && $plant) {
					$this->addMessage("Automatically found plants name $plant->name with $plant->id. Overwritten from settings");
					$model->plants_id = $plant->id;
				} else if ($model->plants_id > 0) {
					// try to load the selected plant
					$plant = Plants::model()->findByPk($model->plants_id);
					if (!$plant) {
						throw new CHttpException(404, 'An unknown plants_id was submitted.'); 
					}
				} 

				// before we save the image, we check for legal formats
				$filename = $model->excelfile->getTempName();

				// parse the excel sheet and generate an array of PlantKpi objects
				$res = LeanAuditService::parseAuditFile($filename, $model->plants_id, $model->year);
				if ($res == false)
					$this->addMessage('Parsing failed', 'danger');
				else if ($plant == null)
					$this->addMessage('Unable to identify plant from setting and filename', 'important');
				else {
					extract($res);
					// also upload the new file to our fileshare			
					$targetname = LeanAuditService::getAuditDir($year).$plant->name."_Lean_Audit_".$model->year.".xlsx";

					// optionally we can auto-upload the file to our shared folder
					if (false)
						rename($model->excelfile->getTempName(), $targetname);
				}
			}
		}
		// did we receive data from the KPIs edit form to save to the database
		if (isset($_POST['kpi'])) {
			$kpis = [];
			foreach ($_POST['kpi'] as $kpi) {
				$item = PlantKpi::model()->findByPk($kpi['id']);
				if (!$item)
					$item = new PlantKpi;
				$item->attributes = $kpi;
				$item->save();
				$kpis[] = $item;
			}
		}

		$this->render('uploadLean', [
			'model' => $model,
			'kpis' => $kpis ?? null,
			'cover' => $cover ?? null,
		]);
	}

	public function actionLeanAuditStatus($year = null) {
		$this->layout = '//layouts/column1';

		$year = $year ?? Pmp::lastYear;

		// surpress output in online mode
		ob_start();
		// scan the predefined folder for audit files, show the status, and allow for transfer activities
		$fileinfo = LeanAuditService::getFilenames($year);
		ob_end_clean();

		// user clicked the compile button
		if (isset($_GET['compile'])) {
			// capture the protocol from processing the audit files
			ob_start();
			echo "<pre>";
			echo "<b>Compiling Lean Audit Summary Reports for year $year from ".count($fileinfo). " source files</b>\n";
			$start = time();
			LeanAuditService::compileReport(array_values($fileinfo), $year, 
				LeanAuditService::getAuditDir($year)."results\\".date("Ymd")."_results".time().".xlsx");
			echo "Done. Report generation took us ".(time()-$start)." seconds\n";
			echo "</pre>";
			$protocol = ob_get_clean();
		}
		$dataProvider = Plants::filterDataProvider("all", Plants::plant, ['pagination' => ['pageSize' => 100]]);

		$this->render('leanAuditStatus', [
			'dataProvider' => $dataProvider,
			'year' => $year,
			'fileinfo' => $fileinfo,
			'protocol' => $protocol ?? "",
		]);
	}

	public function actionChartRanking()
	{
	    $this->layout = '//layouts/column1';
		// update kpi value if received by post; otherwise set to default setting
		$kpi = $_POST['KPI'] ?? 134;
		$year = $_POST['year'] ?? Pmp::lastYear;
		$chart_type = $_POST['chart_type'] ?? 'bar';
		$plants = $_POST['plants'] ?? 'all';

		$this->render('chartRanking', array('kpi' => $kpi, 'year' => $year, 'plants' => $plants, 'chart_type' => $chart_type));
	}

	public function actionChartTimeseries()
	{
	    $this->layout = '//layouts/column1';
		// update kpi value if received by post; otherwise set to default setting
		$kpi = $_POST['KPI'] ?? 152;
		$chart_type = $_POST['chart_type'] ?? 'bar';
		$plants_id = $_POST['plants_id'] ?? 7;

		$this->render('chartTimeseries', array('kpi' => $kpi, 'plants_id' => $plants_id, 'chart_type' => $chart_type));
	}


	public function actionChartVersus()
	{
	    $this->layout = '//layouts/column1';
		// update kpi value if received by post; otherwise set to default setting
		$kpi = $_POST['KPI'] ?? 134;
		$kpi2 = $_POST['KPI2'] ?? 91;
		$year = $_POST['year'] ?? Pmp::lastYear;
		$plants = $_POST['plants'] ?? 'all';

		$this->render('chartVersus', array('kpi' => $kpi, 'kpi2' => $kpi2, 'year' => $year, 'plants' => $plants));
	}

	public function actionChartValuechain()
	{
	    $this->layout = '//layouts/column1';
		
		$year = $_POST['year'] ?? Pmp::lastYear;
		$filter = $_POST['filter'] ?? 'all';

		$this->render('chartValuechain', array('year' => $year, 'filter' => $filter));
	}	

	/**
	 * Use a generic editing scheme to edit multiple kpis for a group of plants
	 */
	public function actionPlantsKpi($filter="all", $year=null)
	{
		$year = $year ?? Pmp::currentYear;
		$this->layout = '//layouts/column1';

		// if we received new data, we have to process it
		if (isset($_POST["plantskpi"])) {
			foreach ($_POST["plantskpi"] as $id => $model) {
				// we skip empty cells
				if ($model["value"] === "")
					continue;
				$pk = null;
				// try to load the entry for update
				if ($id > 0) {
					$pk = PlantKpi::model()->findByPk($id);
				}
				if (!isset($pk))
					$pk = new PlantKpi();
				
				// assign attributes
				$pk->attributes = $model;

				// we must ensure that no dublicates are generated
				if (!$pk->validate())
					$this->addMessage("Error in model: plant: $pk->plants_id | kpi: $pk->kpi_id | value: $pk->value");
				else
					$pk->save();
			}
		}

		$month = 0;
		$KPIs = array_merge(
			range(144, 150),	// hard coded: the ids of the 7 lean culture kpi
		);

		$plants = Plants::filterColumn($filter, 'id', Plants::plant); 

		$this->render('batchPlantsKpis', array('title' => 'Edit Lean Data', 'year' => $year, 'plants' => $plants, 'month' => $month, 'KPIs' => $KPIs,
			'years' => range(2017, Pmp::nextYear), 'filter' => $filter, 'url' => 'PlantKpi/plantsKpi'));
	}

	/** 
	 * factors the common result processing of data returned as $_POST parameters of the view
	 * batchEdit.
	 */
	private function processBatchEdit() {
		// simple print the submitted data on the head of the page to showcase how upload works
		if (isset($_POST["targets"]))
		{
			try {
				// map the POST variables to the model
				foreach ($_POST["targets"]["kpi"] as $model) {
					$pk = PlantKpi::model()->findByPk($model["id"]);

					if ($pk === null) {
						$pk = new PlantKpi();
					}

					$pk->attributes = $model;

					if ($pk->value == "") {
						continue;
					}

					$pk->year = $_POST["targets"]["year"];
					$pk->month = $_POST["targets"]["month"];
					$pk->plants_id = $_POST["targets"]["plants_id"];
					
					if (!$pk->validate()) {
						$this->addMessage("Error in model: plant: $pk->plants_id | kpi: $pk->kpi_id | value: $pk->value");
					}
					$pk->save();	// save the KPI to database
				}
				Yii::log('Updated plant kpi (site edit) with id  ' . $pk->id, 'info', 'activity.PlantKpi');
			} catch (Exception $e) {
				Yii::log('Updated plant kpi (site edit) failed with error: ' . $e->getMessage(), 'error', 'activity.PlantKpi');
				$this->render('../site/error');

				return;
			}
		}		
	}

	/**
	 * Use a generic editing screen to edit all KPI that belongs to the site charter group
	 * @param plants_id the id of the plant which KPI shall be changed
	 * @param year filter on selecting the year for the KPI
	 * @param month filter on selecting the month for the KPI
	 */
	public function actionSiteEdit($plants_id, $year=2019, $month=0)
	{
		// create an array with all KPIs that shall be edited in this view
		$KPIs = range(65, 70);
		$KPIs = array_merge($KPIs, range(78, 87));
		$KPIs = array_merge($KPIs, range(88, 127));
		$KPIs = array_merge($KPIs, range(130, 143));
		$KPIs = array_merge($KPIs, range(193, 201));
		$KPIs = array_merge($KPIs, range(222, 229));

		// handle the data of the $_POST variable if received
		$this->processBatchEdit();

		$plant = Plants::model()->findByPk($plants_id);

		if (!isset($plant)) {
			throw new CHttpException(404, 'The requested page does not exist.');
		}

		$this->render('batchEdit', array('year' => $year, 'plant' => $plant, 'month' => $month, 'KPIs' => $KPIs, 
			'url' => $this->createUrl('PlantKpi/siteEdit')));
	}

	/**
	 * Use a generic editing screen to edit the dataset used in the master data update
	 * @param plants_id the id of the plant which KPI shall be changed
	 * @param year filter on selecting the year for the KPI
	 * @param month filter on selecting the month for the KPI
	 */
	public function actionSiteMDU($plants_id, $year=2024, $month=0)
	{
		$this->layout = '/layouts/column1';
		// create an array with all KPIs that shall be edited in this view
		$KPIs = [];
		$KPIs = array_merge($KPIs, range(230, 236));
		$KPIs = array_merge($KPIs, range(222, 229));

		// handle the data of the $_POST variable if received
		$this->processBatchEdit();

		$plant = Plants::model()->findByPk($plants_id);

		if (!isset($plant)) {
			throw new CHttpException(404, 'The requested page does not exist.');
		}

		$this->render('batchEdit', array('year' => $year, 'plant' => $plant, 'month' => $month, 'KPIs' => $KPIs, 
			'url' => $this->createUrl('PlantKpi/siteMDU')));
	}

	/**
	 * Use a generic editing screen to edit all KPI that belongs to the site charter group
	 * @param plants_id the id of the plant which KPI shall be changed
	 * @param year filter on selecting the year for the KPI
	 * @param month filter on selecting the month for the KPI
	 */
	public function actionSiteEdit2($plants_id, $year=2019, $month=0)
	{
		$KPIs = range(163, 178);

		// handle the data of the $_POST variable if received
		$this->processBatchEdit();

		$plant = Plants::model()->findByPk($plants_id);

		if (!isset($plant)) {
			throw new CHttpException(404, 'The requested page does not exist.');
		}

		$this->render('batchEdit', array('year' => $year, 'plant' => $plant, 'month' => $month, 'KPIs' => $KPIs, 
			'url' => $this->createUrl('PlantKpi/siteEdit2')));
	}

	/**
	 * Use a generic editing screen to edit all strategic factors that belongs to the site charter group
	 * @param plants_id the id of the plant which SF shall be changed
	 * @param year filter on selecting the year for the SF
	 * @param month filter on selecting the month for the SF
	 * 
	 * @TODO: This function relates to the model PlantStrategicFactors but is current "guest" in this
	 *        controller. If there is exactly one such function (similar to the siteEdit above), this
	 *        is accaptable but more operations on strategic factors require to move this function to 
	 *        a separated controller class.
	 */
	public function actionSiteSfEdit($plant_id, $year=2019, $month=0)
	{
		$SFs = range(1, 15);

		// simple print the submitted data on the head of the page to showcase how upload works
		if (isset($_POST["targets"]))
		{
			try {
				// map the POST variables to the model
				foreach ($_POST["targets"]["sf"] as $model) {
					$sf = PlantStrategicFactors::model()->findByPk($model["plant_strategic_factor_id"]);

					if ($sf === null) {
						$sf = new PlantStrategicFactors();
					}

					$sf->attributes = $model;

					if ($sf->value == "") {
						continue;
					}

					$sf->year = $_POST["targets"]["year"];
					$sf->month = $_POST["targets"]["month"];
					$sf->plant_id = $_POST["targets"]["plant_id"];

					if (!$sf->validate()) {
						$this->addMessage("Error in model: plant: $sf->plant_id | kpi: $sf->strategic_factor_id | value: $sf->value");
					}
					
					$sf->save();	// save the KPI to database
					Yii::log('Updated plant kpi (site sf edit) with id  ' . $sf->plant_strategic_factor_id, 'info', 'activity.PlantKpi');
				}
			} catch (Exception $e) {
				Yii::log('Updated plant kpi (site edit) failed with error: ' . $e->getMessage(), 'error', 'activity.PlantKpi');
				$this->render('../site/error');

				return;
			}
		}

		$plant = Plants::model()->findByPk($plant_id);

		if (!isset($plant)) {
			throw new CHttpException(404,'The requested page does not exist.');
		}

		$this->render('batchEditStrategicFactor', array('year' => $year, 'plant' => $plant, 'month' => $month, 'SFs' => $SFs, 
			'url' => $this->createUrl('PlantKpi/siteSfEdit')));
	}

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
		$model = new PlantKpi;

		if(isset($_POST['PlantKpi']))
		{
			$model->attributes = $_POST['PlantKpi'];

			try {
				if($model->save()) {
					Yii::log('Created plant kpi entry with id  ' . $model->id, 'info', 'activity.PlantKpi');
					$this->redirect(array('view','id' => $model->id));
				}
			} catch (Exception $e) {
				Yii::log('Created plant kpi failed with error: ' . $e->getMessage(), 'error', 'activity.PlantKpi');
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
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['PlantKpi']))
		{
			$model->attributes = $_POST['PlantKpi'];

			try {
				if($model->save()) {
					Yii::log('Updated plant kpi entry with id  ' . $id, 'info', 'activity.PlantKpi');
					$this->redirect(array('view','id' => $model->id));
				}
			} catch (Exception $e) {
				Yii::log('Updated plant kpi failed with error: ' . $e->getMessage(), 'error', 'activity.PlantKpi');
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
	public function actionDelete($id)
	{
		$transaction = Yii::app()->db->beginTransaction();
		try {
			$this->loadModel($id)->delete();
			$transaction->commit();
			Yii::log('Deleted plant kpi entry with id  ' . $id, 'info', 'activity.PlantKpi');
		} catch (Exception $e) {
			$transaction->rollBack();
			Yii::log('Deleted plant kpi failed with error: ' . $e->getMessage(), 'error', 'activity.PlantKpi');
			$this->render('../site/error');

			return;
		}

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : ['admin']);
	}

	/**
	 * Lists all models.
	 */
	public function actionIndex()
	{
		$dataProvider=new CActiveDataProvider('PlantKpi');
		$this->render('index',array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model=new PlantKpi('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['PlantKpi']))
			$model->attributes=$_GET['PlantKpi'];

		$this->render('admin',array(
			'model' => $model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return PlantKpi the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=PlantKpi::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param PlantKpi $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='plant-kpi-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
