<?php
/* @var $this EnablersController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Enablers',
);

$this->menu = array(
	array('label' => 'Create Enablers', 'url' => ['create']),
	array('label' => 'Manage Enablers', 'url' => ['admin']),
);
?>

<h1>Enablers</h1>

<?php $this->widget('bootstrap.widgets.TbListView', array(
	'dataProvider' => $dataProvider,
		'itemView' => '_view',
)); ?>
