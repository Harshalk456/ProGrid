<?php
/* @var $this UsecasesUsecasesController */
/* @var $model UsecasesUsecases */

$this->breadcrumbs = array(
	'Usecase Relations' => ['index'],
	$model->usecases_usecases_id => array('view','id' => $model->usecases_usecases_id),
	'Update',
);

$this->menu = array(
	array('label' => 'List Usecase Relations','url' => ['index']),
	array('label' => 'Create Usecase Relations','url' => ['create']),
	array('label' => 'View Usecase Relations','url' => array('view','id' => $model->usecases_usecases_id)),
	array('label' => 'Manage Usecase Relations','url' => ['admin']),
);
?>

<h1>Update UsecasUsecase Relations <?php echo $model->usecases_usecases_id; ?></h1>

<?php echo $this->renderPartial('_form',array('model' => $model)); ?>