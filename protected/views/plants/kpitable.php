<?php
/* @var $this PlantsController */
/* @var $model Plants */

$this->breadcrumbs = array(
	'Plants' => ['index'],
	'KPI Table',
);

$year = Pmp::lastYear;
?>

<div class="pull-right">
    Filter
    <?php
        Pmp::createFilterButtons([
			'filter' => Plants::getDivisionsFilter(),
        ], ['filter' => $filter]);    
    ?>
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
    ?>
    
<div class="pull-right">
<?php 
    $thisKpi = $_GET['kpi'] ?? 1;   // testing, to be derived from the dropDown control
    
    echo CHtml::openTag('form', ['method' => 'POST']);
    echo "KPI: ";
    echo CHtml::dropDownList('category', 0, Kpi::listCategories(), array(
        'ajax' => array(
            'type' => 'POST', // request type
            'url' => CController::createUrl('Kpi/dynamicCategory'), // url to call for the ajax update of the dropdown specified under 'update'
            'update' => '#KPI' , // selector to update the dropdown control
            )
        )); 
    echo CHtml::dropDownList('KPI', $thisKpi, CHtml::listData(Kpi::model()->findAll(), 'id', 'name')); 
    echo CHtml::closeTag('form');?>
</div>
<h1>Single KPI Table</h1>

<?php
    $kpiname = getKpiName($thisKpi);
    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'single-kpi-grid',
        'dataProvider' => $dataProvider,
        'type' => 'striped',
        'columns' => array(
            'name',
            'divisionname',
            'region',
            'country',            
            array(
                'name' => $kpiname,
                'value' => function($data) use ($thisKpi, $year) {
                    echo getKpi($thisKpi, $data->id, $year);
                }
            ),
        ),
    ));
?>

<script>
$('#KPI').on('change', function() {
  // FIXME: we need to use relative URL here instead of absolute URL with localhost
  window.location.href = "<?php echo $this->createUrl('plants/kpitable');?>&kpi="+this.value;
});
</script>