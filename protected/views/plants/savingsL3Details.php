<?php
/* @var $this ProjectsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Projects' => ['/projects'],
	'Savings Global' => ['plants/savingsL1'],
	'Savings Division' => array('plants/savingsL2', 'filter' => $model->divisionname),
	$model->name,
);

$this->getMenu();

// load plugin required for this page
Yii::app()->ytk->register('chartjs');

use Shuchkin\SimpleXLSXGen;
?>

<div class="pull-right">
	<?php $this->widget('bootstrap.widgets.TbButtonGroup', array(
		'size' => 'small', // null, 'large', 'small' or 'mini'
		'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
		'htmlOptions' => ['class' => 'filter-btn'],
		'buttons' => array(
            array('label' => 'BACK', 'icon' => 'chevron-left', 'url' => array('plants/savingsL3', 'filter' => $model->id)),
            array('label' => 'Download', 'icon' => 'download', 'url' => array('plants/savingsL3Details', 'filter' => $model->id, 'download' => 1)),
            
		),
	));?>
</div>
<div class="pull-right">
    <?php $this->widget('ytk.ytkminipager', array(
        'model' => 'Plants',
        'filter' => 'active=1',
        'htmlOptions' => ['class' => 'filter-btn'],
        'buttonSize' => 'small',
        'item' => $model,
        'url' => 'plants/SavingsL3Details',
    )); ?>
</div>

<h1>Saving Projects Details <small><?php echo $model->name.", ".$model->divisionname;?> (L3)</small></h1>

<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'projects-grid',
	'dataProvider' => $dataProvider,
	'type' => 'striped',
	'columns' => array(
        array(
			'name' => 'Name',
			'value' => function($data){ echo CHtml::link($data->name, array("plants/savingsL3", "filter" => $data->id)); },
		),
		array(
			'name' => '#Doi 1',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 1)); }
		),		
		array(
			'name' => 'Doi1',
			'value' => function($data) { echo number_format($data->getTargetDoi1(),2); }
		),
		array(
			'name' => '#Doi 2',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 2)); }
		),		
		array(
			'name' => 'Doi2',
			'value' => function($data) { echo number_format($data->getTargetDoi2(),2); }
		),
		array(
			'name' => '#Doi 3',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 3)); }
		),		
		array(
			'name' => 'Doi3',
			'value' => function($data) { echo number_format($data->getTargetDoi3(),2); }
		),
		array(
			'name' => '#Doi 4',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 4)); }
		),		
		array(
			'name' => 'Doi4',
			'value' => function($data) { echo number_format($data->getTargetDoi4(),2); }
		),
		array(
			'name' => '#Doi 5',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 5)); }
		),
		array(
			'name' => 'Doi5',
			'value' => function($data) { echo number_format($data->getTargetDoi5(),2); }
        ),
		array(
			'name' => 'Saving Target',
            'value' => function($data) { echo number_format($data->getCostSavingTarget(Pmp::currentYear), 2); },
		)
	),
)); ?>

<?php
if (count($model->projects)) {
	echo "<h2>Projects in Legal Entity <i>$model->longname</i> </h2>";
	$data = $dataProvider->getData();
	$plant_ids = array_column($data, 'id');
	$dataProv = new CActiveDataProvider('Projects', array(
        'criteria' => array('condition' => 'plant_id IN ('.
            implode(',', $plant_ids).' )'),
        'pagination' => array('pageSize' => 100),
	));
	$this->widget('bootstrap.widgets.TbGridView', array(
		'id' => 'projects-grid2',
		'dataProvider' => $dataProv,
        'type' => 'striped',
		'columns' => array(
            'id',
			array(
				'name' => 'name',
				'value' => function($data) { echo CHtml::link($data->name, array('projects/view', 'id' => $data->id)); },
            ),
            'projectsTypes.name',
            'plant.name',
            'plant.division.name:text:Division',
            'cost_target:cur',
            'cost_actual:cur',
            'doi',
            'savingsValue:cur:Cost Reduction',
			'end_date',
			'change_date',	
	)));
}

// offer the file as a download
if (isset($_GET["download"])) {
    // after generating the data, we provide it as download
    $ex = new YtkExport();
    $ex->dataProvider = $dataProv;
    $ex->columns = array(
        'id',
        'name',
        'type',
        'plant.name',
        'plant.division.name:text:Division',
        'cost_target',
        'cost_actual',
        'doi',
        'savingsValue',
        'end_date',
        'change_date'
    );
    $plants = $ex->transformArray();

    // create the object for file generation
    $xlsx = SimpleXLSXGen::fromArray( $plants ); 

    $xlsx->downloadAs('projects.xlsx');    // open download request in browser
}
?>