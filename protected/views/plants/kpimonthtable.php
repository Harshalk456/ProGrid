<?php
/* @var $this PlantsController */
/* @var $model Plants */

// default settings
$year = $_GET['year'] ?? Pmp::currentYear;
$kpi_id = $_GET['kpi_id'] ?? Kpi::tmo_savings_actual;
$filter = $_GET['filter'] ?? '';

$this->breadcrumbs = array(
	'Plants' => ['index'],
    'KPI Month Table - '.Kpi::getKpiName($kpi_id),
);?>

<div class="row">
	<div class="span6">
        <h1>KPI Month Table <small>(<?php echo Kpi::getKpiName($kpi_id);?>)</small></h1>
	</div>
    <div class="pull-right">
    <?php 
        Pmp::createFilterButtons([
            'filter' => ['all','MPS','LPT','FHT','RT','SFT','FT'],
            'kpi_id' => $kpi_ids,
            'year' => CHtml::listData(PlantKpi::model()->findAll(['distinct' => true, 'order' => 'year asc']), 'year','year'),
        ], ['filter' => $filter, 'kpi_id' => $kpi_id, 'year' => $year ], true);
        ?>
        <button id="copyExcel" class="btn btn-progrid-primary"><i class="icon-share customize-icon-label"></i></button>
    </div>
</div>

<?php
    // get the desired kpi from the database with the custom formatting options for this view
    function getKpi($kpi_id, $plants_id, int $year, int $month=0) {
        $item = PlantKpi::model()->findByAttributes(['plants_id' => $plants_id, 'kpi_id' => $kpi_id, 'year' => $year, 'month' => $month]);
        if (isset($item))
            return number_format($item->value, 2);
        else
            return '<span class="muted">N/A</span>';
    }

    // standard columns for visualization
    $cols = [
        'id',
        'name',
        'ru',
        'division.name',
    ];

    // fill table columns with monthly KPIs in selected year
    foreach (range(1, 12) as $month) {
        $cols[] = [
            'header' => "$month/$year",
            'value' => function($data) use($kpi_id, $year, $month) { echo getKpi($kpi_id, $data->id, $year, $month); },
        ];
    }
    $this->widget('bootstrap.widgets.TbGridView', [
        'id' => 'plants-grid',
        'dataProvider' => $dataProvider,
        'type' => 'striped',
        'columns' => $cols,
    ]); 
?>

<script>
    // add event handler to our "copy" button
    $('#copyExcel').on('click', function() { copyTableToClipboard() } );
</script>
