<?php
/* @var $this DigitechnologiesController */
/* @var $model Digitechnologies */

$this->breadcrumbs = array(
	'Digi Technologies' => ['index'],
	$model->name,
);

$this->menu = array(
	array('label' => 'List Digi Technologies','url' => ['index']),
	array('label' => 'Create Digi Technology','url' => ['create']),
	array('label' => 'Update Digi Technology','url' => array('update','id' => $model->digitechnologies_id)),
	array('label' => 'Delete Digi Technology','url' => '#','linkOptions' => array('submit' => array('delete','id' => $model->digitechnologies_id),'confirm' => 'Are you sure you want to delete this item?')),
	array('label' => 'Manage Digi Technologies','url' => ['admin']),
);
?>

<h1>View Digi Technology #<?php echo $model->digitechnologies_id; ?></h1>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $model,
	'attributes' => array(
		'digitechnologies_id',
		'name',
		'description',
		'data_url:link',
		'category',
		'provider',
	),
)); ?>
