<?php

/**
 * FrameController Class
 * This class is used as "public" access view, e.g. when ProGrid pages are embedded into other pages
 * as iframe
 */
class FrameController extends Controller
{
    /**
     * @var string the default view is fullscreen with restrictured menu and withput side menu
     */
    public $layout = '//layouts/fullscreen';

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
            array('allow', // allow the role viewer to perform
                'actions' => ['matrix', 'projectDashboard', 'projectDashboardPlant', 'worldmap'],
                'users' => ['*'],
            ),
            array('allow', // allow authenticated user the following actions
                'actions' => [''],
                'users' => ['@'],
            ),
            array('deny', // deny all users
                'users' => ['*'],
            ),
        );
    }

    public function actionMatrix() {
        $this->render('//Usecases/usecasesMatrix', array(
        ));
    }

    public function actionProjectDashboard() {
        $this->render('ProjectDashboard');
    }

    public function actionProjectDashboardPlant($id=1) {
        $this->render('ProjectDashboardPlant', [
            'id' => $id,
        ]);
    }

    public function actionWorldmap() {
        $this->render('//site/pages/worldmap');
    }

    /**
     * Displays a particular model. 
     *
     * @param integer $id the ID of the model to be displayed
     *
     * @return void
     * 
     * This is testcode (therefore private) as boilerplate to create new handlers
     */
    private function actionView(int $id)
    {
        $this->layout = "//layouts/fullscreen";
        // $this->redirect(['http://localhost:8080/index.php?r=frame/view&id=1, 'plant' => $id]);
        // $this->forward("plants/view&id=1");
        $this->render('//plants/lean', array(
            'plants_id' => $id,
            'filter' => 'all',
            'year' => 2022,
            'model' => $this->loadModel($id),
        ));
    }
}
