<?php
/* @var $this MachinesTagsController */
/* @var $model MachinesTags */

$this->breadcrumbs = array(
	'Machine Tags' => ['index'],
	'Create',
);

$this->getMenu();
?>

<h1>Create Machine Tags</h1>

Machine Tags are used to classify machines with an IIoT connection.

<?php echo $this->renderPartial('_form', array('model' => $model)); ?>