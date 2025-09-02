<?php
/* @var $this MachinesController */

$this->breadcrumbs = [
	'Machines' => ['index'],
	'IIoT Overview',
];

$this->menu = [
	['label' => 'List Machines', 'url' => ['index']],
	['label' => 'Create Machines', 'url' => ['create']],
    ['label' => 'Machines Charts', 'url' => ['technicalCharts']],
];
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> IIoT Machine Overview (based on tags)</h1>

<?php
// we start with the tags having the iiotDeviceId key set as indicator for being a managed IIoT Device
$tags = MachinesTags::model()->findAllByAttributes(['key' => 'iiotDeviceId']);

$plants = [];
foreach ($tags as $tag) {
    // create or increment
    $plants[$tag->machines->plant->name] = ($plants[$tag->machines->plant->name] ?? 0) + 1;
}
// add a summary row as footer
$plants['<b>total</b>'] = count($tags);

echo Pmp::keyValueTable($plants, "Plants", "Number of IIoT-Connected Machines");
?>


<h1>IIoT Machine Overview (based on iiot records)</h1>

<?php
// we start with the tags having the iiotDeviceId key set as indicator for being a managed IIoT Device
$records = MachinesIiot::model()->findAll();

$plants = [];
foreach ($records as $record) {
    // create or increment
    $plants[$record->machines->plant->name] = ($plants[$record->machines->plant->name] ?? 0) + 1;
}

// add a summary row as footer
$plants['<b>total</b>'] = count($tags);

echo Pmp::keyValueTable($plants, "Plants", "Number of IIoT-Connected Machines");
?>