<?php
/* @var $this DigitechnologiesController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Digi Technologies',
);

$this->menu = array(
	array('label' => 'Create Digi Technology', 'url' => ['create']),
	array('label' => 'Manage Digi Technologies', 'url' => ['admin']),
);
?>

<h1>Digi Technologies</h1>

<?php $this->widget('bootstrap.widgets.TbListView', array(
	'dataProvider' => $dataProvider,
		'itemView' => '_view',
)); ?>
