<?php
// this is a view for batch updating one given target KPI for a given year. 
// It is expected that this KPI (identified through kpi_id) is a target (or similar KPIs) where
// aggregation through sum and drilldown to plants is meaningful.
// The view features a year and divison filter
//
/* @var $this PlantKpiController */
/* @var $dataProvider CActiveDataProvider */
/* @var $dataProvider - list of the plantkpi to be edited */
/* @var $url the calling $url to redirect an update of the filter */
/* @var $kpi string the name kpi being edited */
/* @var $kpi_id the id of the kpi being edited */
/* @var $years array with the year numbers to be selected, e.g. range(2020, 2026); */
/* @var $year the current year */
/* @var $title the page title to be shown */

$this->breadcrumbs = array(
	'Plants',
);
?>

<div class="pull-right">
	Filter
	<?php
        Pmp::createFilterButtons([
			'filter' => Plants::getDivisionsFilter(),
            'year' => $years,
        ], ['filter' => $filter, 'year' => (int)$year]);	
	?>
</div>

<h1><?php echo $title;?> <small><?php echo $year;?></small></h1>

<?php $this->renderPartial('/plantkpi/_divisionSummary', ['year' => $year, 'kpi_id' => $kpi_id]); ?>

<div class="form">
<?php 
	echo CHtml::beginForm(); 
	// list all kpi (with huge pagination)
	$this->widget('bootstrap.widgets.TbGridView', array(
        'dataProvider' => $dataProvider,
		'type' => 'striped',
		'template' => '{items}', 		// whole list without pager
		'columns' => array(
            'plant',
            array(
                'name' => 'Old Value',
				'value' => function($data) { echo Yii::app()->format->Cur($data['value']); },
                'htmlOptions' => ['style' => 'text-align: right; vertical-align:middle'],
                'headerHtmlOptions' => ['style' => 'text-align: right;']
            ),
			array(
				'name' => $kpi,
				'value' => function($data) { 
                    extract($data);
					echo CHtml::textField("targets[plantkpi][$plant_kpi_id]", sprintf("%.2f", $data['value']), ['class' => 'span2 colA','style' => 'text-align: right;']); 
                },
                'htmlOptions' => ['style' => 'text-align: right; vertical-align:middle'],
                'headerHtmlOptions' => ['style' => 'text-align: right;'],
			),
		),
	));
	// add a submit button 
	$this->widget('bootstrap.widgets.TbButton', array(
		'buttonType' => 'submit',
		'type' => 'primary',
		'label' => 'Update',
	)); 
	echo CHtml::endForm(); 
?>    
</div><!-- form -->

<?php Yii::app()->getClientScript()->registerScriptFile("js/helpers/clipboardExcel.js");?>

<script>
// event handler for paste element to distribute Excel tables to multi input fields
$('input').on('paste', function(e) { return pasteHelper(e, 'input.colA'); });
</script>