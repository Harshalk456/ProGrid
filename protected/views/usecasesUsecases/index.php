<?php
/* @var $this UsecasesUsecasesController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Usecase Relations',
);

$this->menu = array(
	array('label' => 'Create Usecase Relations', 'url' => ['create']),
	array('label' => 'Manage Usecase Relations', 'url' => ['admin']),
);
?>

<h1>Usecase Relations</h1>

<?php $this->widget('bootstrap.widgets.TbListView', array(
	'dataProvider' => $dataProvider,
		'itemView' => '_view',
)); ?>
