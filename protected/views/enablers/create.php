<?php
/* @var $this EnablersController */
/* @var $model Enablers */

$this->breadcrumbs = array(
	'Enablers' => ['index'],
	'Create',
);

$this->menu = array(
	array('label' => 'List Enablers', 'url' => ['index']),
	array('label' => 'Manage Enablers', 'url' => ['admin']),
);
?>

<h1>Create Enablers</h1>

<?php echo $this->renderPartial('_form', array('model' => $model)); ?>