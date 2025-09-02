<?php
/* @var $this MachinesController */
/* @var $model Machines */

$this->breadcrumbs = array(
	'Machines' => ['index'],
	'Machine Tags Download',
);

$this->menu = array(
	array('label' => 'List Machines', 'url' => ['index']),
	array('label' => 'Create Machines', 'url' => ['create']),
    array('label' => 'Machines Charts', 'url' => ['technicalCharts']),
);
?>

<div class="pull-right">
<?php $this->widget('bootstrap.widgets.TbButtonGroup', [
    'size' => 'mini',
    'type' => 'null',
    'htmlOptions' => ['class' => 'filter-btn'],
    'buttons' => [
        ['label' => 'download', 'url' => ['machines/download', 'download' => 1]],
        ['label' => 'upload', 'url' => ['machines/download', 'upload' => 1]],
    ]
]); ?>
</div>

<h1><?php echo Pmp::getModelIconImg($this)." Machine Tags Export"; ?></h1>

<?php

// offer the file as a download
if (isset($_GET["download"])) {
    $json = Machines::getMachineTags($dataProvider);

    // generate the download-file to be saved through the browser
    Pmp::downloadHelper("machines.json", json_encode($json));
    
} else {
    // preview results in readable table structure
    $mycols = [
        'machine_id', 
        'machine_name', 
        'plant_id', 
        'plant.name', 
        'tagsJsonString:text:tagsJson',     // we need this formatter to show the tagsJson table in the GridView widget
    ];

    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'projects-id',
        'dataProvider' => $dataProvider,
        'type' => 'striped',
        'columns' => $mycols,
    ));
}
?>