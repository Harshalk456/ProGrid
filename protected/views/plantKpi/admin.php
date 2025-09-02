<?php
/* @var $this PlantKpiController */
/* @var $model PlantKpi */

$this->breadcrumbs = array(
    'Plant KPI' => ['index'],
    'Manage',
);

$this->menu = array(
    array('label' => 'List Plant KPI', 'url' => ['index']),
    array('label' => 'Create Plant KPI', 'url' => ['create']),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$('#plant-kpi-grid').yiiGridView('update', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Manage Plant Kpis</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php $this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'plant-kpi-grid',
    'dataProvider' => $model->search(),
    'type' => 'striped', 
    'filter' => $model,
    'columns' => array(
        array(
            'class' => 'bootstrap.widgets.TbButtonColumn',
        ),
        'id',
        'plants_id',
        'kpi_id',
        'year',
        'month',
        'value',
    ),
    'pager' => array(
        'class' => 'bootstrap.widgets.TbPager',
        'htmlOptions' => ['class' => 'pagination-progrid'],
        'displayFirstAndLast' => true,
    ), 
));?>
