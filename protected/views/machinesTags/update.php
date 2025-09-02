<?php
/* @var $this MachinesTagsController */
/* @var $model MachinesTags */

$this->breadcrumbs = array(
	'Machine Tags' => ['index'],
	$model->machines_tags_id => array('view', 'id' => $model->machines_tags_id),
	'Update',
);

$this->getMenu($model);
?>

<h1>Update Machine Tag <?php echo $model->machines_tags_id; ?></h1>

<?php echo $this->renderPartial('_form', array('model' => $model)); ?>