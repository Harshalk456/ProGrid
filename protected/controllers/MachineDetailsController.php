<?php

/**
 * Class MachineDetailsController
 */
class MachineDetailsController extends Controller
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
                'actions' => ['delete', 'create', 'update'],
                'expression' => 'UserIdentity::hasRole(["plantmanager","industrialengineer"])',
            ),
            array(
                'deny', // deny all users
                'users' => ['*'],
            ),
        );
    }

    /**
     * Deletes a particular model.
     *
     * @param integer $id the ID of the model to be deleted
     */
    public function actionDelete(int $id)
    {
        $transaction = Yii::app()->db->beginTransaction();
        $machinesId = $this->loadModel($id)->machines_id;

        try {
            $this->loadModel($id)->delete();
            $transaction->commit();
            Yii::log('Delete machine yearly entry with id  ' . $id, 'info', 'activity.MachineDetails');
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::log('Delete machine yearly entry failed with error: ' . $e->getMessage(), 'error', 'activity.MachineDetails');
            $this->render('../site/error');

            return;
        }

        // if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
        if (!isset($_GET['ajax'])) {
            $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : ['machines/update', 'id' => $machinesId]);
        }
    }

    /**
     * Returns the data model based on the primary key given in the GET variable.
     * If the data model is not found, an HTTP exception will be raised.
     *
     * @param integer $id the ID of the model to be loaded
     * 
     * @return MachineDetails the loaded model
     * 
     * @throws CHttpException
     */
    public function loadModel(int $id)
    {
        $model = MachineDetails::model()->findByPk($id);

        if ($model === null) {
            throw new CHttpException(404, 'The requested MachineDetails model does not exist.');
        }

        return $model;
    }

    /**
     * Method used to create a new entry for the Machine Details
     *
     * @param integer $machineId
     * 
     * @return void
     */
    public function actionCreate(int $machineId)
    {
        $model = new MachineDetails();
        $machinesModel = Machines::model()->findByPk($machineId);

        if (isset($_POST['MachineDetails'])) {
            $model->machines_id = $machineId;
            $model->attributes = $_POST['MachineDetails'];

            try {
                if ($model->save()) {
                    Yii::log('Updated machine yearly details for machine with id  ' . $machineId, 'info', 'activity.MachineDetails');
                    $this->redirect(array('machines/view', 'id' => $machineId));
                }
            } catch (Exception $e) {
                Yii::log('Updated machine yearly details for machine failed with error: ' . $e->getMessage(), 'error', 'activity.MachineDetails');
                $this->render('../site/error');

                return;
            }
        }

        $this->render('create', array(
            'model' => $model,
            'machinesModel' => $machinesModel
        ));
    }

    /**
     * Method used to update the changes in a machine details entry
     *
     * @param integer $machineDetailsId
     * 
     * @return void
     */
    public function actionUpdate(int $machineDetailsId)
    {
        $model = $this->loadModel($machineDetailsId);
        $machinesModel = Machines::model()->find($model->machines_id);

        if (isset($_POST['MachineDetails'])) {
            try {
                $model->attributes = $_POST['MachineDetails'];

                if ($model->save()) {
                    Yii::log('Updated machine yearly details for machine with id  ' . $model->machines_id, 'info', 'activity.MachineDetails');
                    $this->redirect(array('machines/view', 'id' => $model->machines_id));
                }
            } catch (Exception $e) {
                Yii::log('Update machine yearly details failed with error: ' . $e->getMessage(), 'error', 'activity.MachineDetails');
                $this->render('../site/error');

                return;
            }
        }

        $this->render('update', array(
            'model' => $model,
            'machinesModel' => $machinesModel
        ));
    }
}
