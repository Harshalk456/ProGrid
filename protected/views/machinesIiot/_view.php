<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('machines_iiot_id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->machines_iiot_id), ['/machinesiiot/view', 'id' => $data->machines_iiot_id]); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('machines_id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->machines->machine_name), ['machines/view', 'id' => $data->machines->machine_id], ); ?>
	(<?php echo CHtml::encode($data->machines_id); ?>)
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('department')); ?>:</b>
	<?php echo CHtml::encode($data->department); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('building')); ?>:</b>
	<?php echo CHtml::encode($data->building); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('iiotDeviceId')); ?>:</b>
	<?php echo CHtml::encode($data->iiotDeviceId); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('displayName')); ?>:</b>
	<?php echo CHtml::encode($data->displayName); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('iiotConnectivityType')); ?>:</b>
	<?php echo CHtml::encode($data->iiotConnectivityType); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('iiotTopic')); ?>:</b>
	<?php echo CHtml::encode($data->iiotTopic); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('iiotVirtualDevice')); ?>:</b>
	<?php echo CHtml::encode($data->iiotVirtualDevice); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('iiotMAC')); ?>:</b>
	<?php echo CHtml::encode($data->iiotMAC); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('iiotIp')); ?>:</b>
	<?php echo CHtml::encode($data->iiotIp); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('iiotVlan')); ?>:</b>
	<?php echo CHtml::encode($data->iiotVlan); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('iiotIsConnected')); ?>:</b>
	<?php echo CHtml::encode($data->iiotIsConnected); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('iiotIsAvailable')); ?>:</b>
	<?php echo CHtml::encode($data->iiotIsAvailable); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('iiotIsIpReserved')); ?>:</b>
	<?php echo CHtml::encode($data->iiotIsIpReserved); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('updated')); ?>:</b>
	<?php echo date("Y-m-d H:i:s", $data->updated); ?>
	<br />

</div>