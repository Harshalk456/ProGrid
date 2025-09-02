<?php
/* @var $this ProductsController */

$model = $data['model'];

$this->breadcrumbs = array(
	'Technology Matrix' => ['index'],
	$model->name,
);

$this->menu = array(
	array('label' => 'List Technology Matrixes', 'url' => ['index']),
	array('label' => 'Add New Technology Matrix', 'url' => ['create']),
	array('label' => 'Update Technology Matrix Entry', 'url' => array('update', 'id' => $model->id)),
	array('label' => 'Manage Technology Matrixes', 'url' => ['admin']),
);
?>

<h1><?php echo '#' . $model->id . ' - ' . $model->name; ?></h1>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $data,
	'attributes' => array(
		array(
			'label' => 'Product name',
			'type' => 'raw',
			'value' => $model['name'],
		),
		array(
			'label' => 'Description',
			'type' => 'raw',
			'value' => $model['description'],
		),
		array(
			'label' => 'Plant name',
			'type' => 'raw',
			'value' => function ($data) {
				return CHtml::link($data['plantData']['plant_name'], array('/plants/view', 'id' => $data['plantData']['ids']['plant']));
			},
		),
		array(
			'label' => 'Leading Plant Code',
			'type' => 'raw',
			'value' => $data['plantData']['leading_plant_code'],
		),
		array(
			'label' => 'Plant region',
			'type' => 'raw',
			'value' => $data['plantData']['plant_region'],
		),
		array(
			'label' => 'Plant country',
			'type' => 'raw',
			'value' => $data['plantData']['plant_country'],
		),
		array(
			'label' => 'Plant division',
			'type' => 'raw',
			'value' => $data['plantData']['plant_division'],
		),
		array(
			'label' => 'Product group',
			'type' => 'raw',
			'value' => function ($data) {
				return $data['model']['productGroup']->product_group_name;
			},
		),
		array(
			'label' => 'Business unit',
			'type' => 'raw',
			'value' => function ($data) {
				// @TODO: We only return the BU name of the of the first connect plant here
				foreach ($data['model']->productPlants as $plant)
					return $plant->plant->getBU()->name;
			},
		),
		array(
			'name' => 'Is cost configured',
			'type' => 'boolean',
			'value' => $model['is_cost_configured'],
		),
		array(
			'label' => 'Quantity',
			'type' => 'raw',
			'value' => $model['quantity'],
		),
		array(
			'label' => 'Yearly booked hours',
			'type' => 'raw',
			'value' => $model['yearly_booked_hours'],
		),
	),
));

echo '<br/>';

if (BookedHours::model()->findAllByAttributes(array('products_id' => $model->id)) > 0) {
	echo "<h4>Yearly booked hours per production technology for product</h4>";
	
	$dataProvider = new CActiveDataProvider('BookedHours', array(
		'criteria' => array(
			'condition' => "products_id='" . $model->id . "'",
			'order' => 'year desc, id ASC',
		),
		'pagination' => array(
			'pageSize' => 15,
		),
	));

	$this->widget('bootstrap.widgets.TbGridView', array(
		'dataProvider' => $dataProvider,
		'type' => 'striped',
		'columns' => array(
			'productionTechnology.production_activity',
			'productionTechnology.activity_name',
			'year',
			'value',
		),
	));
}
?>