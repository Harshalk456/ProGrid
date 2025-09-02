<?php
/* @var $this MachinesController */
/* @var $model Machines */

$this->breadcrumbs = array(
    'Machines' => ['index'],
    'Manage',
);

$this->menu = array(
	array('label' => 'Create Machine', 'url' => ['create']),
	array('label' => 'List Machines', 'url' => ['index']),
    array('label' => 'Manage Machines', 'url' => ['admin']),
    array('label' => 'Machines Charts', 'url' => ['technicalCharts']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this)." Manage Machines"; ?></h1>

<p>
    You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
    or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<div style="overflow-y: auto">
    <?php $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'machines-grid',
        'dataProvider' => $model->search(),
        'type' => 'striped',
        'filter' => $model,
        'columns' => array(
            array(
                'class' => 'bootstrap.widgets.TbButtonColumn',
            ),
            array(
                'name' => 'Plant Name',
                'value' => 'CHtml::value($data, "plant.name")',
                'filter' => CHtml::activeTextField($model, 'plant_search'),
            ),
            array(
                'name' => 'Activity Name',
                'value' => 'CHtml::value($data,"productionTechnology.activity_name")',
                'filter' => CHtml::activeTextField($model, 'production_technology_search'),
            ),
            array(
                'name' => 'Machine Name',
                'value' => function ($data) {
                    echo CHtml::link($data->machine_name, array('/machines/view', 'id' => $data->machine_id));
                },
                'filter' => CHtml::activeTextField($model, 'machine_name'),
            ),
            'fabrication_year',
            'original_capex',
            'control_type',
            'windows_version',
            'is_dnc_connected',
            'cam_system',
            'original_capex',
            'width',
            'length',
        ),
        'pager' => array(
            'class' => 'bootstrap.widgets.TbPager',
            'htmlOptions' => ['class' => 'pagination-progrid'],
            'displayFirstAndLast' => true,
        ),
    )); ?>
</div>