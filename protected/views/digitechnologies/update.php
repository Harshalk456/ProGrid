<?php
/* @var $this DigitechnologiesController */
/* @var $model Digitechnologies */

$this->breadcrumbs = array(
	'Digi Technologies' => ['index'],
	$model->name => array('view','id' => $model->digitechnologies_id),
	'Update',
);

$this->menu = array(
	array('label' => 'List Digi Technologies','url' => ['index']),
	array('label' => 'Create Digi Technology','url' => ['create']),
	array('label' => 'View Digi Technology','url' => array('view','id' => $model->digitechnologies_id)),
	array('label' => 'Manage Digi Technologies','url' => ['admin']),
);
?>

<h1>Update Digi Technologies <?php echo $model->digitechnologies_id; ?></h1>

<?php echo $this->renderPartial('_form',array('model' => $model)); ?>