<?php
/* @var $this PlantsContactsController */
/* @var $data PlantsContacts */

$this->breadcrumbs = array(
	'Plant Contacts' => ['index'],
	$model->plants_contacts_id => array('view', 'id' => $model->plants_contacts_id),
	'Update',
);

$this->menu = array(
	array('label' => 'List Plant Contacts','url' => ['index']),
	array('label' => 'Create Plant Contact','url' => ['create']),
	array('label' => 'View Plant Contact','url' => array('view','id' => $model->plants_contacts_id)),
	array('label' => 'Manage Plant Contacts','url' => ['admin']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Update Plant Contact <?php echo $model->plants_contacts_id; ?></h1>

<?php echo $this->renderPartial('_form',array('model' => $model)); ?>