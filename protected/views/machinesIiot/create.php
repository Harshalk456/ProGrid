<?php
/* @var $this MachinesIiotController */
/* @var $model MachinesIiot */

$this->breadcrumbs = [
	'Machines Iiots' => ['index'],
	'Create',
];

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Create Machine IIoT Record</h1>

<?php echo $this->renderPartial('_form', ['model' => $model]); ?>