<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('user_policies_id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->user_policies_id), array('view', 'id' => $data->user_policies_id)); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('user_id')); ?>:</b>
	<?php echo CHtml::encode($data->user->username); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('assets')); ?>:</b>
	<?php echo json_encode($data->assets); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('data')); ?>:</b>
	<?php echo json_encode($data->data); ?>
	<br />

</div>