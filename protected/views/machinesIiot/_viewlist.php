<?php
/* @var $this MachinesIiotController */
/* @var $model MachinesIiot */
?>
<div class="btn pull-right">
	<b>Operations:</b>
	<!-- Edit button -->
	<?php echo CHtml::link('<i class="icon-eye-open"></i>', ['machinesIiot/view', 'id' => $model->machines_iiot_id]); ?>	 
	<?php echo CHtml::link('<i class="icon-pencil"></i>', ["machinesIiot/update", "id" => $model->machines_iiot_id]); ?>
	<!-- Delete button -->
	<?php echo CHtml::ajaxLink(
		'<i class="icon-trash"></i>',
		Yii::app()->createUrl('machinesIiot/delete', ['id' => $model->machines_iiot_id]), [
			'name' => 'delete',
			'type' => 'POST',
			'data' => '',
			'beforeSend' => 'function () {                    
				return (confirm("Are you sure you want to delete the entry for this year?")) ? true : false;
			}',
			'success' => 'function () {
				location.reload()
			}'
	]); ?>
</div>
<?php
$this->widget('bootstrap.widgets.TbDetailView', [
	'data' => $model,
	'attributes' => [
		'machines_iiot_id',
		array(
            'label' => 'Machine', 
            'type' => 'raw', 
            'value' => function ($data) {
                return CHtml::link($data->machines->machine_name, 
				array('/machines/view', 'id' => $data->machines->machine_id)) . ", " . $data->machines->plant->name ;
            }),		
		'department',
		'building',
		'iiotDeviceId',
		[
			'label' => 'Link to Dashboard',
			'type' => 'raw',
			'value' => function($data) {
				return CHtml::tag('a', ['href' => "https://geaproduction.azurewebsites.net/machines/$data->iiotDeviceId/uptime"], $data->iiotDeviceId);
			},
		],
		'displayName',
		'iiotConnectivityType',
		'iiotTopic',
		'iiotVirtualDevice:boolean',
		'iiotMAC',
		'iiotIp',
		'iiotVlan',
		'iiotIsConnected:boolean',
		'iiotIsAvailable:boolean',
		'iiotIsIpReserved:boolean',
		'updated:date',
	],
]); ?>
