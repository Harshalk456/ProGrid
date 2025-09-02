<?php
/* @var $this UsecasesController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Usecases' => ['index'],
	'Manage',
);

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Manage Usecases</h1>

<p>
	You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
	or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'usecases-grid',
	'dataProvider' => $model->search(),
	'type' => 'striped',
	'filter' => $model,
	'pager' => array(
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
		'displayFirstAndLast' => true,
	),
	'columns' => array(
		'usecases_id',
		'name',
		'description',
		[
			'name' => 'department',
			'value' => function($data) { echo implode(', ', $data->department); }
		],
		[
			'name' => 'scope',
			'value' => function($data) { echo implode(', ', $data->scope); }
		],
		'related_program',
		array(
			'class' => 'bootstrap.widgets.TbButtonColumn',
            'template' => '{view} {update}',
		),
	),
)); ?>
	