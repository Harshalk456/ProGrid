<?php
/* @var $this EnablersController */
/* @var $model Enablers */

$this->breadcrumbs = array(
	'Enablers' => ['index'],
	$model->name => array('view','id' => $model->enablers_id),
	'Update',
);

$this->menu = array(
	array('label' => 'List Enablers','url' => ['index']),
	array('label' => 'Create Enablers','url' => ['create']),
	array('label' => 'View Enablers','url' => array('view','id' => $model->enablers_id)),
	array('label' => 'Manage Enablers','url' => ['admin']),
);
?>

<h1>Update Enablers <?php echo $model->enablers_id; ?></h1>

<?php echo $this->renderPartial('_form',array('model' => $model)); ?>