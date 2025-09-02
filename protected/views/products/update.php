<?php
/* @var $this ProductsController */
/* @var $model Products */

$this->breadcrumbs = array(
	'Technology Matrix' => ['index'],
	$model->name => array('view', 'id' => $model->id),
	'Update',
);

$this->menu = array(
	array('label' => 'List Technology Matrixes', 'url' => ['index']),
	array('label' => 'Add New Technology Matrix', 'url' => ['create']),
	array('label' => 'Manage Technology Matrixes', 'url' => ['admin']),
);
?>

<h1>Update Technology Matrix Entry <?php echo $model->id; ?></h1>

<?php $this->renderPartial('_updateform', array('model' => $model, 'productPlants' => $productPlants)); ?>