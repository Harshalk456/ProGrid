<?php
/* @var $this ImplementationsController */
/* @var $model Plants */

$this->breadcrumbs = array(
	'Implementations' => ['index'],
	'by Plant',
);

$this->getMenu();
$this->menu[] = ['label' => 'Plant Dashboard', 'url' => array('/plants/usecasesDashboard', 'id' => $model->id)];
$short = $_GET['short'] ?? 0;

// load plugin required for this page
Yii::app()->ytk->register('mermaid');
?>

<div class="row">
	<div class="span6">
		<h1><?php echo Pmp::getPlantsIconImg($model->id)." $model->name"; ?> <small>Implementations</small><h1>
	</div>
	<div class="pull-right">
		<?php $this->widget('ytk.ytkminipager', array(
			'model' => 'Plants',
			'filter' => 'active=1 AND orga_level_id='.Plants::plant,
			'buttonSize' => 'small',
			'item' => $model,
			'url' => 'implementations/byPlants',
            'links' => true,
            'htmlOptions' => ['class' => 'filter-btn'],
    )); ?>
	</div>
</div>
<?php $this->widget('screenshotButton', [
        'captureAttribute' => '.mermaid',
		'buttonId' => 'btn-progrid-primary', 
    ]);
	$this->widget('bootstrap.widgets.TbButtonGroup', array(
		'size' => 'small', // null, 'large', 'small' or 'mini'
		'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
		'htmlOptions' => ['class' => 'filter-btn'],
		'buttons' => array(
			array('label' => $short ? 'Long' : 'Short', 'url' => array('implementations/byPlants', 'id' => $model->id, 'short' => !$short)), 
		),
	));?>
<div class="mermaid">
gantt

dateFormat  YYYY-MM-DD
section Duration
<?php
echo "Digi Program: 2020-01-01, 2025-12-31\n";
// @todo: loop through all (sub)plants belonging to model->id. This behavior needs revision in version2; 
// 		  the current version only shows the plant itself as this trick "foreach ($model->children as $model)" does not work anymore
{
	echo "section $model->name".PHP_EOL;

	$implementations = Implementations::model()->findAllByAttributes(['plants_id' => $model->id], ['order' => 'start_date ASC']);

	foreach ($implementations as $implementation) {
		// we use a regex replacement to remove linebreaks from the string deliverables as mermaid cannot handle linebreaks
		// we also replace the following special characters ":" ","
		$deliverable = preg_replace("/\r|\n|:|,|;/", " ", $implementation->name);

		if (strlen($deliverable) > 50) {
			$deliverable = substr($deliverable, 0, 50) . " ...";
		}

		// give proper beginning of tasks if not set; we must not save this change in starting time to the database
		if ($implementation->start_date == "0000-00-00") {
			$implementation->start_date = "2020-01-01";
		}

		// echo "section $deliverable\n";
		// control markup based on DoI
		if ($implementation->doi == 5)
			echo $deliverable . ": done, id$implementation->implementations_id, $implementation->start_date, $implementation->end_date\n";
		else if ($implementation->doi <= 2)
			echo $deliverable . ": id$implementation->implementations_id, $implementation->start_date, $implementation->end_date\n";	/// active
		else
			echo $deliverable . ": id$implementation->implementations_id, $implementation->start_date, $implementation->end_date\n";	// crit
		if ($short != 1) {
			foreach ($implementation->usecases as $u) {
				$name = preg_replace("/\r|\n|:|,|;/", " ", $u->name);
				echo substr($name, 0, 20).": active, $implementation->start_date, $implementation->end_date\n";
			}
		}
		echo "click id$implementation->implementations_id href \"".Yii::app()->createUrl('implementations/view', ['id' => $implementation->implementations_id])."\"\n";
	}
}
?>
</div>