<?php
/* @var $this PlantsController */
/* @var $model Plants */

$this->breadcrumbs = array(
	'Plants' => ['index'],
	'KPI Table' => ['plants/kpimultitable'],
);

// default settings
$year = $_GET['year'] ?? Pmp::lastYear;
$kpiset = $_GET['kpiset'] ?? 2;

// we have some preselections for KPI sets
$presets = [
    1 => [1,9,24,22,28,19,23], // original selection of columns from Bain assessment; to be selectable from sets in the future
    2 => range(163, 178), // site assessment scores (SAS) as computed and mapped
    3 => [134, 137, 138, 139, 152, 153, 155, 158, 179, 183, 184, 186, 187, 188, 190, 191, 192, 207, 208, 209], // site assessment source data (mainly from GPR)
    4 => [17,18], // FTE related
    5 => array_merge(range(53,63), range(144, 150)), // lean scores and KPIs
    6 => [139, 138, 207, 17,  18,  134, 208, 152, 153, 99, 154, 155, 156, 157, 179, 180, 181, 182, 183, 185, 186, 187, 188, 189, 190, 192, 202, 203, 204, 205, 206, 209], // selected GPR figures
    7 => range(216,221),
    8 => array_merge([134,139], range(230,236), range(222,229)),
];
$preset_labels = [
    '1' => 'Original Strategy', 
    '2' => 'SAS Scores', 
    '3' => 'SAS Sources',
    '4' => 'FTE Figures', 
    '5' => 'Lean Figures', 
    '6' => 'GPR Imported', 
    '7' => 'Digi Score', 
    '8' => 'Value Chain and Production Activities',
];
?>

<div class="row">
	<div class="span3">
        <h1>KPI Table</h1>
	</div>
    <div class="pull-right">
        <button id="copyExcel" class="btn btn-progrid-primary"><i class="icon-share customize-icon-label"></i></button>
    </div>
    <div class="pull-right">
        <?php $form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array('id' => 'kpimultitable-form', 'method' => 'GET', 'action' => ['plants/kpimultitable']));
            echo "Division: ".CHtml::dropDownList('filter', $_GET['filter'] ?? '', Plants::listFilter(), ['class' => 'span1']);
            echo " KPI set: ".CHtml::dropDownList('kpiset', $kpiset, 
            $preset_labels, ['class' => 'span2']);
            echo " year: ".CHtml::dropDownList('year' ,$year, CHtml::listData(PlantKpi::model()->findAll(['distinct' => true, 'order' => 'year asc']), 'year','year'), ['class' => 'span1']);
            $this->widget('bootstrap.widgets.TbButton', array(
                'buttonType' => 'submit',
                'icon' => 'icon-refresh customize-icon-label',
                'label' => '',
                'htmlOptions' => ['class' => 'btn-progrid-primary'],
            )); ?>
        <?php $this->endWidget();?>
    </div>
</div>

<?php
    function getKpi($kpi_id, $plants_id, int $year, int $month=0) {
        // get the lastest kpi from the database
        $item = PlantKpi::model()->findByAttributes(array('plants_id' => $plants_id, 'kpi_id' => $kpi_id, 'year' => $year, 'month' => $month));
        if (isset($item))
            return $item->value;
        else
            return '<span class="muted">N/A</span>';
    }
    function getKpiName($kpi_id) {
        $item = Kpi::model()->findByPk($kpi_id);
        if (isset($item))
            if ($item->shortname != "")
                return $item->shortname;
            else
                return $item->name;
        else
            return "kpi".$kpi_id;
    }

    // standard columns for visualization
    $cols = [
        'id',
        'name',
        'division.name:text:Division',
        'order_type',
        'cost_level',
    ];


    if (array_key_exists($kpiset, $presets))
        $mycols = $presets[$kpiset];
    else
        $mysols = [];

    foreach ($mycols as $kpi_id) {   // assessment source KPI
        $cols[] = [
            'name' => getKpiName($kpi_id),
            'value' => function($data)  use($kpi_id, $year) { echo getKpi($kpi_id, $data->id, $year, 0); },
            // 'footer' => number_format(PlantKpi::getKpiAggregation('sum', $kpi_id, null, $year, 0),2),
        ];
    }
    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'plants-grid',
        'dataProvider' => $dataProvider,
        'type' => 'striped',
        'columns' => $cols,
    )); 
?>

<script>
    // add event handler to our "copy" button
    $('#copyExcel').on('click', function() { copyTableToClipboard() } );
</script>

