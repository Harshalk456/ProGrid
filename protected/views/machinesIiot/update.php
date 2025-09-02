<?php
/* @var $this MachinesIiotController */
/* @var $model MachinesIiot */

$this->breadcrumbs = [
	'Machine IIoT' => ['index'],
	$model->machines_iiot_id => ['view', 'id' => $model->machines_iiot_id],
	'Update',
];

$this->getMenu($model);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Update Machine IIoT Record <?php echo $model->machines_iiot_id; ?></h1>

<?php echo $this->renderPartial('_form', ['model' => $model]); ?>