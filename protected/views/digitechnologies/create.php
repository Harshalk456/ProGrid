<?php
/* @var $this DigitechnologiesController */
/* @var $model Digitechnologies */

$this->breadcrumbs = array(
	'Digi Technologies' => ['index'],
	'Create',
);

$this->menu = array(
	array('label' => 'List Digi Technologies', 'url' => ['index']),
	array('label' => 'Manage Digi Technologies', 'url' => ['admin']),
);
?>

<h1>Create Digi Technology</h1>

<?php echo $this->renderPartial('_form', array('model' => $model)); ?>