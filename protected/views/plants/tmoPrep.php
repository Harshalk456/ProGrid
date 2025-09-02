<?php
/* @var $this PlantsController */
/* @var $dataProvider Plants */
/* @var $year  */

$this->breadcrumbs = array(
	'Plants' => ['index'],
	'TMO Prepare Tool',
);
?>   

<div class="pull-right">
<?php 
    $month = $_GET['month'] ?? date('m');
    // count number of existing items
    $cnt = PlantKpi::getKpiAggregation('count', Kpi::tmo_savings_actual, null, $year, $month);
    $this->widget('bootstrap.widgets.TbButtonGroup', [
        'size' => 'small', 
        'type' => 'null', 
        'htmlOptions' => ['class' => 'filter-btn'],
        'buttons' => [
			['label' => "Freeze ($cnt) for $year/$month", 'url' => ['plants/tmoPrep', 'cmd' => 'compute_actual', 'year' => "year", 'month' => $month], 'visible' => UserIdentity::hasRole('admin')],
			['label' => '', 'htmlOptions' => ['class' => 'invisible']],
            ['label' => 'Monthly', 'url' => ['plants/tmoPrep', 'cmd' => 'monthly']],
            ['label' => 'Analysis', 'url' => ['plants/tmoPrepAnalysis']],
            ['label' => 'View Table', 'url' => ['plants/kpiTmotable']],
			['label' => '', 'htmlOptions' => ['class' => 'invisible']],
            ['label' => 'Edit FY'.Pmp::lastYear, 'url' => ['plants/updateTmoSavingActual']],
			['label' => '', 'htmlOptions' => ['class' => 'invisible']],
            ['label' => 'Project Download', 'url' => ['projects/download']],
		],
	]);
?>
</div>

<h1>TMO Prepare Tool</h1>

<div class="overflow">
<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'projects-grid',
	'dataProvider' => $dataProvider,
	'type' => 'striped',
	'columns' => array(
        array(
			'name' => 'Name',
			'value' => function($data){ echo CHtml::link($data->name, ['savingsLx', 'scope' => $data->id, 'group' => 'plant']); },
        ),
		'ru',
		array(
			'header' => 'Actual (DoI5) p.m. only this year',
			'value' => function($data) { echo number_format(($data->getTargetDoi5() - PlantKpi::getKpiAggregation('sum',Kpi::tmo_savings_actual,$data->id,Pmp::lastYear,0))/12,2); },		// <-- diese Formel anpassen mit kpi211 von letztem Jahr und davon ein 12-tel
		),
		array(
            'header' => CHtml::encode('Forecast (DoI1-4) p.m.'),
            'type' => 'raw',
			'value' => function($data) { echo number_format(($data->getTargetDoi1()+$data->getTargetDoi2()+$data->getTargetDoi3()+$data->getTargetDoi4())/12,2); },
		),
		array(
            'header' => CHtml::encode('Forecast (DoI1-4) p.a.'),
            'type' => 'raw',
			'value' => function($data) { echo number_format($data->getTargetDoi1()+$data->getTargetDoi2()+$data->getTargetDoi3()+$data->getTargetDoi4(),2); },
			'htmlOptions' => ['class' => 'muted'],
		),
		array(
			'header' => 'Actual (DoI5) p.a.',
			'value' => function($data) { echo number_format($data->getTargetDoi5(),2); },
			'htmlOptions' => ['class' => 'muted'],
		),
		array(
			'header' => 'tmo_savings_actual (DoI5) from last year',
			'value' => function($data) { echo number_format(PlantKpi::getKpiAggregation('sum',Kpi::tmo_savings_actual,$data->id,Pmp::lastYear,0),2); },
			'htmlOptions' => ['class' => 'muted'],
		),
		array(
			'header' => 'Delta Actual (DoI5) since FY(last year) p.a.',
			'value' => function($data) { echo number_format($data->getTargetDoi5() - PlantKpi::getKpiAggregation('sum',Kpi::tmo_savings_actual,$data->id,Pmp::lastYear,0),2); },	// <-- diese Formel anpassen mit kpi211 von letztem Jahr
			'htmlOptions' => ['class' => 'muted'],
		),
		array(
			'name' => 'Total Identified Potential',
			'value' => function($data) use ($year) { echo number_format($data->getSavingsTarget(),2); },
			'htmlOptions' => ['class' => 'muted'],
		),
	),
)); ?>
</div>