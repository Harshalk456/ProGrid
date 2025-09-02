<?php
/* @var $this ImplementationsController */
/* @var $model Implementations */

$this->breadcrumbs = array(
	'Implementations' => ['index'],
	'Create',
);

$this->getMenu();?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Create Implementations</h1>

<?php echo $this->renderPartial('_form', array('model' => $model, 'planning_mode' => true)); ?>