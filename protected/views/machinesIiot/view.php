<?php
/* @var $this MachinesIiotController */
/* @var $model MachinesIiot */

$this->breadcrumbs = [
	'Machine IIoT' => ['index'],
	$model->machines_iiot_id,
];

$this->getMenu($model);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> View Machine IIoT #<?php echo $model->machines_iiot_id; ?></h1>

<?php echo $this->renderPartial('_viewlist', ['model' => $model]); ?>
