<?php
/* @var $this GprController */
/* @var $data nested array with data to be rendered  */

$this->breadcrumbs = [
	'GPR' => ['index'],
	'Layer',
];
?>

<?php
// render the data provider

$L2ID = $_GET['L2ID'] ?? 102;
?>

<div class="pull-right">
<?php
    // populate plants selector
	$opts = CHtml::listdata(Plants::model()->active()->findAll(), 'L2ID', 'name' );
	$plant_buttons = [];
	foreach ($opts as $id => $tag) {
		array_push($plant_buttons, array('label' => $tag, 'url' => array('gpr/layer', 'L2ID' => $id)));
	}    
	$this->widget('bootstrap.widgets.TbButtonGroup', array(
		'size' => 'small', // null, 'large', 'small' or 'mini'
		'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
		'htmlOptions' => ['class' => 'filter-btn'],
		'buttons' => array(
			array(
				'label' => 'Plant', 
				'items' => $plant_buttons,
			),
		),
	));
?>
</div>

<h1>GPR View <small><?php echo "$L2ID ({$opts[$L2ID]})"; ?></small></h1>
<?php
    $model = Plants::model()->findByAttributes(['L2ID' => $L2ID]);

    $dataProvider = new CActiveDataProvider('layer', [
        'criteria' => [ 'condition' => 'plants_id = '.$model->id],
        'pagination' => ['pageSize' => 25],
    ]);

    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'projects-grid',
        'dataProvider' => $dataProvider,
        'type' => 'striped',
        'pager' => array( // customize the pager control
            'class' => 'bootstrap.widgets.TbPager',
            'htmlOptions' => ['class' => 'pagination-progrid'],
            'displayFirstAndLast' => true,
        ),
        'columns' => array(
            'layer_id',
            'name',
            'level',
            'dirindir',
            [
                'name' => '# Items',
                'value' => function($data) { return Gpr::model()->countByAttributes(['layer_id' => $data->layer_id]); }
            ],
            'valid_from',
            'valid_until',
        ),
    ));