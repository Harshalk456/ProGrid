<?php
/* @var $this KpiController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'KPIs' => ['index'],
	'Manage',
);

$this->menu = array(
	array('label' => 'List KPI','url' => ['index']),
	array('label' => 'Overview', 'url' => ['overview']),
	array('label' => 'Create KPI','url' => ['create']),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('kpi-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1><?php echo Pmp::getModelIconImg($this)." Manage KPIs"; ?></h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php echo CHtml::link('Advanced Search', '#', ['class' => 'search-button btn']); ?>
<div class="search-form" style="display:none">
<?php $this->renderPartial('_search',array(
	'model' => $model,
)); ?>
</div><!-- search-form -->

<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'kpi-grid',
	'dataProvider' => $model->search(),
	'type' => 'striped',
	'filter' => $model,
	'template' => Ytk::paginationTemplate(),
	'pager' => array(
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
		'displayFirstAndLast' => true,
	),
	'columns' => array(
		'id',
		'shortname',
		'name',
		'description',
		'category',
		'unit',
		/*
		'type',
		*/
		array(
			'class' => 'bootstrap.widgets.TbButtonColumn',
		),
	),
)); ?>

	