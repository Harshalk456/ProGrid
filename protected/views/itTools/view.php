<?php
/* @var $this ItToolsController */
/* @var $model ItTools */

$this->breadcrumbs = array(
	'IT Tools' => array('index'),
	$model->name,
);

$this->getMenu($model);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> View IT Tools #<?php echo $model->id; ?></h1>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $model,
	'attributes' => array(
		'id',
		'plants.name',
		'name',
		'longname',
		'category',
		'erp_connected',
		'updated',
	),
)); ?>
