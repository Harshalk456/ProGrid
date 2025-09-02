<?php

/**
 * ProjectsController Class
 */
class ProjectsController extends Controller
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
            'Layout',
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
            array('allow', // allow authenticated user
                'actions' => [''],
                'users' => ['@'],
            ),
            array(
                'allow', // allow the "temporary" role access to the create function
                'actions' => ['create', 'download'],
                'expression' => ['TemporaryUsersAccessRules', 'validateAccess'],
            ),
            array('allow', // allow the role viewer to perform
                'actions' => ['index', 'list', 'myindex', 'view', 'analyze', 'gantt', 'pdfexport', 'pptxexport',  
                'download', 'search', 'OTrollout', 'CogsProgram', 'AiTranslate', 'AiSimilarity'],
                'expression' => 'UserIdentity::hasRole("viewer")',
            ),
            array('allow', // allow the role lean manager to unconditionally call Tag related actions
                'actions' => ['create', 'createTag', 'createUsecase', 'deleteTag', 'deleteUsecase'],
                'expression' => 'UserIdentity::hasRole(["leanmanager", "supplychainmanager", "sustainabilitymanager"])',
            ),
            array('allow', // allow the role lean manger conditionally access to update function
                'actions' => ['update'],
                'expression' => 'UserIdentity::ProjectOwnerAccessRule(["projectmanager", "leanmanager", "supplychainmanager", "sustainabilitymanager"])',
            ),
            array('allow', // allow the role group program manager to access most project functions
                'actions' => ['update', 'create', 'admin', 'createTag', 'createUsecase', 'deleteTag', 'deleteUsecase', 'approvalAdmin'],
                'expression' => 'UserIdentity::hasRole(["programmanager"])',
            ),
            array('allow', // allow the role lean coordinator to additionally delete projects
                'actions' => ['delete'],
                'expression' => 'UserIdentity::hasRole(["leancoordinator"])',
            ),
            array('allow', // allow the role lean manger conditionally access to update function
                'actions' => ['approval', 'createTag', 'deleteTag'],
                'expression' => 'UserIdentity::hasRole("sitecontroller")', 
            ),            
            array('allow', // allow admin user to perform 'admin' and 'delete' actions
                'actions' => ['create', 'update', 'admin', 'delete', 'approval', 'tmoEffectiveData',],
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
		$this->menu[] = ['label' => 'Overview', 'visible' => ($thisview != 'index'), 'url' => ['index']];
		$this->menu[] = ['label' => 'Create Project', 'visible' => ($thisview != 'create' && UserIdentity::hasRole(["leanmanager","sustainabilitymanager","programmanager"])), 'url' => ['create']];
    
		// if a model instance is passed, we offer view, update, delete
		if ($model) {
			$this->menu[] = ['label' => 'View Project', 'visible' => ($thisview != 'view'), 'url' => ['view', 'id' => $model->id]];

			$this->menu[] = ['label' => 'Update Project', 'visible' => ($thisview != 'update' && UserIdentity::hasRole(["leanmanager","sustainabilitymanager","programmanager", "projectmanager"])), 'url' => ['update', 'id' => $model->id]];
			$this->menu[] = ['label' => 'Delete Project', 'visible' => (UserIdentity::hasRole(["admin", "leancoordinator"])), 'url' => '#', 
                'linkOptions' => ['submit' => ['delete', 'id' => $model->id], 'confirm' => 'Are you sure you want to delete this item?']];
            $this->menu[] = ['label' => 'PDF Export', 'url' => ['pdfexport', 'id' => $model->id]];
            $this->menu[] = ['label' => 'PPTX Export', 'url' => ['pptxexport', 'id' => $model->id], 'visible' => UserIdentity::hasRole(['leanmanager','admin','preview'])];
            $this->menu[] = ['label' => 'Approve', 'url' => ['approval', 'id' => $model->id], 'visible' => UserIdentity::hasRole(['sitecontroller'])];
            $this->menu[] = ['label' => 'AI: Translate', 'url' => ['AiTranslate', 'id' => $model->id]];
            $this->menu[] = ['label' => 'AI: Similar Projects', 'url' => ['AiSimilarity', 'id' => $model->id]];
        }
        $this->menu[] = ['label' => 'Analyze Projects', 'url' => ['analyze']];
        $this->menu[] = ['label' => 'Search', 'url' => ['search']];
        $this->menu[] = ['label' => 'Download', 'url' => ['download'], 'visible' => UserIdentity::hasRole(["leancoordinator", "digicoordinator"])];
        $this->menu[] = ['label' => 'Gantt View', 'url' => ['gantt']];
        $this->menu[] = ['label' => 'Manage Approvals', 'url' => ['approvalAdmin'], 'visible' => UserIdentity::hasRole(['leancoordinator'])];
        $this->menu[] = ['label' => 'Manage Projects', 'url' => ['admin'], 'visible' => UserIdentity::hasRole(["leancoordinator", "digicoordinator"])];
    }

    /**
     * Displays a particular model.
     *
     * @param integer $id the ID of the model to be displayed
     * @param string $layout
     */
    public function actionView(int $id, string $layout = 'default')
    {
        if ($layout === 'fullscreen') {
            $this->layout = '//layouts/nomenu';
        } else if ($layout === 'column1') {
            $this->layout = '//layouts/column1';
        }

        $this->render('view', array(
            'model' => $this->loadModel($id),
        ));
    }

    /**
     * Displays the approval view for a single project
     *
     * @param integer $id the ID of the model to be displayed
     * @param string $layout
     */
    public function actionApproval(int $id, string $layout = 'default')
    {
        if ($layout === 'fullscreen') {
            $this->layout = '//layouts/nomenu';
        } else if ($layout === 'column1') {
            $this->layout = '//layouts/column1';
        }

        $this->render('approval', array(
            'model' => $this->loadModel($id),
        ));
    }    

    /**
     * Displays the approval dashboard
     */
    public function actionApprovalAdmin($filter="")
    {
        $this->layout = '//layouts/column1';

        $sql = "";
        // append list of plants if applicable
        $plant_ids = Plants::filterColumn($filter, 'id', Plants::plant);
        if (count($plant_ids) > 0)
            $sql =" AND plant_id IN (".implode(",", $plant_ids).")";

        // Dash Board: Projects on DoI2-4 without Level 2 Approval
        $criteriaDoI2 = new CDbCriteria(array(
            'with' => ['plant'],
            'together' => true,
            'condition' => 'doi in (2,3,4) AND not exists (select 1 from projects_tags pt where pt.projects_id=t.id AND pt.tag="2" AND category="approval")'.$sql, 
        ));
        $cnt2 = Projects::model()->count($criteriaDoI2); 

        // Projects on DoI5 without DoI5 Approval
        $criteriaDoI5 = new CDbCriteria(array(
            'with' => ['plant'],
            'together' => true,
            'condition' => 'doi in (4,5) AND not exists (select 1 from projects_tags pt where pt.projects_id=t.id AND pt.tag="5" AND category="approval")'.$sql,
        ));
        $cnt5 = Projects::model()->count($criteriaDoI5); //array(

        // @TODO: this selects only the items for DoI2 approval 
        $dataProvider = new CActiveDataProvider('Projects', array(
            'criteria' => array(
                'with' => ['plant'],
                'together' => true,
                'condition' => 
                    '( (doi in (2,3,4) AND '.
                    'not exists (select 1 from projects_tags pt where pt.projects_id=t.id AND pt.tag="2" AND category="approval") )'.
                    'OR (doi in (4,5) AND '.
                    'not exists (select 1 from projects_tags pt where pt.projects_id=t.id AND pt.tag="5" AND category="approval") ) )'.
                    $sql,
            ),
        ));        

        $this->render('approvalAdmin', array(
            'dataProvider' => $dataProvider,
            'cnt2' => $cnt2,
            'cnt5' => $cnt5,
            'filter' => $filter,
        ));
    }    

    /**
     * Controller method to create a new tag. 
     *
     * @param integer $id
     *
     * @return void
     */
    public function actionCreateTag(int $id)
    {
        if (isset($_POST['ProjectsTags'])) {
            // prevent duplicates
            $item = new ProjectsTags();
            $item->attributes = $_POST['ProjectsTags'];
            $item->projects_id = $id;   // overwrite the projects_id tag; whatever we received in $_POST

            // check if we also received an update request for the project with $id
            if (isset($_POST['cost_actual'])) {
                // try to load and update this project
                $Project = Projects::model()->findByPk($id);
                if ($Project) {
                    $Project->cost_actual = $_POST['cost_actual'];
                    // if the project is closed by setting the Approval5 Tag and DoI5=5, then we set TMO effective data
                    // and if the project does not yet have an tmo_effective_date
                    if ($item->category == "approval" && $item->tag == '5' && $Project->doi == 5 && $Project->tmo_effective_date == 0) {
                        $Project->tmo_effective_date = date("Y-m-d");
                    }
                    $Project->save();
                }
            }

            try {
                if ($item->save()) {
                    Yii::log('Create project tag with id ' . $id, 'info', 'activity.Project');
                }
                else {
                    $msg = print_r($item->getErrors(), true);
                    Yii::log('Create project tag failed with error: '.$msg, 'error', 'activity.Project');
                }
                $this->redirect(array('view', 'id' => $id));
            } catch (Exception $e) {
                Yii::log('Create project tag failed with error: ' . $e->getMessage(), 'error', 'activity.Project');
                $this->render('../site/error');

                return;
            }
        }
    }

    /**
     * Controller method to create a new usecase 
     *
     * @param integer $id
     *
     * @return void
     */
    public function actionCreateUsecase(int $id)
    {
        if (isset($_POST['ProjectsUsecases'])) {
            // prevent duplicates
            $item = new ProjectsUsecases();
            $item->projects_id = $id;
            $item->attributes = $_POST['ProjectsUsecases'];

            try {
                if ($item->save()) {
                    Yii::log('Create project usecase with id ' . $id, 'info', 'activity.Project');
                }
                $this->redirect(array('view', 'id' => $id));
            } catch (Exception $e) {
                Yii::log('Create project usecase failed with error: ' . $e->getMessage(), 'error', 'activity.Project');
                $this->render('../site/error');

                return;
            }
        }
    }

    public function actionTmoEffectiveData(int $id, string $cmd, $value=null) {
        Yii::log("TmoEffectiveData called id=$id cmd=$cmd", "warning");
        $item = $this->loadModel($id);
        if ($cmd == 'setNow') {
            $item->tmo_effective_date = date('Y-m-d');
        } else if ($cmd == 'setEnddate') {
            $item->tmo_effective_date = $item->end_date;
        } else if ($cmd == 'setDate' && $value != null) {
            $item->tmo_effective_date = date("Y-m-d", $value);
        }
        if (!$item->save())
            Yii::log("TmoEffectiveData Saving Failed", "error");

        $this->redirect($_GET['returnUrl'] ?? ['index']);
    }

    /**
     * Controller method to delete a tag
     *
     * @return void
     */
    public function actionDeleteTag()
    {
        if (isset($_POST["delete"]) && isset($_POST['id'])) {
            $item = ProjectsTags::model()->findByPk($_POST['id']);

            try {
                $transaction = Yii::app()->db->beginTransaction();
                $item->delete();
                $transaction->commit();
                Yii::log('Delete project tag with id ' . $item->id, 'info', 'activity.Project');
            } catch (Exception $e) {
                $transaction->rollBack();
                Yii::log('Delete project tag failed with error: ' . $e->getMessage(), 'error', 'activity.Project');
                $this->render('../site/error');

                return;
            }
        }
    }

    /**
     * Controller method to delete a usecase
     *
     * @return void
     */
    public function actionDeleteUsecase()
    {
        if (isset($_POST["delete"]) && isset($_POST['usecases_id']) && isset($_POST['projects_id'])) {
            $item = ProjectsUsecases::model()->findByAttributes(['usecases_id' => $_POST['usecases_id'], 'projects_id' => $_POST['projects_id']]);
            if ($item == null)
                return false;
            try {
                $transaction = Yii::app()->db->beginTransaction();
                $item->delete();
                $transaction->commit();
                Yii::log('Delete project usecsae with id ' . $item->projects_usecases_id, 'info', 'activity.Project');
            } catch (Exception $e) {
                Yii::log('Delete project usecsae failed with error: ' . $e->getMessage(), 'error', 'activity.Project');
                $transaction->rollBack();
                $this->render('../site/error');

                return;
            }
        }
    }

    /**
     * Load the pdf export for the given model
     *
     * @param integer $id the ID of the model to be displayed
     */
    public function actionPdfexport(int $id)
    {
        $this->render('pdfexport', [
            'model' => $this->loadModel($id),
        ]);
    }

    /**
     * Load the pdf export for the given model
     *
     * @param integer $id the ID of the model to be displayed
     */
    public function actionPptxexport(int $id)
    {
        $this->render('pptxexport', [
            'model' => $this->loadModel($id),
        ]);
    }

    public function actionOtrollout()
    {
        $this->render('otrollout', []);
    }

    public function actionCogsProgram()
    {
        $this->render('CogsProgram', []);
    }

    public function actionDownload()
    {
        $this->layout = '//layouts/column1';
        // add some filters based on received filtering options
        $criteria = new CDbCriteria;
        if (isset($_GET['homeplants'])) {
            $criteria->addInCondition('plant_id', UserHelper::getUserHomeplants());
        }
        if (isset($_GET['plants_id'])) {
            $criteria->addInCondition('plant_id', [$_GET['plants_id']]);
        }
        $dataProvider = new CActiveDataProvider('Projects', array(
            'criteria' => $criteria,
            'pagination' => array('pageSize' => 2000),
        ));

        $this->render('download', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     */
    public function actionCreate()
    {
        $model = new Projects;

        if (isset($_POST['Projects'])) {
            $model->attributes = $_POST['Projects'];

            try {
                if ($model->save()) {
                    Yii::log('Create project with id ' . $model->id, 'info', 'activity.Project');
                    // the following code basically works
                    $mailer = new Mailer;
                    $mailer->send('andreas.pott@gea.com', 
                        '[ProGrid-info] Create project with id ' . $model->id, 
                        CHtml::tag('pre', [], json_encode([
                            'project' => $model->attributes,
                            'author' => Yii::app()->user->name
                        ], JSON_PRETTY_PRINT))
                    );

                    // Functionality used for the temporary user to be redirected in the same page
                    if (isset($_POST['workflow']) && $_POST['workflow'] === 'create') {
                        $this->redirect(['create']);
                    }
                    
                    $this->redirect(array('view', 'id' => $model->id));
                }
            } catch (Exception $e) {
                Yii::log('Create project failed with error: ' . $e->getMessage(), 'error', 'activity.Project');
                $this->render('../site/error');

                return;
            }
        }

        // preconfigure default data for new projects
        $model->change_date = date("Y-m-d");
        $model->active = 1;
        $model->doi = 1;

        // set the first homeplant if provided for the current user
        $homeplants = UserHelper::getUserHomeplants();

        if (count($homeplants) > 0) {
            $model->plant_id = $homeplants[0];
        }

        $model->projects_types_id = $_GET['projects_types_id'] ?? 1;

        $this->render('create', array(
            'model' => $model,
        ));
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function actionAnalyze($filter = "all")
    {
        $this->layout = '//layouts/column1';

        $dataProvider = new CActiveDataProvider('Projects', [
            'criteria' => Plants::filterJoin($filter, Plants::plant)
        ]);

        $this->render('analysis', array(
            'dataProvider' => $dataProvider,
            'filter' => $filter,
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
        
        // only some users can edit projects that are sealed
        if ($model->isSealed && !UserIdentity::hasRole('leancoordinator')) {
            $this->render('../site/error', ['message' => 'This project is sealed as the project reached DoI5 and final approval. You cannot edited it with your user priviliges. Please contact the responsible Lean Coordinator.']);

            return;
        }

        if (isset($_POST['Projects'])) {
            $model->attributes = $_POST['Projects'];

            try {
                if ($model->save()) {
                    Yii::log('Update project with id ' . $id, 'info', 'activity.Project');
                    $this->redirect(array('view', 'id' => $model->id));
                }
            } catch (Exception $e) {
                Yii::log('Update project failed with error: ' . $e->getMessage(), 'error', 'activity.Project');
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
            if (Projects::model()->safeDelete($id)) {
                // Begin transaction
                $transaction = Yii::app()->db->beginTransaction();

                $this->loadModel($id)->delete();
                Yii::log('Deleted project with id ' . $id, 'info', 'activity.Project');
                // If transaction is successful, commit it
                $transaction->commit();
            }
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::log('Delete project failed with error: ' . $e->getMessage(), 'error', 'activity.Project');
            $this->render('../site/error');

            return;
        }

        // if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
        if (!isset($_GET['ajax'])) {
            $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : ['admin']);
        }
    }

    /**
     * Lists all projects connected to me
     */
    public function actionMyIndex() {
        // filter for the plans that are related to the current user
        $plants_ids = UserHelper::getUserHomeplants();

        $criteria = new CDbCriteria;
        $criteria->addInCondition('plant_id', $plants_ids);
        $criteria->order = 'end_date DESC';
        $dataProvider = new CActiveDataProvider('Projects', [
            'criteria' => $criteria
        ]);

        $this->render('myindex', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Show project dashboard as landing page
     */
    public function actionIndex() {
        $filter = isset($_GET['filter']) ? $_GET['filter'] : "";
        $type = $_GET['type'] ?? "";
        
        // render the data
        $this->render('index', [
            'filter' => $filter,
            'type' => $type,
        ]);
    }

    /** 
     * Lists all models.
     * Handle the filtering generated in the views index and list
     * a more straight forward filter handler to allow for target group-based overview of projects 
     * we allow for many optional filter tags and build the dataProvider step-by-step, also for 
     * complex search conditions
    */
    public function actionList($filter = 'all', $type='', $mindoi=1, $maxdoi=5, $sort='', $asc=true, $tag='') {
        // we need to normalize data for compatibility
        if ($filter === '')
            $filter = 'all';

        // create a data criteria object based in $filter for division, bu, or plant
        $criteria = Plants::filterJoin($filter, Plants::plant);

        // configure search conditions for doi in that object
        $criteria->addInCondition('doi', range($mindoi, $maxdoi));
        if ($sort!== '') { // && in_array($sort, $attributes)) 
            $criteria->order = "$sort"." ".($asc ? "ASC" : "DESC"); 
        }
        // filter for project type aka program
        if ($type !== '' && $type !== 'all') {
            $criteria->addColumnCondition(['projects_types_id' => $type]);
        }
        // filter for project tags
        if ($tag !== '' && $tag !== 'all') {
            $criteria->with[] = 'tags'; // append the tags to the existing array
            $criteria->together = true;
            $criteria->addColumnCondition(['tags.tag' => $tag]);
        }

        // create a data provider and render the view
        $dataProvider = new CActiveDataProvider('Projects', [
            'criteria' => $criteria
        ]);

        $this->render('list', [
            'dataProvider' => $dataProvider,
            'filter' => $filter,
            'mindoi' => $mindoi,
            'maxdoi' => $maxdoi,
            'sort' => $sort,
            'asc' => $asc,
            'tag' => $tag,
            'type' => $type,
        ]);
    }

    public function actionSearch() {
        // this controls the search function. If the optional POST parameter usecases is 
        // given, we use the content to search
		// in name and project description rather than providing all items
		if (isset($_POST["projects"])) {
			$dataProvider = new CActiveDataProvider('Projects', [
				'criteria' => array(
					'condition' => 'name LIKE "%'.$_POST["projects"].'%"'.
						' OR desc_initial LIKE "%'.$_POST["projects"].'%"'.
						' OR desc_approach LIKE "%'.$_POST["projects"].'%"'.
						' OR desc_objectives LIKE "%'.$_POST["projects"].'%"',
				),
				'pagination' => ['pagesize' => 100],
			]);
		}
		else
			$dataProvider = new CActiveDataProvider('Projects');

		$this->render('search', array(
			'dataProvider' => $dataProvider,
		));
    }

    /** 
     * Render project filterred by the parameters as a gantt chart
     */
    public function actionGantt($division=null, $type=null, $plants_id=null, $selector=null) {
        $this->layout = '//layouts/column1';
        $start_date = '2020-01-01';
        $end_date = '2026-12-31';

        // compile the search criteria
        $condition = "1";
        $condition.= ' AND doi>0';  // only show active projects
        if ($division && $division != "all")
            $condition.= ' AND plant.id IN ('.
                implode(",", Plants::filterColumn($division, 'id', Plants::plant)).
                ")";
        if ($type && $type != "all")
            $condition.= ' AND projects_types_id="'.$type.'"';
        if ($plants_id && $plants_id >0 )
            $condition.= ' AND plant.id='.$plants_id;
        if ($selector && count(Plants::filterColumn($selector, 'id', Plants::plant))>0)
            $condition.= ' AND plant.id IN ('.
                implode(",", Plants::filterColumn($selector, 'id', Plants::plant)).
                ")";

        $crit = new CDbCriteria([
            'with' => ['plant'],
            'together' => true,
            'condition' => $condition,
            'limit' => 250,       // this limit is neccessary for the mermaid visualization engine
            'order' => 'start_date asc',
        ]);
        $projects = Projects::model()->findAll($crit);

        $first_project = Projects::model()->find([
            'with' => ['plant'],
            'together' => true,
            'condition' => $condition, 
            'limit' => 1,
            'order' => 'start_date asc',
        ]);

        $last_project = Projects::model()->find([
            'with' => ['plant'],
            'together' => true,
            'condition' => $condition, 
            'limit' => 1,
            'order' => 'end_date desc',
        ]);

        $this->render('gantt', array(
            'projects' => $projects,
            'division' => $division,
            'type' => $type,
            'start_date' => $first_project->start_date ?? '2020-01-01',
            'end_date' => $last_project->end_date ?? '2026-12-31',
        ));
    }

    /**
     * Manages all models.
     */
    public function actionAdmin()
    {
        $model = new Projects('search');
        $model->unsetAttributes(); // clear any default values

        if (isset($_GET['Projects']['isSealed'])) {
            $model->isSealed = $_GET['Projects']['isSealed'];
        }

        if (isset($_GET['Projects'])) {
            $model->attributes = $_GET['Projects'];
        }

        $this->render('admin', array(
            'model' => $model,
        ));
    }

    /**
     * AI-Service: Provide translations through ProgridAi
     */
    public function actionAiTranslate($id, $targetLanguage = 'English') {
        $this->layout = '//layouts/column1';

        $model = $this->loadModel($id);

        $languages = ["English", "German", "Italian", "Dutch", "French", "Danish", "Spanish"];
        // $ai = new AiService(); 
        $renderSrv = new RenderService;
        $ProjectKb = $renderSrv->render($id, 'Projects');

        $prompt = "Hereafter is a single project description. Please provide a translation to $targetLanguage of that project. ".
            "Start with an translation of the title. Do not add AI generated comments to the title ".
            "Put in brackets in a new line as subtitle the original title in source language if the source was in a different language. Put the langauge of the source a the end of the title. ".
            "Please structure the output under the following headlines initial situation, project objectives, results, notes (including the business case if there is one). ".
            "Add a project outline with a summary of project KPIs and milestones but only if these information are available in source. Do not add your own summary of conclusion of the project ".
            "Stick close to what is actually in the project description and do not invent things. If a headline is empty in the source, omit this section in the output ".
            "The project documentation is: ".$ProjectKb;
        $translation = ProgridAi::ask($prompt);

        $this->render('aitranslate', [
            'model' => $model,
            'language' => $targetLanguage,
            'languages' => $languages,
            'translation' => $translation,
        ]);
    }

    public function actionAiSimilarity($id) {
        $this->layout = '//layouts/column1';

        $model = $this->loadModel($id);
        $ai = new AiService(); 
        $ref = $ai->getKbItem($id, 'projects');

        if ($ref != null) {
            $criteria = $ai->getKbProjectsCriteria();
            $criteria->addCondition('projects.doi > 1');
            $ranking = $ai->getRanking($ref->embedding, 'projects', $criteria);
        }
        
        $this->render('aisimilarity', [
            'model' => $model,
            'ranking' => $ranking,
        ]);

    }

    /**
     * Returns the data model based on the primary key given in the GET variable.
     * If the data model is not found, an HTTP exception will be raised.
     *
     * @param integer $id the ID of the model to be loaded
     *
     * @return Projects the loaded model
     *
     * @throws CHttpException
     */
    public function loadModel(int $id)
    {
        $model = Projects::model()->findByPk($id);

        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }

        return $model;
    }

    /**
     * Performs the AJAX validation.
     *
     * @param Projects $model the model to be validated
     */
    protected function performAjaxValidation(Projects $model)
    {
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'projects-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }
    }
}
