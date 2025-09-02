<?php
/* @var $this UsecasesUsecasesController */
/* @var $model UsecasesUsecases */

$this->breadcrumbs = array(
	'Usecase Relations' => ['index'],
	$model->usecases_usecases_id,
);

$this->menu = array(
	array('label' => 'List Usecase Relations','url' => ['index']),
	array('label' => 'Create Usecase Relations','url' => ['create']),
	array('label' => 'Update Usecase Relations','url' => array('update','id' => $model->usecases_usecases_id)),
	array('label' => 'Delete Usecase Relations','url' => '#','linkOptions' => array('submit' => array('delete','id' => $model->usecases_usecases_id),'confirm' => 'Are you sure you want to delete this item?')),
	array('label' => 'Manage Usecase Relations','url' => ['admin']),
);
?>

<h1>View Usecase Relations #<?php echo $model->usecases_usecases_id; ?></h1>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $model,
	'attributes' => array(
		'usecases_usecases_id',
		'src_usecases_id',
		'dest_usecases_id',
		'destUsecases:linkview:Destination Name',
		'relation',
		'srcUsecases:linkview:Source Name',
	),
)); ?>
