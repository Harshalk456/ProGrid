<?php
/* @var $this MachinesTagsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Machine Tags' => ['index'],
	'Manage',
);

$this->getMenu();

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('machines-tags-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Machine Tags</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php echo CHtml::link('Advanced Search', '#', ['class' => 'search-button btn']); ?>
<div class="search-form" style="display:none">
<?php $this->renderPartial('_search', array(
	'model' => $model,
)); ?>
</div><!-- search-form -->

<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'machines-tags-grid',
	'dataProvider' => $model->search(),
	'filter' => $model,
	'template' => Ytk::paginationTemplate(),
	'pager' => array(
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
		'displayFirstAndLast' => true,
	),
	'columns' => array(
		'machines_tags_id',
		'machines_id',
		'key',
		'value',
		array(
			'class' => 'bootstrap.widgets.TbButtonColumn',
		),
	),
)); ?>

	