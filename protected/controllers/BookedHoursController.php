<?php

/**
 * Class BookedHoursController
 */
class BookedHoursController extends Controller
{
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
				'actions' => ['index', 'view'],
				'expression' => 'UserIdentity::hasRole("viewer")',
			),
			array(
				'allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions' => ['create', 'update', 'admin', 'delete'],
				'expression' => 'UserIdentity::hasRole("admin")',
			),
			array(
				'deny',  // deny all users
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
	 * @return BookedHours the loaded model
	 * 
	 * @throws CHttpException
	 */
	public function loadModel(int $id): BookedHours
	{
		$model = BookedHours::model()->findByPk($id);

		if ($model === null) {
			throw new CHttpException(404, 'The requested page does not exist.');
		}

		return $model;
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
			$this->loadModel($id)->delete();
			$transaction->commit();
			Yii::log('Deleted booked hours entry with id  ' . $id, 'info', 'activity.BookedHours');
		} catch (Exception $e) {
			$transaction->rollBack();
			Yii::log('Deleted product failed with error: ' . $e->getMessage(), 'error', 'activity.BookedHours');
			$this->render('../site/error');

			return;
		}

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if (!isset($_GET['ajax'])) {
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : ['admin']);
		}
	}
}
