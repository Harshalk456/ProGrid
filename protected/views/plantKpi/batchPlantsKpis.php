<?php
// This view is an extension/revision from batchEdit.php
//
// This view shows a list with different plants (as rows) and kpi (columns) to perform
// mass editing of PlantKpi data model. 
// In this view the parameters month and year are fixed to given values.

// the renderView() methods passes a couple of parameter into this view:
// $year    int number of the year to be edited
// $month   int month of the kpi (0 if for yearly KPIs)
// $KPIs    array() id(s) of the KPI to be edited in columns
// $plants  array() id(s) of the plant to be edited
// $url     the url to call on updates on plant name and year
// $title   String with page title
// $this    Reference to the controller class PlantsKpiController

$this->breadcrumbs = array(
    'Plants',
);

// adds a new button to the menu bar allowing for filter for both years and divisions
$btns = [];
foreach ($years as $y) {
	$btns[] = array('label' => $y, 'url' => array($url, 'filter' => $filter, 'year' => $y));
}
?>

<div class="pull-right">
	Filter
    <?php // we might want to add group selection buttons to customize a subset of plants to view, e.g. all, a division, or a business unit    
        Pmp::createFilterButtons([
            'filter' => Plants::getDivisionsFilter(),
            'year' => [],
        ], ['filter' => $filter, 'year' => $year]);

        $this->widget('bootstrap.widgets.TbButtonGroup', array(
            'size' => 'small', 
            'type' => 'null',
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttons' => array(
                array('label' => 'Year', 'items' => $btns),            
            ),
        ));
    ?>
</div>

<h1><?php echo $title;?> <small><?php echo "Epoch $month/$year";?></small></h1>

<div class="form form-inline">
<?php 
    echo CHtml::beginForm();

    // add a submit button at the end of the header
    $this->widget('bootstrap.widgets.TbButton', array(
        'buttonType' => 'submit',
        'type' => 'primary',
        'label' => 'Update',
    ));
?>

<table class="table table-striped">
<thead><tr>
<th>Plant</td>
<?php foreach ($KPIs as $kpi) {
    echo CHtml::tag('th', [], Kpi::getKpiMarkup($kpi));
}?>
</tr></thead>
<tbody>
<?php $newidcnt=-1; foreach ($plants as $plant): ?>
<tr>
<?php $plt = Plants::model()->findByPk($plant);
    echo CHtml::tag('td', [], isset($plt) ? $plt->name : $plant); 
    foreach ($KPIs as $i => $kpi) {
        // we need to look up the id of the KPI 
        $pk = PlantKpi::model()->findByAttributes(array('year' => $year, 'plants_id' => $plant, 'month' => '0', 'kpi_id' => $kpi));
        if (isset($pk))
            echo CHtml::tag('td', [], 
                CHtml::textField("plantskpi[$pk->id][value]", $pk->value, ['class' => "span1 col$i",'style' => 'text-align: right;']).
                CHtml::hiddenField("plantskpi[$pk->id][plants_id]", $plant).
                CHtml::hiddenField("plantskpi[$pk->id][kpi_id]", $kpi).
                CHtml::hiddenField("plantskpi[$pk->id][year]", $year).
                CHtml::hiddenField("plantskpi[$pk->id][month]", 0)
            );
        else {
            echo CHtml::tag('td', [], 
                CHtml::textField("plantskpi[$newidcnt][value]", "", ['class' => "span1 col$i",'style' => 'text-align: right;']).
                CHtml::hiddenField("plantskpi[$newidcnt][plants_id]", $plant).
                CHtml::hiddenField("plantskpi[$newidcnt][kpi_id]", $kpi).
                CHtml::hiddenField("plantskpi[$newidcnt][year]", $year).
                CHtml::hiddenField("plantskpi[$newidcnt][month]", 0)
            );
            $newidcnt--;
        }
        // add all data for a full
    }?>
</tr>
<?php endforeach; ?>
</table>

<?php
	// add a submit button 
    $this->widget('bootstrap.widgets.TbButton', array(
		'buttonType' => 'submit',
		'type' => 'primary',
		'label' => 'Update',
	)); 
	echo CHtml::endForm(); 
?>    
</div><!-- form -->
