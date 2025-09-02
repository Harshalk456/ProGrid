<?php
/* @var $this PlantsContactsController */
/* @var $data PlantsContacts */

$this->breadcrumbs = array(
	'Plant Contacts' => ['index'],
	'Create',
);

$this->menu = array(
	array('label' => 'List Plant Contacts', 'url' => ['index']),
	array('label' => 'Manage Plant Contacts', 'url' => ['admin']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Create Plant Contacts</h1>

<?php echo $this->renderPartial('_form', array('model' => $model)); ?>