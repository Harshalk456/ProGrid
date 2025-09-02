<?php
/* @var $this EnablersController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Enablers' => ['index'],
	'Manage',
);

$this->menu = array(
	array('label' => 'List Enablers','url' => ['index']),
	array('label' => 'Create Enablers','url' => ['create']),
);
?>

<h1>Manage Enablers</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'enablers-grid',
	'dataProvider' => $model->search(),
	'type' => 'striped',
	'filter' => $model,
		'pager' => array(
		'class' => 'bootstrap.widgets.TbPager',
		'displayFirstAndLast' => true,
	),
	'columns' => array(
		'enablers_id',
		'name',
		'description',
		'data_url',
		'category',
		'process_owner',
		array(
			'class' => 'bootstrap.widgets.TbButtonColumn',
		),
	),
)); ?>

	