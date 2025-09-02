<?php
/* @var $this UsecasesController */
/* @var $model Usecases */

$this->breadcrumbs = array(
	'Usecases' => ['index'],
	'Create',
);

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Create Usecases</h1>

<?php echo $this->renderPartial('_form', array('model' => $model)); ?>