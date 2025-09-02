<?php
/* @var $this UserPoliciesController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'User Policies' => ['index'],
	'Manage',
);

$this->getMenu();

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('user-policies-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Manage User Policies</h1>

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
	'id' => 'user-policies-grid',
	'dataProvider' => $model->search(),
	'filter' => $model,
	'template' => Ytk::paginationTemplate(),
	'pager' => array(
		'class' => 'bootstrap.widgets.TbPager',
		'displayFirstAndLast' => true,
	),
	'columns' => array(
		'user_policies_id',
		array(
			'name' => 'Username',
			'value' => function($data) { echo $data->user->username; },
			'filter' => CHtml::activeTextField($model, 'name_search'),
		),		
		'assets:array',
		'data:array',
		array(
			'class' => 'bootstrap.widgets.TbButtonColumn',
		),
	),
)); ?>

	