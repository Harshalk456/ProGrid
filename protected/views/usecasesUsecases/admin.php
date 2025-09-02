<?php
/* @var $this UsecasesUsecasesController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Usecase Relations' => ['index'],
	'Manage',
);

$this->menu = array(
	array('label' => 'List Usecase Relations','url' => ['index']),
	array('label' => 'Create Usecase Relations','url' => ['create']),
);
?>

<h1>Manage Usecase Relations</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'usecases-usecases-grid',
	'dataProvider' => $model->search(),
	'type' => 'striped',
	'filter' => $model,
		'pager' => array(
		'class' => 'bootstrap.widgets.TbPager',
		'displayFirstAndLast' => true,
	),
	'columns' => array(
		'usecases_usecases_id',
		'src_usecases_id',
		'srcUsecases.name',
		'dest_usecases_id',
		'destUsecases.name',
		'relation',
		array(
			'class' => 'bootstrap.widgets.TbButtonColumn',
		),
	),
)); ?>
