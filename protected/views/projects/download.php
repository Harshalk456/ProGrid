<?php

$this->breadcrumbs = [
    'Projects' => ['index'],
    'Download',
];

use Shuchkin\SimpleXLSXGen;

$mycols = array(
    'id',
    'name',
    'plant.name',
    'plant.DivisionName',
    'plant.region',
    'cost_target',
    'cost_actual',
    'invest_planned',
    'invest_realized',
    'doi',
    'end_date',
    'change_date',
    'tmo_effective_date',
    'active',
    'tag',
    'projects_types_id',
    'projectsTypes.name',
    'DoiHistory',
);

echo CHtml::link('Download Results', array('projects/download', 'download' => 1));

$this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'projects-id',
    'dataProvider' => $dataProvider,
    'type' => 'striped',
    'columns' => $mycols,
));

// after generating the data, we provide it as download
$ex = new YtkExport();
$ex->dataProvider = $dataProvider;
$ex->columns = $mycols;
$plants = $ex->transformArray();

// this is kind of a ad-hoc hack to clean the output before excel export
foreach ($plants as $k => $plant) {

    if (count($plant) > 2) {
        // this removes all characters from the string except for the one given in the reqex
        // careful: the foreach loop makes of copy of the internal structures therefore, writing to plant[1] only modifies this temp variable
        $plants[$k][1] = preg_replace("/[^a-zA-Z0-9 ()%;:-]/", "", $plant[1]);
        // overwrite null dates with empty data
        if ( $plants[$k][12] === "0000-00-00" )
            $plants[$k][12] = "";
        if ( $plants[$k][13] === "0000-00-00" )
            $plants[$k][13] = "";
    }
}

// create the object for file generation
$xlsx = SimpleXLSXGen::fromArray( $plants ); 

// write the resulting xlsx file to disk (nice but not that useful on the server)
//$xlsx->saveAs('projects.xlsx');  // write to disk

// offer the file as a download
if (isset($_GET["download"])) {
    $xlsx->downloadAs('projects.xlsx');    // open download request in browser
}
?>