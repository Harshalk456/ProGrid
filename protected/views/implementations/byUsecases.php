<?php
/* @var $this ImplementationsController */
/* @var $model Implementations */

$this->breadcrumbs = array(
	'Implementations' => ['index'],
	'by Usecase',
);

$this->getMenu();

// load plugin required for this page
Yii::app()->ytk->register('mermaid');
?>

<div class="row">
	<div class="span4">
		<h1>Usecase <small> <?php echo $model->name; ?></small></h1>
	</div>
	<div class="pull-right">
		<?php $this->widget('ytk.ytkminipager', array(
			'model' => 'Usecases',
			'buttonSize' => 'small',
			'item' => $model,
			'url' => 'implementations/byUsecases',
			'htmlOptions' => ['class' => 'filter-btn'],
		)); 
		$division = $_GET['division'] ?? "all";
		Pmp::createFilterButtons([
			'division' => Plants::getDivisionsFilter(),
			'id' => [],	// we need an empty selection list to make the widget pass the additional id parameter
		], ['division' => $division, 'id' => $model->usecases_id]);
		 ?>
	</div>	
</div>

<div class="mermaid">
gantt

dateFormat  YYYY-MM-DD
section Duration
<?php echo "Digi Program: 2020-01-01, 2025-12-31\n"; ?>
<?php

$plants_ids = Plants::filterColumn($division, 'id');
$implementations = Implementations::model()->findAll([
    'with' => ['usecases', 'plants'],
	'condition' => "usecases.usecases_id=$model->usecases_id".
		" AND plants_id IN (".implode(",",$plants_ids).")",
	'order' => 'plants.name asc, start_date asc'
]);

// group implementations by plants
$lastplant = 0;
foreach ($implementations as $implementation) {
	// as implemantations are sorted by plant, we need to make new sections when new plants shows up
	if ($lastplant != $implementation->plants_id) {
		$lastplant = $implementation->plants_id;
		echo "section ".$implementation->plants->name.PHP_EOL;
	}
    // we use a regex replacement to remove linebreaks from the string deliverables as mermaid cannot handle linebreaks
    // we also replace the following special characters ":" ","
	$deliverable = preg_replace("/\r|\n|:|,|;/", " ", $implementation->name);
	
    if (strlen($deliverable) > 50) {
        $deliverable = substr($deliverable, 0, 50) . " ...";
	}

	// give proper beginning of tasks if not set; we must not save this change in starting time to the database
	if ($implementation->start_date=="0000-00-00") {
		$implementation->start_date="2020-01-01";
	}

	// control markup based on DoI
	if ($implementation->doi == 5)
		echo $deliverable . ": done, id$implementation->implementations_id, $implementation->start_date, $implementation->end_date\n";
	else if ($implementation->doi <= 2)
		echo $deliverable . ": active, id$implementation->implementations_id, $implementation->start_date, $implementation->end_date\n";
	else
		echo $deliverable . ": crit, id$implementation->implementations_id, $implementation->start_date, $implementation->end_date\n";
	echo "click id$implementation->implementations_id href \"".Yii::app()->createUrl('implementations/view', ['id' => $implementation->implementations_id])."\"\n";
}
?>
</div>