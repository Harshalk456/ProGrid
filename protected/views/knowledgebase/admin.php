<?php
/* @var $this KnowledgebaseController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = [
	'Knowledgebases' => ['index'],
	'Manage',
];

$this->getMenu();

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('knowledgebase-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Knowledgebases</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php echo CHtml::link('Advanced Search', '#', ['class' => 'search-button btn']); ?>
<div class="search-form" style="display:none">
<?php $this->renderPartial('_search', [
	'model' => $model,
]); ?>
</div><!-- search-form -->

<?php $this->widget('bootstrap.widgets.TbGridView', [
	'id' => 'knowledgebase-grid',
	'dataProvider' => $model->search(),
	'filter' => $model,
	'template' => Ytk::paginationTemplate(),
	'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'displayFirstAndLast' => true,
	],
	'columns' => [
		'knowledgebase_id',
		'model',
		'src_id',
		'embedding_model',
		'updated_at',
		// 'embedding',
		[
			'class' => 'bootstrap.widgets.TbButtonColumn',
		],
	],
]); ?>

	