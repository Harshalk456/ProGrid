<?php
/* @var $this MachinesIiotController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = [
	'Machine IIOT' => ['index'],
	'Download',
];
?>

<div class="row-fluid">
	<div class="span6">
		<h1><?php echo Pmp::getModelIconImg($this); ?> Download Machine IIoT Records</h1>
	</div>
	<div class="pull-right">
		<?php echo CHtml::link('Download Results', ['machinesIiot/download', 'download' => 1]); ?>
	</div>
</div>


<?php	// create data and export function
use Shuchkin\SimpleXLSXGen;

$dataProvider = new CActiveDataProvider('MachinesIiot', [
    'pagination' => ['pageSize' => 1500],
]);

$mycols = [
	'machines_iiot_id',
	'machines.machine_name',
	'department',
	'building',
	'iiotDeviceId',
	'displayName',
	'iiotConnectivityType',
	'iiotTopic',
	'iiotVirtualDevice',
	'iiotMAC',
	'iiotIp',
	'iiotVlan',
	'iiotIsConnected',
	'iiotIsAvailable',
	'iiotIsIpReserved',
	'updated',
];

$this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'machinesiiot-id',
    'dataProvider' => $dataProvider,
    'type' => 'striped',
    'columns' => $mycols,
));

// after generating the data, we provide it as download
$ex = new YtkExport();
$ex->dataProvider = $dataProvider;
$ex->columns = $mycols;
$machinesiiot = $ex->transformArray();

// create the object for file generation
$xlsx = SimpleXLSXGen::fromArray( $machinesiiot );

// offer the file as a download
if (isset($_GET["download"])) {
    $xlsx->downloadAs('machinesiiot.xlsx');    // open download request in browser
}
?>