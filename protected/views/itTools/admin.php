<?php
/* @var $this ItToolsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'IT Tools' => array('index'),
	'Manage',
);

$this->getMenu();

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('it-tools-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Manage IT Tools</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php echo CHtml::link('Advanced Search', '#', array('class' => 'search-button btn')); ?>
<div class="search-form" style="display:none">
<?php $this->renderPartial('_search', array(
	'model' => $model,
)); ?>
</div><!-- search-form -->

<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'it-tools-grid',
	'dataProvider' => $model->search(),
	'filter' => $model,
	'template' => Ytk::paginationTemplate(),
	'pager' => array(
		'class' => 'bootstrap.widgets.TbPager',
		'displayFirstAndLast'=>true,
	),
	'columns' => array(
		'id',
		'plants_id',
		'name',
		'longname',
		'category',
		'erp_connected',
		array(
			'class' => 'bootstrap.widgets.TbButtonColumn',
		),
	),
)); ?>

	