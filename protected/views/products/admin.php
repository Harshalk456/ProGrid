<?php
/* @var $this ProductsController */
/* @var $model Products */

$this->breadcrumbs = array(
	'Technology Matrix' => ['index'],
	'Manage',
);

$this->menu = [
	['label' => 'Add New Technology Matrix', 'url' => ['create']],
	['label' => 'List Technology Matrixes', 'url' => ['index']],
	['label' => 'Technology Matrixes Charts', 'url' => ['charts']],
];
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Manage Technology Matrixes</h1>

<p>
	You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
	or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<div style="overflow-y: auto">
	<?php $this->widget('bootstrap.widgets.TbGridView', array(
		'id' => 'products-grid',
		'dataProvider' => $model->search(),
		'type' => 'striped',
		'filter' => $model,
		'columns' => array(
			array(
				'class' => 'bootstrap.widgets.TbButtonColumn',
			),
			'name',
			'description',
			array(
				'name' => 'Product Group',
				'value' => 'CHtml::value($data,"productGroup.product_group_name")',
				'filter' => CHtml::activeTextField($model, 'product_group_search'),
			),
			// @TODO: This needs to be refactored, also taking into account multiple plant assignments
			// array(
			// 	'name' => 'Business Unit',
			// 	'value' => 'CHtml::value($data,"businessUnit.name")',
			// 	'filter' => CHtml::activeTextField($model, 'business_unit_search'),
			// ),
			array(
				'name' => 'is_cost_configured',
				'type' => 'boolean',
				'filter' => array(0 => 'No', 1 => 'Yes'),
			),
			'quantity',
			'yearly_booked_hours',
		),
		'pager' => [
			'class' => 'bootstrap.widgets.TbPager',
			'htmlOptions' => ['class' => 'pagination-progrid'],
			'displayFirstAndLast' => true,
		],
	)); ?>
</div>