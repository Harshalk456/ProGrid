<?php
/* @var $this EnablersController */
/* @var $model Enablers */

$this->breadcrumbs = array(
	'Enablers' => ['index'],
	$model->name,
);

$this->menu = array(
	array('label' => 'List Enablers','url' => ['index']),
	array('label' => 'Create Enablers','url' => ['create']),
	array('label' => 'Update Enablers','url' => array('update','id' => $model->enablers_id)),
	array('label' => 'Delete Enablers','url' => '#','linkOptions' => array('submit' => array('delete','id' => $model->enablers_id),'confirm' => 'Are you sure you want to delete this item?')),
	array('label' => 'Manage Enablers','url' => ['admin']),
);
?>

<h1>View Enablers #<?php echo $model->enablers_id; ?></h1>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $model,
	'attributes' => array(
		'enablers_id',
		'name',
		'description',
		'data_url:link',
		'category',
		'process_owner',
		'progress',
	),
)); ?>
